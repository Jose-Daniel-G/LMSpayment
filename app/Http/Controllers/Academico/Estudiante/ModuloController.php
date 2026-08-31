<?php

namespace App\Http\Controllers\Academico\Estudiante;

use App\Http\Controllers\Controller;
use App\Models\Curso;
use Illuminate\Support\Facades\Auth;

class ModuloController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:estudiante.cursos.index')->only('index');
    }

    /**
     * Módulos de UN curso puntual del estudiante (curso va explícito en la URL,
     * así cada curso tiene su propia dirección y se pueden tener varios a la vez).
     */
    public function index(Curso $curso)
    {
        $estudiante = Auth::user()->estudiante;
        abort_unless($estudiante->cursos->contains($curso->id), 403, 'No estás inscrito en este curso.');

        $modulos = $curso->modulos()->withCount('tareas')->get()
            ->map(function ($modulo) {
                $modulo->desbloqueado = $modulo->estaDesbloqueado();

                return $modulo;
            });

        $profesor = $curso->profesores()->with('user')->first();

        return view('estudiante.modulos.index', compact('curso', 'modulos', 'profesor'));
    }
}
