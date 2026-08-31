@extends('adminlte::page')

@section('title', 'Mis Pagos')

@section('content_header')
    <h1 class="m-0 text-dark">Mis Pagos</h1>
    <p class="text-muted small mb-0">Historial de matrículas y mensualidades pagadas</p>
@stop

@php
    $estados = [
        'pendiente' => ['label' => 'Pendiente', 'color' => 'warning'],
        'aprobado'  => ['label' => 'Aprobado', 'color' => 'success'],
        'rechazado' => ['label' => 'Rechazado', 'color' => 'danger'],
        'anulado'   => ['label' => 'Anulado', 'color' => 'secondary'],
        'error'     => ['label' => 'Error', 'color' => 'danger'],
    ];
    $metodos = [
        'nequi' => 'Nequi',
        'pse' => 'PSE',
        'tarjeta' => 'Tarjeta',
        'bancolombia_transfer' => 'Transferencia Bancolombia',
        'paypal' => 'PayPal',
    ];
@endphp

@section('content')

@if($cursosConMatriculaPendiente->isNotEmpty() || $mensualidadesPendientes->isNotEmpty())
<div class="card card-outline card-warning">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-exclamation-circle"></i> Pagos pendientes</h3></div>
    <div class="card-body p-0">
        <table class="table mb-0">
            <tbody>
                @foreach($cursosConMatriculaPendiente as $curso)
                    <tr>
                        <td>Matrícula — <strong>{{ $curso->nombre }}</strong></td>
                        <td>${{ number_format($curso->precio_matricula, 0, ',', '.') }} COP</td>
                        <td class="text-right">
                            <a href="{{ route('estudiante.pagos.matricula', $curso->id) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-credit-card"></i> Pagar ahora
                            </a>
                        </td>
                    </tr>
                @endforeach
                @foreach($mensualidadesPendientes as $mensualidad)
                    <tr>
                        <td>Mensualidad {{ $mensualidad->periodo_mes }} — <strong>{{ $mensualidad->curso->nombre }}</strong></td>
                        <td>${{ number_format($mensualidad->monto, 0, ',', '.') }} COP</td>
                        <td class="text-right">
                            <a href="{{ route('estudiante.pagos.mensualidad', $mensualidad->id) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-credit-card"></i> Pagar ahora
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<div class="card card-outline card-primary">
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Curso</th>
                    <th>Concepto</th>
                    <th>Método</th>
                    <th>Monto</th>
                    <th>Referencia</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pagos as $pago)
                    <tr>
                        <td>{{ $pago->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $pago->curso->nombre ?? '-' }}</td>
                        <td class="text-capitalize">{{ $pago->concepto }}</td>
                        <td>{{ $metodos[$pago->metodo_pago] ?? $pago->metodo_pago }}</td>
                        <td>{{ $pago->moneda === 'COP' ? '$' . number_format($pago->monto, 0, ',', '.') : '$' . number_format($pago->monto, 2) . ' ' . $pago->moneda }}</td>
                        <td><small class="text-muted">{{ $pago->referencia }}</small></td>
                        <td>
                            <span class="badge badge-{{ $estados[$pago->estado]['color'] ?? 'secondary' }}">
                                {{ $estados[$pago->estado]['label'] ?? $pago->estado }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Aún no tienes pagos registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $pagos->links() }}
    </div>
</div>
@stop
