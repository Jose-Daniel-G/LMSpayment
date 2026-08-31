@extends('adminlte::page')

@section('title', 'Catálogo de Cursos')

@section('content_header')
    <h1 class="m-0 text-dark">Catálogo de Cursos</h1>
    <p class="text-muted small mb-0">Explora e inscríbete en los cursos disponibles</p>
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
                    <p class="mb-3">{{ \Illuminate\Support\Str::limit($curso->descripcion, 120) }}</p>

                    <div class="mt-auto">
                        @if($curso->precio_matricula > 0)
                            <h4 class="text-success mb-1">${{ number_format($curso->precio_matricula, 0, ',', '.') }} COP</h4>
                            <p class="text-muted small mb-3">Matrícula única
                                @if($curso->precio_mensualidad > 0)
                                    + ${{ number_format($curso->precio_mensualidad, 0, ',', '.') }} COP/mes
                                @endif
                            </p>
                            <a href="{{ route('estudiante.pagos.matricula', $curso->id) }}" class="btn btn-success btn-block">
                                <i class="fas fa-credit-card"></i> Pagar e inscribirme
                            </a>
                        @else
                            <h4 class="text-info mb-3">Gratis</h4>
                            <form action="{{ route('estudiante.catalogo.inscribirme', $curso->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-primary btn-block">
                                    <i class="fas fa-check-circle"></i> Inscribirme
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> No hay cursos disponibles para inscripción en este momento. Ya podrías estar inscrito en todos los cursos activos.
            </div>
        </div>
    @endforelse
</div>
@stop
