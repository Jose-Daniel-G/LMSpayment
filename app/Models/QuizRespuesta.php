<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizRespuesta extends Model
{
    use HasFactory;

    protected $table = 'quiz_respuestas';

    protected $fillable = [
        'entrega_id',
        'quiz_pregunta_id',
        'quiz_opcion_id',
    ];

    /* ================= RELACIONES ================= */

    public function entrega()
    {
        return $this->belongsTo(Entrega::class);
    }

    public function pregunta()
    {
        return $this->belongsTo(QuizPregunta::class, 'quiz_pregunta_id');
    }

    public function opcion()
    {
        return $this->belongsTo(QuizOpcion::class, 'quiz_opcion_id');
    }
}
