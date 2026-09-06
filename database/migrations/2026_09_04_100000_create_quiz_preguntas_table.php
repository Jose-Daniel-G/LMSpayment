<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Preguntas de opción múltiple para las Tareas de tipo 'quiz'.
     * Cada pregunta puede ser de respuesta única (radio) o de
     * respuesta múltiple (checkboxes), según 'tipo_respuesta'.
     */
    public function up(): void
    {
        Schema::create('quiz_preguntas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tarea_id')->constrained('tareas')->cascadeOnDelete();

            $table->text('enunciado');
            $table->enum('tipo_respuesta', ['unica', 'multiple'])->default('unica');
            $table->decimal('puntaje', 5, 2)->default(1.00); // Peso relativo de la pregunta dentro del quiz
            $table->integer('orden')->default(0);

            $table->timestamps();

            $table->index(['tarea_id', 'orden']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_preguntas');
    }
};
