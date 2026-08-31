<?php

namespace App\Console\Commands;

use App\Models\Curso;
use Illuminate\Console\Command;

class MarcarCursoPago extends Command
{
    protected $signature = 'cursos:precio
        {curso : ID o código del curso}
        {matricula : Precio de la matrícula en COP}
        {mensualidad? : Precio de la mensualidad en COP (opcional)}';

    protected $description = 'Asigna precio de matrícula/mensualidad a un curso existente, para probar el flujo de pagos.';

    public function handle(): int
    {
        $identificador = $this->argument('curso');

        $curso = is_numeric($identificador)
            ? Curso::find($identificador)
            : Curso::where('codigo', $identificador)->first();

        if (! $curso) {
            $this->error("No se encontró un curso con ID/código: {$identificador}");
            $this->line('Cursos disponibles:');
            Curso::all(['id', 'codigo', 'nombre'])->each(fn ($c) => $this->line("  #{$c->id} [{$c->codigo}] {$c->nombre}"));

            return self::FAILURE;
        }

        $curso->update([
            'precio_matricula' => $this->argument('matricula'),
            'precio_mensualidad' => $this->argument('mensualidad'),
        ]);

        $this->info("Listo. \"{$curso->nombre}\" ahora cuesta \${$curso->precio_matricula} COP de matrícula" .
            ($curso->precio_mensualidad ? " + \${$curso->precio_mensualidad} COP/mes." : '.'));

        return self::SUCCESS;
    }
}
