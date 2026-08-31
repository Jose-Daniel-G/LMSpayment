<?php

namespace App\Services\Pagos;

use Illuminate\Support\Facades\Http;

/**
 * Integración directa con la API REST de PayPal (sin SDK de pago,
 * solo el paquete HTTP de Laravel). Cuenta developer/sandbox gratuita:
 * https://developer.paypal.com/dashboard/
 */
class PaypalService
{
    protected string $baseUrl;
    protected ?string $clientId;
    protected ?string $clientSecret;
    protected string $currency;

    public function __construct()
    {
        $this->baseUrl = config('services.paypal.base_url');
        $this->clientId = config('services.paypal.client_id');
        $this->clientSecret = config('services.paypal.client_secret');
        $this->currency = config('services.paypal.currency');
    }

    protected function accessToken(): string
    {
        $response = Http::asForm()
            ->withBasicAuth($this->clientId, $this->clientSecret)
            ->post("{$this->baseUrl}/v1/oauth2/token", [
                'grant_type' => 'client_credentials',
            ]);

        if ($response->failed()) {
            throw new \RuntimeException('No fue posible autenticar con PayPal.');
        }

        return $response->json('access_token');
    }

    /**
     * Crea una orden de pago en PayPal. El monto se convierte a la moneda
     * configurada (por defecto USD, ya que PayPal no opera en COP).
     */
    public function crearOrden(string $referencia, float $monto): array
    {
        $token = $this->accessToken();

        $response = Http::withToken($token)
            ->post("{$this->baseUrl}/v2/checkout/orders", [
                'intent' => 'CAPTURE',
                'purchase_units' => [[
                    'reference_id' => $referencia,
                    'amount' => [
                        'currency_code' => $this->currency,
                        'value' => number_format($monto, 2, '.', ''),
                    ],
                ]],
            ]);

        if ($response->failed()) {
            throw new \RuntimeException($response->json('message', 'Error al crear la orden en PayPal.'));
        }

        return $response->json();
    }

    public function capturarOrden(string $ordenId): array
    {
        $token = $this->accessToken();

        $response = Http::withToken($token)
            ->post("{$this->baseUrl}/v2/checkout/orders/{$ordenId}/capture");

        if ($response->failed()) {
            throw new \RuntimeException($response->json('message', 'Error al capturar el pago en PayPal.'));
        }

        return $response->json();
    }
}
