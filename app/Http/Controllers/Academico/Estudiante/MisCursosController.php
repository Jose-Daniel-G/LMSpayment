<?php

namespace App\Http\Controllers\Academico\Estudiante;

use App\Http\Controllers\Controller;
use App\Models\Curso;
use Illuminate\Support\Facades\Auth;

class MisCursosController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:estudiante.cursos.index')->only('index');
        $this->middleware('permission:estudiante.cursos.show')->only('presentacion');
    }

    /**
     * Listado de todos los cursos en los que el estudiante está inscrito,
     * con acceso directo a Presentación y Módulos de cada uno.
     */
    public function index()
    {
        $estudiante = Auth::user()->estudiante;
        $cursos = $estudiante->cursos()->withCount('modulos')->get();

        return view('estudiante.cursos.index', compact('cursos'));
    }

    /**
     * Presentación (descripción, objetivos, bibliografía, etc.) de UN curso puntual.
     * Reutiliza la misma vista que usa el admin porque no expone acciones administrativas.
     */
    public function presentacion(Curso $curso)
    {
        $estudiante = Auth::user()->estudiante;
        abort_unless($estudiante->cursos->contains($curso->id), 403, 'No estás inscrito en este curso.');

        return view('admin.cursos.show', compact('curso'));
    }
}
