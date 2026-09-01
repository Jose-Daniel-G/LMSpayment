<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Pago extends Model
{
    use HasFactory;

    protected $table = 'pagos';

    protected $fillable = [
        'estudiante_id',
        'curso_id',
        'mensualidad_id',
        'concepto',
        'pasarela',
        'metodo_pago',
        'monto',
        'moneda',
        'referencia',
        'transaccion_id',
        'estado',
        'respuesta_gateway',
        'pagado_en',
        'registrado_por',
        'notas',
    ];

    protected $casts = [
        'respuesta_gateway' => 'array',
        'pagado_en' => 'datetime',
        'monto' => 'decimal:2',
    ];

    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class);
    }

    public function curso()
    {
        return $this->belongsTo(Curso::class);
    }

    public function mensualidad()
    {
        return $this->belongsTo(Mensualidad::class);
    }

    public function registradoPor()
    {
        return $this->belongsTo(User::class, 'registrado_por');
    }

    public function estaAprobado(): bool
    {
        return $this->estado === 'aprobado';
    }

    public function scopeAprobados($query)
    {
        return $query->where('estado', 'aprobado');
    }

    /**
     * Si este pago es de matrícula y quedó aprobado, inscribe al estudiante
     * en el curso automáticamente (si aún no lo estaba). Se llama desde el
     * webhook de Wompi, la captura de PayPal y el polling de estado.
     */
    public function activarMatriculaSiCorresponde(): void
    {
        if ($this->concepto !== 'matricula' || $this->estado !== 'aprobado') {
            return;
        }

        $yaInscrito = DB::table('estudiante_curso')
            ->where('estudiante_id', $this->estudiante_id)
            ->where('curso_id', $this->curso_id)
            ->exists();

        if (! $yaInscrito) {
            DB::table('estudiante_curso')->insert([
                'estudiante_id' => $this->estudiante_id,
                'curso_id' => $this->curso_id,
                'horas_realizadas' => 0,
                'fecha_inscripcion' => now(),
                'estado' => 'activo',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
