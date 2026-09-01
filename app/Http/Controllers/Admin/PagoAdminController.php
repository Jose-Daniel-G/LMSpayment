<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Curso;
use App\Models\Estudiante;
use App\Models\Mensualidad;
use App\Models\Pago;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PagoAdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:admin.pagos.index')->only(['index', 'show']);
        $this->middleware('permission:admin.pagos.store')->only(['create', 'store']);
        $this->middleware('permission:admin.pagos.anular')->only('anular');
    }

    /**
     * Listado de todos los pagos del sistema, con filtros y resumen.
     */
    public function index(Request $request)
    {
        $query = Pago::with(['estudiante.user', 'curso', 'mensualidad'])->latest('id');

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('pasarela')) {
            $query->where('pasarela', $request->pasarela);
        }

        if ($request->filled('curso_id')) {
            $query->where('curso_id', $request->curso_id);
        }

        if ($request->filled('concepto')) {
            $query->where('concepto', $request->concepto);
        }

        if ($request->filled('estudiante')) {
            $busqueda = $request->estudiante;
            $query->whereHas('estudiante.user', function ($q) use ($busqueda) {
                $q->where('name', 'like', "%{$busqueda}%")
                  ->orWhere('email', 'like', "%{$busqueda}%");
            });
        }

        if ($request->filled('desde')) {
            $query->whereDate('created_at', '>=', $request->desde);
        }

        if ($request->filled('hasta')) {
            $query->whereDate('created_at', '<=', $request->hasta);
        }

        $pagos = $query->paginate(25)->withQueryString();

        // Resumen rápido (respeta los mismos filtros de fecha/curso si se aplicaron)
        $resumenQuery = Pago::query();
        if ($request->filled('desde')) $resumenQuery->whereDate('created_at', '>=', $request->desde);
        if ($request->filled('hasta')) $resumenQuery->whereDate('created_at', '<=', $request->hasta);

        $resumen = [
            'total_aprobado' => (clone $resumenQuery)->where('estado', 'aprobado')->sum('monto'),
            'cantidad_aprobados' => (clone $resumenQuery)->where('estado', 'aprobado')->count(),
            'cantidad_pendientes' => (clone $resumenQuery)->where('estado', 'pendiente')->count(),
            'cantidad_rechazados' => (clone $resumenQuery)->whereIn('estado', ['rechazado', 'error'])->count(),
        ];

        $cursos = Curso::orderBy('nombre')->get(['id', 'nombre']);

        return view('admin.pagos.index', compact('pagos', 'resumen', 'cursos'));
    }

    public function show(Pago $pago)
    {
        $pago->load(['estudiante.user', 'curso', 'mensualidad', 'registradoPor']);

        return view('admin.pagos.show', compact('pago'));
    }

    /**
     * Formulario para registrar un pago manual (efectivo/transferencia directa),
     * muy común en instituciones donde no todos los estudiantes pagan en línea.
     */
    public function create()
    {
        $estudiantes = Estudiante::with('user')->get();
        $cursos = Curso::orderBy('nombre')->get();

        return view('admin.pagos.create', compact('estudiantes', 'cursos'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'estudiante_id' => ['required', 'exists:estudiantes,id'],
            'curso_id' => ['required', 'exists:cursos,id'],
            'mensualidad_id' => ['nullable', 'exists:mensualidades,id'],
            'concepto' => ['required', 'in:matricula,mensualidad'],
            'metodo_pago' => ['required', 'in:efectivo,transferencia,otro'],
            'monto' => ['required', 'numeric', 'min:0'],
            'notas' => ['nullable', 'string', 'max:1000'],
        ]);

        $pago = Pago::create([
            'estudiante_id' => $data['estudiante_id'],
            'curso_id' => $data['curso_id'],
            'mensualidad_id' => $data['mensualidad_id'] ?? null,
            'concepto' => $data['concepto'],
            'pasarela' => 'manual',
            'metodo_pago' => $data['metodo_pago'],
            'monto' => $data['monto'],
            'moneda' => 'COP',
            'referencia' => 'MANUAL-' . Str::upper(Str::random(10)) . '-' . time(),
            'estado' => 'aprobado',
            'pagado_en' => now(),
            'registrado_por' => Auth::id(),
            'notas' => $data['notas'] ?? null,
        ]);

        // Mismo efecto que un pago aprobado por pasarela: inscribe o marca la mensualidad como pagada.
        $pago->activarMatriculaSiCorresponde();
        if ($pago->concepto === 'mensualidad' && $pago->mensualidad) {
            $pago->mensualidad->marcarComoPagada();
        }

        return redirect()->route('admin.pagos.index')
            ->with(['toast' => 2, 'title' => 'Pago registrado', 'info' => 'El pago manual quedó registrado y aprobado.', 'icon' => 'success']);
    }

    /**
     * Anula un pago (por ejemplo, si se registró por error). No revierte
     * la inscripción automáticamente: eso se gestiona aparte si aplica.
     */
    public function anular(Pago $pago)
    {
        abort_if($pago->estado === 'anulado', 422, 'Este pago ya está anulado.');

        $pago->update(['estado' => 'anulado']);

        return back()->with(['toast' => 3, 'title' => 'Pago anulado', 'info' => 'El pago fue marcado como anulado.', 'icon' => 'info']);
    }

    /**
     * Devuelve las mensualidades pendientes de un estudiante en un curso,
     * usado por el formulario de registro manual vía AJAX.
     */
    public function mensualidadesDe(Estudiante $estudiante, Curso $curso)
    {
        $mensualidades = Mensualidad::where('estudiante_id', $estudiante->id)
            ->where('curso_id', $curso->id)
            ->whereIn('estado', ['pendiente', 'vencida'])
            ->orderBy('periodo_mes')
            ->get(['id', 'periodo_mes', 'monto']);

        return response()->json($mensualidades);
    }
}
