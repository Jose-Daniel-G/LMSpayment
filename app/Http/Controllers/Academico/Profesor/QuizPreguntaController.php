<?php

namespace App\Http\Controllers\Academico\Profesor;

use App\Http\Controllers\Controller;
use App\Models\QuizPregunta;
use App\Models\Tarea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class QuizPreguntaController extends Controller
{
    /**
     * Verifica que el profesor autenticado sea dueño del curso de la tarea
     * y que la tarea sea efectivamente de tipo 'quiz'.
     */
    private function autorizarQuiz(Tarea $tarea): void
    {
        $profesor = Auth::user()->profesor;

        abort_unless(
            $profesor && $profesor->cursos->contains($tarea->curso_id),
            403,
            'No tienes acceso a esta tarea.'
        );

        abort_unless($tarea->esQuiz(), 404, 'Esta actividad no es un quiz.');
    }

    /**
     * Reglas de validación compartidas entre store() y update().
     */
    private function reglasPregunta(): array
    {
        return [
            'enunciado' => 'required|string|max:2000',
            'tipo_respuesta' => 'required|in:unica,multiple',
            'puntaje' => 'nullable|numeric|min:0.01|max:100',
            'opciones' => 'required|array|min:2|max:10',
            'opciones.*.texto' => 'required|string|max:500',
            'opciones.*.correcta' => 'required|in:0,1',
        ];
    }

    /**
     * Valida la lógica de negocio de las opciones marcadas como correctas
     * según el tipo de respuesta (única vs. múltiple).
     */
    private function validarCantidadCorrectas(Request $request)
    {
        $correctas = collect($request->opciones)
            ->filter(fn ($op) => (int) ($op['correcta'] ?? 0) === 1)
            ->count();

        if ($correctas < 1) {
            return 'Debes marcar al menos una opción como correcta.';
        }

        if ($request->tipo_respuesta === 'unica' && $correctas > 1) {
            return 'Una pregunta de respuesta única solo puede tener una opción correcta.';
        }

        return null;
    }

    /**
     * Página de gestión de preguntas del quiz (listado + formulario).
     */
    public function index(Tarea $tarea)
    {
        $this->autorizarQuiz($tarea);

        $tarea->load(['preguntas.opciones', 'curso']);

        return view('profesor.tareas.quiz', compact('tarea'));
    }

    public function store(Request $request, Tarea $tarea)
    {
        $this->autorizarQuiz($tarea);

        $data = $request->validate($this->reglasPregunta());

        if ($error = $this->validarCantidadCorrectas($request)) {
            return back()->withInput()->with(['swal' => '1', 'info' => $error, 'icon' => 'error']);
        }

        try {
            DB::beginTransaction();

            $pregunta = QuizPregunta::create([
                'tarea_id' => $tarea->id,
                'enunciado' => $data['enunciado'],
                'tipo_respuesta' => $data['tipo_respuesta'],
                'puntaje' => $data['puntaje'] ?? 1,
                'orden' => $tarea->preguntas()->count(),
            ]);

            foreach ($data['opciones'] as $i => $opcion) {
                $pregunta->opciones()->create([
                    'texto' => $opcion['texto'],
                    'es_correcta' => (int) $opcion['correcta'] === 1,
                    'orden' => $i,
                ]);
            }

            DB::commit();

            return redirect()->route('admin.profesor.tareas.quiz.index', $tarea)
                ->with(['swal' => '1', 'info' => 'Pregunta agregada.', 'icon' => 'success']);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with(['swal' => '1', 'info' => 'Error: ' . $e->getMessage(), 'icon' => 'error']);
        }
    }

    public function update(Request $request, Tarea $tarea, QuizPregunta $pregunta)
    {
        $this->autorizarQuiz($tarea);
        abort_unless($pregunta->tarea_id === $tarea->id, 404);

        $data = $request->validate($this->reglasPregunta());

        if ($error = $this->validarCantidadCorrectas($request)) {
            return back()->withInput()->with(['swal' => '1', 'info' => $error, 'icon' => 'error']);
        }

        try {
            DB::beginTransaction();

            $pregunta->update([
                'enunciado' => $data['enunciado'],
                'tipo_respuesta' => $data['tipo_respuesta'],
                'puntaje' => $data['puntaje'] ?? 1,
            ]);

            // Reemplazamos todas las opciones: es más simple y evita
            // desincronizar respuestas de estudiantes que ya hayan
            // contestado con opciones que cambiaron de texto/estado.
            $pregunta->opciones()->delete();

            foreach ($data['opciones'] as $i => $opcion) {
                $pregunta->opciones()->create([
                    'texto' => $opcion['texto'],
                    'es_correcta' => (int) $opcion['correcta'] === 1,
                    'orden' => $i,
                ]);
            }

            DB::commit();

            return redirect()->route('admin.profesor.tareas.quiz.index', $tarea)
                ->with(['swal' => '1', 'info' => 'Pregunta actualizada.', 'icon' => 'success']);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with(['swal' => '1', 'info' => 'Error: ' . $e->getMessage(), 'icon' => 'error']);
        }
    }

    public function destroy(Tarea $tarea, QuizPregunta $pregunta)
    {
        $this->autorizarQuiz($tarea);
        abort_unless($pregunta->tarea_id === $tarea->id, 404);

        $pregunta->delete();

        return back()->with(['swal' => '1', 'info' => 'Pregunta eliminada.', 'icon' => 'success']);
    }
}
