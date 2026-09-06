@extends('adminlte::page')

@section('title', 'Preguntas del Quiz')

@section('content_header')
    <h1>
        <i class="fas fa-list-ol"></i> Preguntas de opción múltiple
    </h1>
@stop

@section('content')
<div class="container-fluid">

    <div class="card card-outline card-primary mb-3">
        <div class="card-header">
            <a class="btn btn-link pl-0" href="{{ route('admin.profesor.tareas.show', $tarea->id) }}">
                <i class="fas fa-arrow-left"></i> Volver a la tarea
            </a>
            <h3 class="card-title d-inline-block ml-2 mb-0">{{ $tarea->titulo_tarea }}</h3>
        </div>
        <div class="card-body">
            <p class="mb-1"><strong>Curso:</strong> {{ $tarea->curso->nombre ?? 'N/A' }}</p>
            <p class="mb-0"><strong>Puntaje del quiz:</strong> {{ $tarea->puntaje }}
                <small class="text-muted">(la calificación final se calcula proporcionalmente al puntaje de cada pregunta contestada correctamente)</small>
            </p>
        </div>
    </div>

    {{-- LISTADO DE PREGUNTAS --}}
    <div class="card card-outline card-info mb-3">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-question-circle"></i> Preguntas actuales ({{ $tarea->preguntas->count() }})</h3>
        </div>
        <div class="card-body">
            @forelse($tarea->preguntas as $pregunta)
                <div class="card mb-2">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <span class="badge {{ $pregunta->tipo_respuesta === 'multiple' ? 'badge-warning' : 'badge-secondary' }}">
                                    {{ $pregunta->tipo_respuesta === 'multiple' ? 'Respuesta múltiple' : 'Respuesta única' }}
                                </span>
                                <span class="badge badge-light">Puntaje: {{ $pregunta->puntaje }}</span>
                                <p class="mt-2 mb-2"><strong>{{ $loop->iteration }}.</strong> {{ $pregunta->enunciado }}</p>
                                <ul class="list-unstyled mb-0">
                                    @foreach($pregunta->opciones as $opcion)
                                        <li>
                                            <i class="fas {{ $opcion->es_correcta ? 'fa-check-circle text-success' : 'fa-circle text-muted' }}"></i>
                                            {{ $opcion->texto }}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="text-nowrap">
                                <button class="btn btn-sm btn-warning" data-toggle="modal" data-target="#editarPregunta{{ $pregunta->id }}">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('admin.profesor.tareas.quiz.preguntas.destroy', [$tarea->id, $pregunta->id]) }}"
                                    method="POST" style="display:inline;"
                                    onsubmit="return confirm('¿Eliminar esta pregunta? Esta acción no se puede deshacer.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- MODAL EDITAR PREGUNTA --}}
                <div class="modal fade" id="editarPregunta{{ $pregunta->id }}" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <form action="{{ route('admin.profesor.tareas.quiz.preguntas.update', [$tarea->id, $pregunta->id]) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Editar pregunta</h5>
                                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label>Enunciado</label>
                                        <textarea name="enunciado" class="form-control" rows="2" required>{{ $pregunta->enunciado }}</textarea>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label>Tipo de respuesta</label>
                                            <select name="tipo_respuesta" class="form-control tipo-respuesta-select"
                                                data-container="opciones-editar-{{ $pregunta->id }}" required>
                                                <option value="unica" {{ $pregunta->tipo_respuesta === 'unica' ? 'selected' : '' }}>Única (una sola correcta)</option>
                                                <option value="multiple" {{ $pregunta->tipo_respuesta === 'multiple' ? 'selected' : '' }}>Múltiple (varias correctas)</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Puntaje de la pregunta</label>
                                            <input type="number" name="puntaje" class="form-control" step="0.01" min="0.01"
                                                value="{{ $pregunta->puntaje }}">
                                        </div>
                                    </div>

                                    <label>Opciones de respuesta</label>
                                    <div id="opciones-editar-{{ $pregunta->id }}">
                                        @foreach($pregunta->opciones as $i => $opcion)
                                            <div class="input-group mb-2 fila-opcion">
                                                <div class="input-group-prepend">
                                                    <div class="input-group-text">
                                                        <input type="hidden" name="opciones[{{ $i }}][correcta]" value="0">
                                                        <input type="checkbox" name="opciones[{{ $i }}][correcta]" value="1"
                                                            {{ $opcion->es_correcta ? 'checked' : '' }}
                                                            class="marcar-correcta" data-tipo="{{ $pregunta->tipo_respuesta }}">
                                                    </div>
                                                </div>
                                                <input type="text" name="opciones[{{ $i }}][texto]" class="form-control"
                                                    value="{{ $opcion->texto }}" placeholder="Texto de la opción" required>
                                                <div class="input-group-append">
                                                    <button type="button" class="btn btn-outline-danger btn-quitar-opcion">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-primary btn-agregar-opcion"
                                        data-container="opciones-editar-{{ $pregunta->id }}">
                                        <i class="fas fa-plus"></i> Agregar opción
                                    </button>
                                    <small class="form-text text-muted">Marca la casilla de la(s) opción(es) correcta(s).</small>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                                    <button type="submit" class="btn btn-success">Guardar cambios</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-muted mb-0">Este quiz todavía no tiene preguntas. Agrega la primera abajo.</p>
            @endforelse
        </div>
    </div>

    {{-- FORMULARIO NUEVA PREGUNTA --}}
    <div class="card card-outline card-success">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-plus-circle"></i> Agregar nueva pregunta</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.profesor.tareas.quiz.preguntas.store', $tarea->id) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Enunciado <span class="text-danger">*</span></label>
                    <textarea name="enunciado" class="form-control @error('enunciado') is-invalid @enderror" rows="2"
                        placeholder="Escribe la pregunta..." required>{{ old('enunciado') }}</textarea>
                    @error('enunciado')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Tipo de respuesta <span class="text-danger">*</span></label>
                        <select name="tipo_respuesta" class="form-control tipo-respuesta-select" data-container="opciones-nueva" required>
                            <option value="unica" {{ old('tipo_respuesta') == 'unica' ? 'selected' : '' }}>Única (una sola correcta)</option>
                            <option value="multiple" {{ old('tipo_respuesta') == 'multiple' ? 'selected' : '' }}>Múltiple (varias correctas)</option>
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Puntaje de la pregunta</label>
                        <input type="number" name="puntaje" class="form-control" step="0.01" min="0.01"
                            value="{{ old('puntaje', 1) }}">
                        <small class="text-muted">Peso relativo de esta pregunta dentro del quiz.</small>
                    </div>
                </div>

                <label>Opciones de respuesta <span class="text-danger">*</span></label>
                <div id="opciones-nueva">
                    @for ($i = 0; $i < 2; $i++)
                        <div class="input-group mb-2 fila-opcion">
                            <div class="input-group-prepend">
                                <div class="input-group-text">
                                    <input type="hidden" name="opciones[{{ $i }}][correcta]" value="0">
                                    <input type="checkbox" name="opciones[{{ $i }}][correcta]" value="1" class="marcar-correcta" data-tipo="unica">
                                </div>
                            </div>
                            <input type="text" name="opciones[{{ $i }}][texto]" class="form-control" placeholder="Texto de la opción {{ $i + 1 }}" required>
                            <div class="input-group-append">
                                <button type="button" class="btn btn-outline-danger btn-quitar-opcion"><i class="fas fa-times"></i></button>
                            </div>
                        </div>
                    @endfor
                </div>
                <button type="button" class="btn btn-sm btn-outline-primary btn-agregar-opcion" data-container="opciones-nueva">
                    <i class="fas fa-plus"></i> Agregar opción
                </button>
                <small class="form-text text-muted mb-3">Marca la casilla de la(s) opción(es) correcta(s). Mínimo 2 opciones, máximo 10.</small>

                <div class="mt-3">
                    <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Guardar pregunta</button>
                </div>
            </form>
        </div>
    </div>

