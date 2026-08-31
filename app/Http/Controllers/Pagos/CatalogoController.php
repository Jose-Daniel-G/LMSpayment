<?php

namespace App\Http\Controllers\Pagos;

use App\Http\Controllers\Controller;
use App\Models\Curso;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CatalogoController extends Controller
{
    /**
     * Cursos activos en los que el estudiante autenticado NO está inscrito todavía.
     */
    public function index()
    {
        $estudiante = Auth::user()->estudiante;

        $cursos = Curso::where('estado', true)
            ->whereDoesntHave('estudiantes', function ($query) use ($estudiante) {
                $query->where('estudiantes.id', $estudiante->id);
            })
            ->orderBy('nombre')
            ->get();

        return view('estudiante.catalogo.index', compact('cursos'));
    }

    /**
     * Inscripción inmediata para cursos sin costo de matrícula.
     * Los cursos con precio deben pasar por el flujo de pago
     * (PagoController@seleccionarMatricula), que inscribe automáticamente
     * cuando el pago queda aprobado.
     */
    public function inscribirseGratis(Curso $curso)
    {
        abort_if($curso->precio_matricula > 0, 422, 'Este curso requiere pago de matrícula. Usa el botón "Pagar e inscribirme".');

        $estudiante = Auth::user()->estudiante;

        $yaInscrito = DB::table('estudiante_curso')
            ->where('estudiante_id', $estudiante->id)
            ->where('curso_id', $curso->id)
            ->exists();

        if (! $yaInscrito) {
            DB::table('estudiante_curso')->insert([
                'estudiante_id' => $estudiante->id,
                'curso_id' => $curso->id,
                'horas_realizadas' => 0,
                'fecha_inscripcion' => now(),
                'estado' => 'activo',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return redirect()->route('estudiante.catalogo.index')
            ->with(['toast' => 2, 'title' => 'Inscripción exitosa', 'info' => 'Quedaste inscrito en "' . $curso->nombre . '".', 'icon' => 'success']);
    }
}
