<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pagos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('estudiante_id')->constrained('estudiantes')->onDelete('cascade');
            $table->foreignId('curso_id')->constrained('cursos')->onDelete('cascade');
            $table->foreignId('mensualidad_id')->nullable()->constrained('mensualidades')->onDelete('set null');

            // Tipo de cobro que se está pagando
            $table->enum('concepto', ['matricula', 'mensualidad'])->default('matricula');

            // Pasarela / método de pago usado
            $table->enum('pasarela', ['wompi', 'paypal'])->default('wompi');
            $table->enum('metodo_pago', ['nequi', 'pse', 'tarjeta', 'bancolombia_transfer', 'paypal'])->default('nequi');

            $table->decimal('monto', 12, 2);
            $table->string('moneda', 5)->default('COP');

            // Referencia interna única generada por nosotros (se envía a la pasarela)
            $table->string('referencia')->unique();
            // ID de la transacción devuelto por la pasarela (Wompi transaction id / PayPal order id)
            $table->string('transaccion_id')->nullable();

            $table->enum('estado', ['pendiente', 'aprobado', 'rechazado', 'anulado', 'error'])->default('pendiente');

            // Respuesta cruda de la pasarela, útil para auditoría y soporte
            $table->json('respuesta_gateway')->nullable();

            $table->timestamp('pagado_en')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};
