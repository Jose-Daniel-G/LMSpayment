@extends('adminlte::page')

@section('title', 'Administración de Pagos')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Administración de Pagos</h1>
        @can('admin.pagos.store')
            <a href="{{ route('admin.pagos.create') }}" class="btn btn-success">
                <i class="fas fa-plus"></i> Registrar pago manual
            </a>
        @endcan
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
    $pasarelas = ['wompi' => 'Wompi', 'paypal' => 'PayPal', 'manual' => 'Manual'];
    $metodos = [
        'nequi' => 'Nequi', 'pse' => 'PSE', 'tarjeta' => 'Tarjeta',
        'bancolombia_transfer' => 'Transf. Bancolombia', 'paypal' => 'PayPal',
        'efectivo' => 'Efectivo', 'transferencia' => 'Transferencia', 'otro' => 'Otro',
    ];
@endphp

@section('content')

{{-- Resumen --}}
<div class="row">
    <div class="col-md-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>${{ number_format($resumen['total_aprobado'], 0, ',', '.') }}</h3>
                <p>Total aprobado (COP)</p>
            </div>
            <div class="icon"><i class="fas fa-coins"></i></div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $resumen['cantidad_aprobados'] }}</h3>
                <p>Pagos aprobados</p>
            </div>
            <div class="icon"><i class="fas fa-check-circle"></i></div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $resumen['cantidad_pendientes'] }}</h3>
                <p>Pendientes</p>
            </div>
            <div class="icon"><i class="fas fa-clock"></i></div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>{{ $resumen['cantidad_rechazados'] }}</h3>
                <p>Rechazados/Error</p>
            </div>
            <div class="icon"><i class="fas fa-times-circle"></i></div>
        </div>
    </div>
</div>

<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title">Filtros</h3>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('admin.pagos.index') }}" class="row g-2">
            <div class="col-md-3 mb-2">
                <label class="small mb-1">Estudiante</label>
                <input type="text" name="estudiante" class="form-control" placeholder="Nombre o correo"
                       value="{{ request('estudiante') }}">
            </div>
            <div class="col-md-3 mb-2">
                <label class="small mb-1">Curso</label>
                <select name="curso_id" class="form-control">
                    <option value="">Todos</option>
                    @foreach ($cursos as $curso)
                        <option value="{{ $curso->id }}" @selected(request('curso_id') == $curso->id)>{{ $curso->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 mb-2">
                <label class="small mb-1">Estado</label>
                <select name="estado" class="form-control">
                    <option value="">Todos</option>
                    @foreach ($estados as $valor => $info)
                        <option value="{{ $valor }}" @selected(request('estado') === $valor)>{{ $info['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 mb-2">
                <label class="small mb-1">Pasarela</label>
                <select name="pasarela" class="form-control">
                    <option value="">Todas</option>
                    @foreach ($pasarelas as $valor => $label)
                        <option value="{{ $valor }}" @selected(request('pasarela') === $valor)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 mb-2">
                <label class="small mb-1">Concepto</label>
                <select name="concepto" class="form-control">
                    <option value="">Todos</option>
                    <option value="matricula" @selected(request('concepto') === 'matricula')>Matrícula</option>
                    <option value="mensualidad" @selected(request('concepto') === 'mensualidad')>Mensualidad</option>
                </select>
            </div>

            <div class="col-md-3 mb-2">
                <label class="small mb-1">Desde</label>
                <input type="date" name="desde" class="form-control" value="{{ request('desde') }}">
            </div>
            <div class="col-md-3 mb-2">
                <label class="small mb-1">Hasta</label>
                <input type="date" name="hasta" class="form-control" value="{{ request('hasta') }}">
            </div>
            <div class="col-md-6 mb-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary mr-2"><i class="fas fa-filter"></i> Filtrar</button>
                <a href="{{ route('admin.pagos.index') }}" class="btn btn-secondary">Limpiar</a>
            </div>
        </form>
    </div>
</div>

<div class="card card-outline card-secondary">
    <div class="card-header">
        <h3 class="card-title">Pagos ({{ $pagos->total() }})</h3>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped table-bordered table-hover table-sm mb-0">
            <thead class="thead-dark">
                <tr>
                    <th>Fecha</th>
                    <th>Estudiante</th>
                    <th>Curso</th>
                    <th>Concepto</th>
                    <th>Pasarela</th>
                    <th>Método</th>
                    <th>Monto</th>
                    <th>Estado</th>
                    <th class="text-center">Detalle</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pagos as $pago)
                    <tr>
                        <td>{{ $pago->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $pago->estudiante->nombre_completo ?? '—' }}</td>
                        <td>{{ $pago->curso->nombre ?? '—' }}</td>
                        <td class="text-capitalize">{{ $pago->concepto }}</td>
                        <td>{{ $pasarelas[$pago->pasarela] ?? $pago->pasarela }}</td>
                        <td>{{ $metodos[$pago->metodo_pago] ?? $pago->metodo_pago }}</td>
                        <td>{{ $pago->moneda === 'COP' ? '$' . number_format($pago->monto, 0, ',', '.') : '$' . number_format($pago->monto, 2) . ' ' . $pago->moneda }}</td>
                        <td>
                            <span class="badge badge-{{ $estados[$pago->estado]['color'] ?? 'secondary' }}">
                                {{ $estados[$pago->estado]['label'] ?? $pago->estado }}
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.pagos.show', $pago->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">No hay pagos que coincidan con los filtros.</td>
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
