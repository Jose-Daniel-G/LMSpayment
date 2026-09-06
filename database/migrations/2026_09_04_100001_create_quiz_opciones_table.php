<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('quiz_opciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_pregunta_id')->constrained('quiz_preguntas')->cascadeOnDelete();

            $table->string('texto', 500);
            $table->boolean('es_correcta')->default(false);
            $table->integer('orden')->default(0);

            $table->timestamps();

            $table->index(['quiz_pregunta_id', 'orden']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_opciones');
    }
};
