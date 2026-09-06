<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Registra, por cada Entrega de un quiz, qué opción(es) marcó el
     * estudiante en cada pregunta. Una fila por opción seleccionada
     * (una pregunta de respuesta múltiple puede generar varias filas).
     */
    public function up(): void
    {
        Schema::create('quiz_respuestas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entrega_id')->constrained('entregas')->cascadeOnDelete();
            $table->foreignId('quiz_pregunta_id')->constrained('quiz_preguntas')->cascadeOnDelete();
            $table->foreignId('quiz_opcion_id')->constrained('quiz_opciones')->cascadeOnDelete();

            $table->timestamps();

            $table->unique(['entrega_id', 'quiz_opcion_id']);
            $table->index(['entrega_id', 'quiz_pregunta_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_respuestas');
    }
};
