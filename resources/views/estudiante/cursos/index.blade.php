@extends('adminlte::page')

@section('title', 'Mis Cursos')

@section('content_header')
    <h1 class="m-0 text-dark">Mis Cursos</h1>
    <p class="text-muted small mb-0">Cursos en los que estás inscrito actualmente</p>
@stop

@section('content')
<div class="row">
    @forelse($cursos as $curso)
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-header bg-primary">
                    <h5 class="card-title text-white mb-0">{{ $curso->nombre }}</h5>
                </div>
                <div class="card-body d-flex flex-column">
                    <p class="text-muted small mb-1">Código: {{ $curso->codigo }} | Período: {{ $curso->periodo }}</p>
                    <p class="mb-3">{{ \Illuminate\Support\Str::limit($curso->descripcion, 100) }}</p>
                    <p class="text-muted small mb-3"><i class="fas fa-layer-group"></i> {{ $curso->modulos_count }} módulo(s)</p>

                    <div class="mt-auto d-flex gap-2">
                        <a href="{{ route('estudiante.cursos.presentacion', $curso->id) }}" class="btn btn-outline-primary btn-sm flex-fill">
                            <i class="fas fa-info-circle"></i> Presentación
                        </a>
                        <a href="{{ route('estudiante.modulos.index', $curso->id) }}" class="btn btn-primary btn-sm flex-fill">
                            <i class="fas fa-layer-group"></i> Módulos
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Aún no estás inscrito en ningún curso.
                <a href="{{ route('estudiante.catalogo.index') }}" class="alert-link">Ve al catálogo de cursos</a> para inscribirte.
            </div>
        </div>
    @endforelse
</div>
@stop
