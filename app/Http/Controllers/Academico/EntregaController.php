<?php

namespace App\Http\Controllers\Academico;

use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use App\Models\Calificacion;
use App\Models\Entrega;
use App\Models\QuizRespuesta;
use App\Models\Tarea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EntregaController extends Controller
{
    public function index(Tarea $tarea)
    {
        // Ver todas las entregas de una tarea
        $entregas = $tarea->entregas()->with(['estudiante.user', 'calificacion', 'archivos'])->get();

        return view('profesor.entregas.index', compact('tarea', 'entregas'));
    }

    public function store(Request $request)
    {
        $tarea = Tarea::findOrFail($request->tarea_id);

        $request->validate([
            'archivo' => 'required|file|mimes:docx,pdf,jpg,jpeg,png|max:51200',
            'comentario' => 'nullable|string',
        ]);

        $estudianteId = auth()->user()->estudiante->id;

        // Evitar doble entrega (respaldo a la restricción unique)
        if ($tarea->entregas()->where('estudiante_id', $estudianteId)->exists()) {
            return back()->withErrors([
                'archivo' => 'Ya enviaste esta tarea. Si necesitas cambiar el archivo, edita tu entrega.',
            ]);
        }

        if ($tarea->fecha_entrega && now()->gt($tarea->fecha_entrega) && !$tarea->permite_entregas_tardias) {
            return back()->withErrors([
                'archivo' => 'La fecha límite de esta tarea ya pasó y no admite entregas tardías.',
            ]);
        }

        // Guardar archivo
        $rutaArchivo = $request->file('archivo')
            ->store('entregas/tarea_' . $tarea->id, 'public');

        Entrega::create([
            'tarea_id'       => $tarea->id,
            'estudiante_id'  => $estudianteId,
            'comentario'     => $request->comentario,
            'archivo'        => $rutaArchivo,
            'fecha_entrega'  => now(),
            'entrega_tardia' => $tarea->fecha_entrega ? now()->gt($tarea->fecha_entrega) : false,
            'estado'         => ($tarea->fecha_entrega && now()->gt($tarea->fecha_entrega)) ? 'tardia' : 'pendiente',
        ]);

        return back()->with('success', 'Entrega enviada correctamente');
    }

    /**
     * El estudiante reemplaza el archivo/comentario de su propia entrega,
     * siempre que aún no haya sido calificada y (si la tarea no admite
     * entregas tardías) que la fecha límite no haya pasado.
     */
    public function update(Request $request, Entrega $entrega)
    {
        abort_unless($entrega->estudiante_id === auth()->user()->estudiante->id, 403);

        $tarea = $entrega->tarea;

        if ($entrega->calificacion) {
            return back()->withErrors(['archivo' => 'Esta entrega ya fue calificada y no se puede modificar.']);
        }

        if ($tarea->fecha_entrega && now()->gt($tarea->fecha_entrega) && !$tarea->permite_entregas_tardias) {
            return back()->withErrors(['archivo' => 'La fecha límite ya pasó, no puedes editar tu entrega.']);
        }

        $request->validate([
            'archivo' => 'nullable|file|mimes:docx,pdf,jpg,jpeg,png|max:51200',
            'comentario' => 'nullable|string',
        ]);

        $data = [
            'comentario' => $request->comentario,
            'fecha_entrega' => now(),
            'entrega_tardia' => $tarea->fecha_entrega ? now()->gt($tarea->fecha_entrega) : false,
            'estado' => ($tarea->fecha_entrega && now()->gt($tarea->fecha_entrega)) ? 'tardia' : 'pendiente',
        ];

        if ($request->hasFile('archivo')) {
            if ($entrega->archivo) {
                Storage::disk('public')->delete($entrega->archivo);
            }
            $data['archivo'] = $request->file('archivo')->store('entregas/tarea_' . $tarea->id, 'public');
        }

        $entrega->update($data);

        return back()->with('success', 'Entrega actualizada correctamente');
    }


    /**
     * El estudiante envía sus respuestas a un quiz de opción múltiple.
     * Se califica automáticamente y se registra la Calificación asociada.
     */
    public function storeQuiz(Request $request, Tarea $tarea)
    {
        abort_unless($tarea->esQuiz(), 404, 'Esta actividad no es un quiz.');

        $estudiante = auth()->user()->estudiante;
        abort_unless(
            $estudiante && $estudiante->cursos->contains($tarea->curso_id),
            403,
            'No tienes acceso a esta tarea.'
        );

        if ($tarea->entregas()->where('estudiante_id', $estudiante->id)->exists()) {
            return back()->withErrors(['quiz' => 'Ya respondiste este quiz.']);
        }

        if ($tarea->fecha_entrega && now()->gt($tarea->fecha_entrega) && !$tarea->permite_entregas_tardias) {
            return back()->withErrors(['quiz' => 'La fecha límite de este quiz ya pasó y no admite entregas tardías.']);
        }

        $preguntas = $tarea->preguntas()->with('opciones')->get();

        if ($preguntas->isEmpty()) {
            return back()->withErrors(['quiz' => 'Este quiz todavía no tiene preguntas configuradas.']);
        }

        $request->validate([
            'respuestas' => 'required|array',
        ]);

        // Verificar que cada opción enviada pertenezca realmente a una
        // pregunta de este quiz (evita respuestas manipuladas por el cliente).
        $idsOpcionesValidas = $preguntas->flatMap(fn ($p) => $p->opciones->pluck('id'))->flip();

        foreach ($request->respuestas as $valor) {
            foreach ((is_array($valor) ? $valor : [$valor]) as $opcionId) {
                if (!isset($idsOpcionesValidas[$opcionId])) {
                    return back()->withErrors(['quiz' => 'La respuesta enviada no es válida.']);
                }
            }
        }

        try {
            DB::beginTransaction();

            $esTardia = $tarea->fecha_entrega && now()->gt($tarea->fecha_entrega);

            $entrega = Entrega::create([
                'tarea_id' => $tarea->id,
                'estudiante_id' => $estudiante->id,
                'comentario' => null,
                'archivo' => null,
                'fecha_entrega' => now(),
                'entrega_tardia' => $esTardia,
                'estado' => 'calificada',
            ]);

            $puntajeObtenido = 0;
            $puntajeTotal = 0;

            foreach ($preguntas as $pregunta) {
                $puntajeTotal += (float) $pregunta->puntaje;

                $seleccionadas = $request->respuestas[$pregunta->id] ?? [];
                $seleccionadas = is_array($seleccionadas) ? $seleccionadas : [$seleccionadas];
                $seleccionadas = collect($seleccionadas)
                    ->map(fn ($v) => (int) $v)
                    ->filter()
                    ->sort()
                    ->values();

                foreach ($seleccionadas as $opcionId) {
                    QuizRespuesta::create([
                        'entrega_id' => $entrega->id,
                        'quiz_pregunta_id' => $pregunta->id,
                        'quiz_opcion_id' => $opcionId,
                    ]);
                }

                $correctas = $pregunta->opcionesCorrectasIds();

                if ($seleccionadas->isNotEmpty() && $seleccionadas->all() === $correctas->all()) {
                    $puntajeObtenido += (float) $pregunta->puntaje;
                }
            }

            $nota = $puntajeTotal > 0
                ? round(($puntajeObtenido / $puntajeTotal) * (float) $tarea->puntaje, 2)
                : 0;

            $profesor = $tarea->curso->profesores()->first();

            if ($profesor) {
                Calificacion::updateOrCreate(
                    ['entrega_id' => $entrega->id],
                    [
                        'estudiante_id' => $estudiante->id,
                        'curso_id' => $tarea->curso_id,
                        'tarea_id' => $tarea->id,
                        'profesor_id' => $profesor->id,
                        'concepto' => $tarea->titulo_tarea,
                        'nota' => $nota,
                        'nota_maxima' => $tarea->puntaje,
                        'tipo_evaluacion' => $tarea->tipo,
                        'fecha_calificacion' => now(),
                        'observaciones' => "Calificación automática: {$puntajeObtenido}/{$puntajeTotal} puntos en preguntas correctas.",
                        'publicada' => true,
                    ]
                );
            }

            DB::commit();

            return redirect()->route('estudiante.tareas.show', $tarea)
                ->with('success', 'Quiz enviado y calificado automáticamente.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['quiz' => 'Error al procesar el quiz: ' . $e->getMessage()]);
        }
    }

    public function calificar(Request $request, Entrega $entrega)
    {
        $request->validate([
            'calificacion' => 'required|numeric|min:0',
            'comentario_profesor' => 'nullable|string',
        ]);

        // Validación lógica: no pasar del puntaje de la tarea
        if ($request->calificacion > $entrega->tarea->puntaje) {
            return back()->withErrors([
                'calificacion' => 'La calificación supera el puntaje máximo',
            ]);
        }

        $entrega->update([
            'calificacion' => $request->calificacion,
            'comentario_profesor' => $request->comentario_profesor,
        ]);

        return back()->with('success', 'Entrega calificada');
    }
}
