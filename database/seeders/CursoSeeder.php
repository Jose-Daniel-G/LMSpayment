<?php

namespace Database\Seeders;

use App\Models\Curso;
use Illuminate\Database\Seeder;

class CursoSeeder extends Seeder
{
    public function run(): void
    {
        // -----------------[ CURSOS ]--------------------------

        Curso::create([
            'codigo' => 'ANT-2026',
            'nombre' => 'Panorama del Antiguo Testamento',
            'descripcion' => 'Estudio profundo de la historia, leyes y profetas desde el Génesis hasta Malaquías.',
            'periodo' => '2026-1',
            'estado' => true,
        ]);

        Curso::create([
            'codigo' => 'EV-2026',
            'nombre' => 'Evangelismo Personal',
            'descripcion' => 'Técnicas y fundamentos bíblicos para compartir la fe de manera efectiva y práctica.',
            'periodo' => '2026-1',
            'estado' => true,
        ]);

        Curso::create([
            'codigo' => 'TEO-2026',
            'nombre' => 'Teología Sistemática I',
            'descripcion' => 'Estudio de las doctrinas fundamentales: Bibliología, Teología Propia y Antropología.',
            'periodo' => '2026-1',
            'estado' => true,
        ]);

        // Curso de pago, para probar el flujo de matrícula con Nequi/PSE/Tarjeta/PayPal.
        Curso::create([
            'codigo' => 'HOM-2026',
            'nombre' => 'Homilética Avanzada',
            'descripcion' => 'Curso intensivo de preparación y predicación de sermones expositivos, con práctica supervisada.',
            'periodo' => '2026-1',
            'estado' => true,
            'precio_matricula' => 150000,
            'precio_mensualidad' => 50000,
        ]);
    }
}
