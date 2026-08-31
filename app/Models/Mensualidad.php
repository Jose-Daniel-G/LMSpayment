<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mensualidad extends Model
{
    use HasFactory;

    protected $table = 'mensualidades';

    protected $fillable = [
        'estudiante_id',
        'curso_id',
        'periodo_mes',
        'monto',
        'fecha_vencimiento',
        'estado',
    ];

    protected $casts = [
        'fecha_vencimiento' => 'date',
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

    public function pagos()
    {
        return $this->hasMany(Pago::class);
    }

    public function marcarComoPagada(): void
    {
        $this->update(['estado' => 'pagada']);
    }
}
