<?php

namespace App\Http\Controllers\Pagos;

use App\Http\Controllers\Controller;
use App\Models\Pago;
use App\Services\Pagos\PaypalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PaypalController extends Controller
{
    public function __construct(protected PaypalService $paypal)
    {
    }

    /**
     * Crea el registro de pago local + la orden en PayPal y devuelve el
     * order id que el botón de PayPal JS SDK necesita en el frontend.
     */
    public function crearOrden(Request $request)
    {
        $data = $request->validate([
            'curso_id' => ['required', 'exists:cursos,id'],
            'mensualidad_id' => ['nullable', 'exists:mensualidades,id'],
            'concepto' => ['required', 'in:matricula,mensualidad'],
            'monto' => ['required', 'numeric', 'min:1'],
        ]);

        $estudiante = Auth::user()->estudiante;

        $pago = Pago::create([
            'estudiante_id' => $estudiante->id,
            'curso_id' => $data['curso_id'],
            'mensualidad_id' => $data['mensualidad_id'] ?? null,
            'concepto' => $data['concepto'],
            'pasarela' => 'paypal',
            'metodo_pago' => 'paypal',
            'monto' => $data['monto'],
            'moneda' => config('services.paypal.currency'),
            'referencia' => 'LMS-PP-' . Str::upper(Str::random(10)) . '-' . time(),
            'estado' => 'pendiente',
        ]);

        try {
            $orden = $this->paypal->crearOrden($pago->referencia, $data['monto']);
        } catch (\Throwable $e) {
            $pago->update(['estado' => 'error', 'respuesta_gateway' => ['error' => $e->getMessage()]]);
            return response()->json(['message' => $e->getMessage()], 422);
        }

        $pago->update(['transaccion_id' => $orden['id'] ?? null, 'respuesta_gateway' => $orden]);

        return response()->json(['pago_id' => $pago->id, 'order_id' => $orden['id']]);
    }

    /**
     * El botón de PayPal llama a esta ruta cuando el usuario aprueba el pago.
     * Capturamos la orden y actualizamos nuestro registro local.
     */
    public function capturarOrden(Request $request, Pago $pago)
    {
        $estudiante = Auth::user()->estudiante;
        abort_unless($pago->estudiante_id === $estudiante->id, 403);
        abort_unless($pago->pasarela === 'paypal' && $pago->transaccion_id, 422);

        try {
            $resultado = $this->paypal->capturarOrden($pago->transaccion_id);
        } catch (\Throwable $e) {
            $pago->update(['estado' => 'error', 'respuesta_gateway' => ['error' => $e->getMessage()]]);
            return response()->json(['message' => $e->getMessage()], 422);
        }

        $estadoPaypal = $resultado['status'] ?? 'ERROR'; // COMPLETED

        $pago->update([
            'estado' => $estadoPaypal === 'COMPLETED' ? 'aprobado' : 'rechazado',
            'respuesta_gateway' => $resultado,
            'pagado_en' => $estadoPaypal === 'COMPLETED' ? now() : null,
        ]);

        if ($pago->estado === 'aprobado' && $pago->concepto === 'mensualidad' && $pago->mensualidad) {
            $pago->mensualidad->marcarComoPagada();
        }
        $pago->activarMatriculaSiCorresponde();

        return response()->json(['estado' => $pago->estado]);
    }
}
