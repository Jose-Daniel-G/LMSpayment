<?php

namespace App\Http\Controllers\Pagos;

use App\Http\Controllers\Controller;
use App\Models\Curso;
use App\Models\Mensualidad;
use App\Models\Pago;
use App\Services\Pagos\WompiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PagoController extends Controller
{
    public function __construct(protected WompiService $wompi)
    {
    }

    /**
     * Historial de pagos del estudiante autenticado.
     */
    public function index()
    {
        $estudiante = Auth::user()->estudiante;

        $pagos = Pago::where('estudiante_id', $estudiante->id)
            ->with(['curso', 'mensualidad'])
            ->orderByDesc('created_at')
            ->paginate(15);

        // Cursos con matrícula configurada que el estudiante aún no ha pagado.
        $cursosConMatriculaPendiente = $estudiante->cursos()
            ->whereNotNull('cursos.precio_matricula')
            ->where('cursos.precio_matricula', '>', 0)
            ->get()
            ->reject(function ($curso) use ($estudiante) {
                return Pago::where('estudiante_id', $estudiante->id)
                    ->where('curso_id', $curso->id)
                    ->where('concepto', 'matricula')
                    ->aprobados()
                    ->exists();
            });

        $mensualidadesPendientes = $estudiante->mensualidades()
            ->whereIn('estado', ['pendiente', 'vencida'])
            ->with('curso')
            ->orderBy('fecha_vencimiento')
            ->get();

        return view('estudiante.pagos.index', compact('pagos', 'cursosConMatriculaPendiente', 'mensualidadesPendientes'));
    }

    /**
     * Pantalla de selección de método de pago para la matrícula de un curso.
     */
    public function seleccionarMatricula(Curso $curso)
    {
        abort_unless($curso->precio_matricula > 0, 404, 'Este curso no tiene matrícula configurada.');

        $estudiante = Auth::user()->estudiante;

        $yaInscrito = \Illuminate\Support\Facades\DB::table('estudiante_curso')
            ->where('estudiante_id', $estudiante->id)
            ->where('curso_id', $curso->id)
            ->exists();

        if ($yaInscrito) {
            return redirect()->route('estudiante.catalogo.index')
                ->with(['toast' => 3, 'title' => 'Ya inscrito', 'info' => 'Ya estás inscrito en "' . $curso->nombre . '".', 'icon' => 'info']);
        }

        return view('estudiante.pagos.seleccionar', [
            'curso' => $curso,
            'mensualidad' => null,
            'concepto' => 'matricula',
            'monto' => $curso->precio_matricula,
            'estudiante' => $estudiante,
            'wompiPublicKey' => config('services.wompi.public_key'),
            'paypalClientId' => config('services.paypal.client_id'),
        ]);
    }

    /**
     * Pantalla de selección de método de pago para una mensualidad puntual.
     */
    public function seleccionarMensualidad(Mensualidad $mensualidad)
    {
        $estudiante = Auth::user()->estudiante;
        abort_unless($mensualidad->estudiante_id === $estudiante->id, 403);
        abort_if($mensualidad->estado === 'pagada', 409, 'Esta mensualidad ya fue pagada.');

        return view('estudiante.pagos.seleccionar', [
            'curso' => $mensualidad->curso,
            'mensualidad' => $mensualidad,
            'concepto' => 'mensualidad',
            'monto' => $mensualidad->monto,
            'estudiante' => $estudiante,
            'wompiPublicKey' => config('services.wompi.public_key'),
            'paypalClientId' => config('services.paypal.client_id'),
        ]);
    }

    /**
     * Crea el registro de pago pendiente y arma los datos de checkout
     * para Wompi (Nequi / PSE / Tarjeta) según el método elegido.
     */
    public function iniciarWompi(Request $request)
    {
        $data = $request->validate([
            'curso_id' => ['required', 'exists:cursos,id'],
            'mensualidad_id' => ['nullable', 'exists:mensualidades,id'],
            'concepto' => ['required', 'in:matricula,mensualidad'],
            'metodo_pago' => ['required', 'in:nequi,pse,tarjeta,bancolombia_transfer'],
            'monto' => ['required', 'numeric', 'min:1000'],
            'telefono_nequi' => ['required_if:metodo_pago,nequi', 'nullable', 'digits_between:10,10'],
        ]);

        $estudiante = Auth::user()->estudiante;

        $pago = Pago::create([
            'estudiante_id' => $estudiante->id,
            'curso_id' => $data['curso_id'],
            'mensualidad_id' => $data['mensualidad_id'] ?? null,
            'concepto' => $data['concepto'],
            'pasarela' => 'wompi',
            'metodo_pago' => $data['metodo_pago'],
            'monto' => $data['monto'],
            'moneda' => 'COP',
            'referencia' => 'LMS-' . Str::upper(Str::random(10)) . '-' . time(),
            'estado' => 'pendiente',
        ]);

        try {
            $checkout = $this->wompi->crearTransaccion($pago, [
                'telefono_nequi' => $data['telefono_nequi'] ?? null,
                'email' => Auth::user()->email,
            ]);
        } catch (\Throwable $e) {
            $pago->update(['estado' => 'error', 'respuesta_gateway' => ['error' => $e->getMessage()]]);
            throw ValidationException::withMessages(['metodo_pago' => 'No fue posible iniciar el pago con Wompi: ' . $e->getMessage()]);
        }

        // Métodos como Nequi/PSE requieren redirección (widget/OTP), devolvemos
        // los datos necesarios para que la vista continúe el flujo de Wompi.
        return response()->json([
            'pago_id' => $pago->id,
            'referencia' => $pago->referencia,
            'checkout' => $checkout,
        ]);
    }

    /**
     * Webhook de eventos de Wompi (transaction.updated).
     * Ruta pública, sin CSRF, verificada con firma de eventos.
     */
    public function webhookWompi(Request $request)
    {
        $payload = $request->all();

        if (! $this->wompi->verificarFirmaEvento($payload)) {
            return response()->json(['message' => 'Firma inválida'], 401);
        }

        $transaction = $payload['data']['transaction'] ?? null;
        if (! $transaction) {
            return response()->json(['message' => 'Payload inválido'], 422);
        }

        $referencia = $transaction['reference'] ?? null;
        $pago = Pago::where('referencia', $referencia)->first();

        if ($pago) {
            $estadoWompi = $transaction['status'] ?? 'ERROR'; // APPROVED, DECLINED, VOIDED, ERROR
            $pago->update([
                'transaccion_id' => $transaction['id'] ?? $pago->transaccion_id,
                'estado' => match ($estadoWompi) {
                    'APPROVED' => 'aprobado',
                    'DECLINED' => 'rechazado',
                    'VOIDED' => 'anulado',
                    default => 'error',
                },
                'respuesta_gateway' => $transaction,
                'pagado_en' => $estadoWompi === 'APPROVED' ? now() : null,
            ]);

            if ($pago->estado === 'aprobado' && $pago->concepto === 'mensualidad' && $pago->mensualidad) {
                $pago->mensualidad->marcarComoPagada();
            }
            $pago->activarMatriculaSiCorresponde();
        }

        return response()->json(['message' => 'ok']);
    }

    /**
     * Consulta de estado (polling) para que el frontend confirme el resultado
     * tras el widget de Wompi sin depender solo del webhook.
     */
    public function estado(Request $request, Pago $pago)
    {
        $estudiante = Auth::user()->estudiante;
        abort_unless($pago->estudiante_id === $estudiante->id, 403);

        // Si el webhook aún no llegó, usamos el id de transacción que el propio
        // widget de Wompi devolvió al frontend al cerrar el checkout.
        if (! $pago->transaccion_id && $request->filled('wompi_transaction_id')) {
            $pago->update(['transaccion_id' => $request->query('wompi_transaction_id')]);
        }

        if ($pago->estado === 'pendiente' && $pago->transaccion_id) {
            $actual = $this->wompi->consultarTransaccion($pago->transaccion_id);
            if ($actual) {
                $pago->update([
                    'estado' => match ($actual['status'] ?? null) {
                        'APPROVED' => 'aprobado',
                        'DECLINED' => 'rechazado',
                        'VOIDED' => 'anulado',
                        default => $pago->estado,
                    },
                    'respuesta_gateway' => $actual,
                    'pagado_en' => ($actual['status'] ?? null) === 'APPROVED' ? now() : $pago->pagado_en,
                ]);
                $pago->activarMatriculaSiCorresponde();
            }
        }

        return response()->json(['estado' => $pago->fresh()->estado]);
    }
}