<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // MySQL no permite ALTER de un enum directamente con Blueprint, así que
        // usamos SQL crudo para ampliar los valores permitidos sin perder datos.
        DB::statement("ALTER TABLE pagos MODIFY pasarela ENUM('wompi', 'paypal', 'manual') NOT NULL DEFAULT 'wompi'");
        DB::statement("ALTER TABLE pagos MODIFY metodo_pago ENUM('nequi', 'pse', 'tarjeta', 'bancolombia_transfer', 'paypal', 'efectivo', 'transferencia', 'otro') NOT NULL DEFAULT 'nequi'");

        Schema::table('pagos', function (Blueprint $table) {
            // Quién registró el pago manualmente (secretaría/admin), null para pagos por pasarela.
            $table->foreignId('registrado_por')->nullable()->after('respuesta_gateway')
                ->constrained('users')->nullOnDelete();
            $table->text('notas')->nullable()->after('registrado_por');
        });
    }

    public function down(): void
    {
        Schema::table('pagos', function (Blueprint $table) {
            $table->dropConstrainedForeignId('registrado_por');
            $table->dropColumn('notas');
        });

        DB::statement("ALTER TABLE pagos MODIFY pasarela ENUM('wompi', 'paypal') NOT NULL DEFAULT 'wompi'");
        DB::statement("ALTER TABLE pagos MODIFY metodo_pago ENUM('nequi', 'pse', 'tarjeta', 'bancolombia_transfer', 'paypal') NOT NULL DEFAULT 'nequi'");
    }
};
