<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class VerificarCorreosExistentes extends Command
{
    protected $signature = 'usuarios:verificar-correos';

    protected $description = 'Marca como verificado el correo de todos los usuarios que aún no lo tienen (fix retroactivo: antes del arreglo, las cuentas creadas desde el panel de admin quedaban sin poder iniciar sesión por el middleware "verified").';

    public function handle(): int
    {
        $afectados = User::whereNull('email_verified_at')->count();

        if ($afectados === 0) {
            $this->info('No hay usuarios pendientes por verificar. Todo en orden.');
            return self::SUCCESS;
        }

        User::whereNull('email_verified_at')->update(['email_verified_at' => now()]);

        $this->info("Listo. Se verificó el correo de {$afectados} usuario(s) que estaban bloqueados.");

        return self::SUCCESS;
    }
}
