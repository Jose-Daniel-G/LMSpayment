<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('mensualidades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('estudiante_id')->constrained('estudiantes')->onDelete('cascade');
            $table->foreignId('curso_id')->constrained('cursos')->onDelete('cascade');
            $table->string('periodo_mes', 20); // Ej: "2026-08"
            $table->decimal('monto', 12, 2);
            $table->date('fecha_vencimiento')->nullable();
            $table->enum('estado', ['pendiente', 'pagada', 'vencida', 'anulada'])->default('pendiente');
            $table->timestamps();

            $table->unique(['estudiante_id', 'curso_id', 'periodo_mes']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mensualidades');
    }
};
