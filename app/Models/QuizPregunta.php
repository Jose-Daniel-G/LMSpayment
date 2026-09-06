<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizPregunta extends Model
{
    use HasFactory;

    protected $table = 'quiz_preguntas';

    protected $fillable = [
        'tarea_id',
        'enunciado',
        'tipo_respuesta',
        'puntaje',
        'orden',
    ];

    protected $casts = [
        'puntaje' => 'decimal:2',
    ];

    /* ================= RELACIONES ================= */

    public function tarea()
    {
        return $this->belongsTo(Tarea::class);
    }

    public function opciones()
    {
        return $this->hasMany(QuizOpcion::class)->orderBy('orden');
    }

    public function respuestas()
    {
        return $this->hasMany(QuizRespuesta::class);
    }

    /* ================= HELPERS ================= */

    public function esMultiple(): bool
    {
        return $this->tipo_respuesta === 'multiple';
    }

    /**
     * IDs de las opciones correctas de esta pregunta.
     */
    public function opcionesCorrectasIds()
    {
        return $this->opciones->where('es_correcta', true)->pluck('id')->sort()->values();
    }
}
