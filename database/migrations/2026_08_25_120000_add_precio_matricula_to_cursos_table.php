<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('cursos', function (Blueprint $table) {
            // Precio de matrícula/inscripción del curso. Null = curso sin costo.
            $table->decimal('precio_matricula', 12, 2)->nullable()->default(null)->after('fecha_fin');
            // Valor de la mensualidad/pensión asociada al curso (si aplica).
            $table->decimal('precio_mensualidad', 12, 2)->nullable()->default(null)->after('precio_matricula');
        });
    }

    public function down(): void
    {
        Schema::table('cursos', function (Blueprint $table) {
            $table->dropColumn(['precio_matricula', 'precio_mensualidad']);
        });
    }
};