</div>
@stop

@section('js')
<script>
    // Contador de filas por contenedor, para nombrar opciones[i] sin colisiones.
    const contadorFilas = {};
    document.querySelectorAll('[id^="opciones-"]').forEach(function (cont) {
        contadorFilas[cont.id] = cont.querySelectorAll('.fila-opcion').length;
    });

    function crearFilaOpcion(containerId, tipo) {
        const idx = contadorFilas[containerId]++;
        const div = document.createElement('div');
        div.className = 'input-group mb-2 fila-opcion';
        div.innerHTML = `
            <div class="input-group-prepend">
                <div class="input-group-text">
                    <input type="hidden" name="opciones[${idx}][correcta]" value="0">
                    <input type="checkbox" name="opciones[${idx}][correcta]" value="1" class="marcar-correcta" data-tipo="${tipo}">
                </div>
            </div>
            <input type="text" name="opciones[${idx}][texto]" class="form-control" placeholder="Texto de la opción" required>
            <div class="input-group-append">
                <button type="button" class="btn btn-outline-danger btn-quitar-opcion"><i class="fas fa-times"></i></button>
            </div>
        `;
        document.getElementById(containerId).appendChild(div);
    }

    document.addEventListener('click', function (e) {
        const btnAgregar = e.target.closest('.btn-agregar-opcion');
        if (btnAgregar) {
            const containerId = btnAgregar.dataset.container;
            const filas = document.getElementById(containerId).querySelectorAll('.fila-opcion').length;
            if (filas >= 10) {
                alert('Máximo 10 opciones por pregunta.');
                return;
            }
            const tipoSelect = document.querySelector(`select[data-container="${containerId}"]`);
            crearFilaOpcion(containerId, tipoSelect ? tipoSelect.value : 'unica');
        }

        const btnQuitar = e.target.closest('.btn-quitar-opcion');
        if (btnQuitar) {
            const contenedor = btnQuitar.closest('[id^="opciones-"]');
            const filas = contenedor.querySelectorAll('.fila-opcion');
            if (filas.length <= 2) {
                alert('Debe haber al menos 2 opciones.');
                return;
            }
            btnQuitar.closest('.fila-opcion').remove();
        }
    });

    // Si la pregunta es de respuesta única, al marcar una opción correcta
    // se desmarcan las demás (comportamiento tipo "radio" sobre checkboxes).
    document.addEventListener('change', function (e) {
        if (!e.target.classList.contains('marcar-correcta')) return;
        const contenedor = e.target.closest('[id^="opciones-"]');
        const tipoSelect = document.querySelector(`select[data-container="${contenedor.id}"]`);
        const esUnica = tipoSelect ? tipoSelect.value === 'unica' : e.target.dataset.tipo === 'unica';

        if (esUnica && e.target.checked) {
            contenedor.querySelectorAll('.marcar-correcta').forEach(function (chk) {
                if (chk !== e.target) chk.checked = false;
            });
        }
    });

    // Al cambiar el tipo de respuesta, actualizar el data-tipo de las casillas existentes
    // y, si pasa a "única", dejar solo la primera marcada como correcta.
    document.addEventListener('change', function (e) {
        if (!e.target.classList.contains('tipo-respuesta-select')) return;
        const containerId = e.target.dataset.container;
        const contenedor = document.getElementById(containerId);
        const casillas = contenedor.querySelectorAll('.marcar-correcta');

        casillas.forEach(chk => chk.dataset.tipo = e.target.value);

        if (e.target.value === 'unica') {
            let yaMarcada = false;
            casillas.forEach(function (chk) {
                if (chk.checked) {
                    if (yaMarcada) chk.checked = false;
                    else yaMarcada = true;
                }
            });
        }
    });
</script>
@stop
