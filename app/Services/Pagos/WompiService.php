<?php

namespace App\Services\Pagos;

use App\Models\Pago;
use Illuminate\Support\Facades\Http;

/**
 * Integración con Wompi (https://docs.wompi.co).
 * Soporta Nequi, PSE, Tarjeta de crédito/débito y Transferencia Bancolombia
 * con una única cuenta de comercio. Sin costo de mantenimiento, solo
 * comisión por transacción aprobada. El ambiente sandbox es gratuito.
 */
class WompiService
{
    protected string $baseUrl;
    protected ?string $privateKey;
    protected ?string $publicKey;
    protected ?string $integritySecret;
    protected ?string $eventsSecret;

    public function __construct()
    {
        $this->baseUrl = config('services.wompi.base_url');
        $this->privateKey = config('services.wompi.private_key');
        $this->publicKey = config('services.wompi.public_key');
        $this->integritySecret = config('services.wompi.integrity_secret');
        $this->eventsSecret = config('services.wompi.events_secret');
    }

    /**
     * Firma de integridad requerida por Wompi para validar el monto/referencia
     * antes de aceptar el pago: SHA256(referencia + monto_en_centavos + moneda + secreto)
     */
    public function firmarIntegridad(string $referencia, int $montoEnCentavos, string $moneda = 'COP'): string
    {
        $cadena = $referencia . $montoEnCentavos . $moneda . $this->integritySecret;
        return hash('sha256', $cadena);
    }

    /**
     * Wompi exige que el pagador acepte el reglamento y la política de datos
     * antes de procesar la transacción. Este token se obtiene consultando
     * la información pública del comercio y se debe enviar en cada transacción
     * creada directamente por la API (Nequi, PSE, etc.).
     */
    protected function obtenerAcceptanceToken(): string
    {
        $response = Http::get("{$this->baseUrl}/merchants/{$this->publicKey}");

        if ($response->failed()) {
            throw new \RuntimeException('No fue posible consultar el token de aceptación en Wompi. Verifica que la llave pública sea correcta.');
        }

        $token = $response->json('data.presigned_acceptance.acceptance_token');

        if (! $token) {
            throw new \RuntimeException('Wompi no devolvió un token de aceptación válido.');
        }

        return $token;
    }

    /**
     * Crea la transacción en Wompi según el método de pago elegido.
     * Nequi: envía notificación push al celular del estudiante (OTP).
     * PSE / Tarjeta: se maneja mediante el Widget de Checkout embebido en la vista;
     * aquí solo devolvemos los parámetros firmados que el widget necesita.
     */
    public function crearTransaccion(Pago $pago, array $extra = []): array
    {
        $montoEnCentavos = (int) round($pago->monto * 100);
        $firma = $this->firmarIntegridad($pago->referencia, $montoEnCentavos, $pago->moneda);

        if ($pago->metodo_pago === 'nequi') {
            $acceptanceToken = $this->obtenerAcceptanceToken();

            $response = Http::withToken($this->privateKey)
                ->post("{$this->baseUrl}/transactions", [
                    'amount_in_cents' => $montoEnCentavos,
                    'currency' => $pago->moneda,
                    'customer_email' => $extra['email'] ?? 'sin-correo@lms.local',
                    'reference' => $pago->referencia,
                    'signature' => $firma,
                    'acceptance_token' => $acceptanceToken,
                    'payment_method' => [
                        'type' => 'NEQUI',
                        'phone_number' => $extra['telefono_nequi'],
                    ],
                ]);

            if ($response->failed()) {
                \Illuminate\Support\Facades\Log::warning('Wompi rechazó la creación de la transacción', [
                    'status' => $response->status(),
                    'body' => $response->json(),
                    'referencia' => $pago->referencia,
                ]);

                $error = $response->json('error') ?? [];
                $detalle = $error['reason'] ?? null;

                if (! $detalle && ! empty($error['messages'])) {
                    $detalle = collect($error['messages'])
                        ->map(function ($mensajes, $campo) {
                            $mensajes = is_array($mensajes) ? implode(', ', $mensajes) : $mensajes;
                            return "{$campo}: {$mensajes}";
                        })
                        ->implode(' | ');
                }

                throw new \RuntimeException(
                    $detalle ?: "Error al crear la transacción en Wompi (código HTTP {$response->status()})."
                );
            }

            $body = $response->json('data');
            $pago->update([
                'transaccion_id' => $body['id'] ?? null,
                'respuesta_gateway' => $body,
            ]);

            return [
                'modo' => 'nequi_push',
                'transaccion_id' => $body['id'] ?? null,
                'estado' => $body['status'] ?? 'PENDING',
                'mensaje' => 'Se envió una notificación a la app Nequi para aprobar el pago.',
            ];
        }

        // PSE, Tarjeta y Transferencia Bancolombia se procesan con el
        // Widget de Checkout de Wompi (script cargado desde la vista Blade).
        return [
            'modo' => 'widget',
            'public_key' => $this->publicKey,
            'currency' => $pago->moneda,
            'amount_in_cents' => $montoEnCentavos,
            'reference' => $pago->referencia,
            'signature' => $firma,
            'redirect_url' => route('estudiante.pagos.index'),
        ];
    }

    public function consultarTransaccion(string $transaccionId): ?array
    {
        $response = Http::withToken($this->privateKey)
            ->get("{$this->baseUrl}/transactions/{$transaccionId}");

        return $response->successful() ? $response->json('data') : null;
    }

    /**
     * Valida la firma de eventos que Wompi envía en cada webhook para
     * evitar que un tercero falsifique notificaciones de pago aprobado.
     */
    public function verificarFirmaEvento(array $payload): bool
    {
        $signature = $payload['signature'] ?? null;
        $timestamp = $payload['timestamp'] ?? null;

        if (! $signature || ! $timestamp) {
            return false;
        }

        $properties = $signature['properties'] ?? [];
        $checksumReceived = $signature['checksum'] ?? '';

        // 1. Concatenar los valores según el orden exacto especificado en $signature['properties']
        $cadenaConcatenada = '';
        foreach ($properties as $property) {
            $key = str_replace('transaction.', '', $property);
            $cadenaConcatenada .= data_get($payload['data']['transaction'] ?? [], $key, '');
        }

        // 2. Concatenar usando la propiedad del constructor ($this->eventsSecret)
        $cadenaFinal = $cadenaConcatenada . $timestamp . $this->eventsSecret;

        // 3. Generar el hash SHA-256
        $checksumCalculado = hash('sha256', $cadenaFinal);

        // Debug temporal en logs
        \Illuminate\Support\Facades\Log::info('Validación Webhook Wompi', [
            'cadena_hasheada' => $cadenaFinal,
            'checksum_calc'  => $checksumCalculado,
            'checksum_recib' => $checksumReceived,
            'secret_usado'   => $this->eventsSecret ? 'CARGADO' : 'VACÍO/NULL',
        ]);

        return hash_equals($checksumCalculado, $checksumReceived);
    }
}
