<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizOpcion extends Model
{
    use HasFactory;

    protected $table = 'quiz_opciones';

    protected $fillable = [
        'quiz_pregunta_id',
        'texto',
        'es_correcta',
        'orden',
    ];

    protected $casts = [
        'es_correcta' => 'boolean',
    ];

    /* ================= RELACIONES ================= */

    public function pregunta()
    {
        return $this->belongsTo(QuizPregunta::class, 'quiz_pregunta_id');
    }
}
