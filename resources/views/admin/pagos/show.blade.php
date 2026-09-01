@extends('adminlte::page')

@section('title', 'Detalle del Pago')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Pago #{{ $pago->id }}</h1>
        <a href="{{ route('admin.pagos.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>
@stop

@php
    $estados = [
        'pendiente' => ['label' => 'Pendiente', 'color' => 'warning'],
        'aprobado'  => ['label' => 'Aprobado', 'color' => 'success'],
        'rechazado' => ['label' => 'Rechazado', 'color' => 'danger'],
        'anulado'   => ['label' => 'Anulado', 'color' => 'secondary'],
        'error'     => ['label' => 'Error', 'color' => 'danger'],
    ];
@endphp

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card card-outline card-primary">
            <div class="card-header"><h3 class="card-title">Información del pago</h3></div>
            <div class="card-body">
                <p><strong>Estudiante:</strong> {{ $pago->estudiante->nombre_completo ?? '—' }} ({{ $pago->estudiante->user->email ?? '—' }})</p>
                <p><strong>Curso:</strong> {{ $pago->curso->nombre ?? '—' }}</p>
                @if($pago->mensualidad)
                    <p><strong>Mensualidad:</strong> Periodo {{ $pago->mensualidad->periodo_mes }}</p>
                @endif
                <p><strong>Concepto:</strong> <span class="text-capitalize">{{ $pago->concepto }}</span></p>
                <p><strong>Monto:</strong> {{ $pago->moneda === 'COP' ? '$' . number_format($pago->monto, 0, ',', '.') . ' COP' : '$' . number_format($pago->monto, 2) . ' ' . $pago->moneda }}</p>
                <p><strong>Estado:</strong>
                    <span class="badge badge-{{ $estados[$pago->estado]['color'] ?? 'secondary' }}">
                        {{ $estados[$pago->estado]['label'] ?? $pago->estado }}
                    </span>
                </p>
                <p><strong>Fecha de creación:</strong> {{ $pago->created_at->format('d/m/Y H:i') }}</p>
                <p><strong>Fecha de pago:</strong> {{ $pago->pagado_en?->format('d/m/Y H:i') ?? '—' }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card card-outline card-secondary">
            <div class="card-header"><h3 class="card-title">Pasarela y trazabilidad</h3></div>
            <div class="card-body">
                <p><strong>Pasarela:</strong> {{ ucfirst($pago->pasarela) }}</p>
                <p><strong>Método:</strong> {{ $pago->metodo_pago }}</p>
                <p><strong>Referencia interna:</strong> <small class="text-muted">{{ $pago->referencia }}</small></p>
                <p><strong>ID transacción pasarela:</strong> <small class="text-muted">{{ $pago->transaccion_id ?? '—' }}</small></p>

                @if($pago->pasarela === 'manual')
                    <hr>
                    <p><strong>Registrado por:</strong> {{ $pago->registradoPor->name ?? '—' }}</p>
                    @if($pago->notas)
                        <p><strong>Notas:</strong> {{ $pago->notas }}</p>
                    @endif
                @endif

                @if($pago->respuesta_gateway)
                    <hr>
                    <p class="mb-1"><strong>Respuesta de la pasarela (crudo):</strong></p>
                    <pre class="bg-light p-2" style="max-height:200px; overflow:auto; font-size:11px;">{{ json_encode($pago->respuesta_gateway, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                @endif
            </div>
            @can('admin.pagos.anular')
                @if($pago->estado !== 'anulado')
                    <div class="card-footer">
                        <form action="{{ route('admin.pagos.anular', $pago->id) }}" method="POST"
                              onsubmit="return confirm('¿Anular este pago? Esta acción no revierte automáticamente la inscripción del estudiante.');">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                <i class="fas fa-ban"></i> Anular pago
                            </button>
                        </form>
                    </div>
                @endif
            @endcan
        </div>
    </div>
</div>
@stop
