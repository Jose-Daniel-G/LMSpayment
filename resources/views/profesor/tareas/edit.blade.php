@extends('adminlte::page')

@section('title', 'Editar Tarea')

@section('content_header')
    <h1><i class="fas fa-edit"></i> Editar Tarea: {{ $tarea->titulo_tarea }}</h1>
@stop

@section('content')
<div class="container-fluid">
    @if ($tarea->tipo === 'quiz')
        <a href="{{ route('admin.profesor.tareas.quiz.index', $tarea->id) }}" class="btn btn-primary mb-3">
            <i class="fas fa-list-ol"></i> Gestionar preguntas del quiz
        </a>
    @endif
    <form action="{{ route('admin.profesor.tareas.update', $tarea->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="row">
            {{-- Columna izquierda --}}
            <div class="col-md-8">
                
                {{-- Información Básica --}}
                <div class="card card-outline card-primary">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-info-circle"></i> Información Básica</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="curso_id">Curso <span class="text-danger">*</span></label>
                            <select name="curso_id" id="curso_id" class="form-control @error('curso_id') is-invalid @enderror" required>
                                @foreach($cursos as $curso)
                                    <option value="{{ $curso->id }}" {{ old('curso_id', $tarea->curso_id) == $curso->id ? 'selected' : '' }}>
                                        {{ $curso->codigo ?? '' }} - {{ $curso->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Módulo --}}
                        <div class="form-group">
                            <label for="modulo_id">Módulo <span class="text-danger">*</span></label>
                            <select name="modulo_id" id="modulo_id" class="form-control @error('modulo_id') is-invalid @enderror" required>
                                <option value="">-- Seleccione un módulo --</option>
                            </select>
                            @error('modulo_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="tipo">Tipo de Actividad <span class="text-danger">*</span></label>
                            <select name="tipo" id="tipo" class="form-control @error('tipo') is-invalid @enderror" required>
                                @php $tipos = ['tarea', 'quiz', 'examen', 'proyecto', 'foro']; @endphp
                                @foreach($tipos as $t)
                                    <option value="{{ $t }}" {{ old('tipo', $tarea->tipo) == $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="titulo_tarea">Título <span class="text-danger">*</span></label>
                            <input type="text" name="titulo_tarea" id="titulo_tarea" class="form-control @error('titulo_tarea') is-invalid @enderror" 
                                   value="{{ old('titulo_tarea', $tarea->titulo_tarea) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="descripcion_tarea">Descripción <span class="text-danger">*</span></label>
                            <textarea name="descripcion_tarea" id="descripcion_tarea" class="form-control @error('descripcion_tarea') is-invalid @enderror" rows="5" required>{{ old('descripcion_tarea', $tarea->descripcion_tarea) }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Requisitos y Criterios --}}
                <div class="card card-outline card-info">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-list-ul"></i> Requisitos y Criterios</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="requisitos">Requisitos (opcional)</label>
                            <textarea name="requisitos" id="requisitos" class="form-control" rows="5"
                                      placeholder="Lista los requisitos que debe cumplir la tarea...">{{ old('requisitos', $tarea->requisitos) }}</textarea>
                            <small class="text-muted">Un requisito por línea</small>
                        </div>
                        <div class="form-group">
                            <label for="criterios_evaluacion">Criterios de Evaluación (opcional)</label>
                            <textarea name="criterios_evaluacion" id="criterios_evaluacion" class="form-control" rows="5"
                                      placeholder="Define cómo se evaluará la tarea...">{{ old('criterios_evaluacion', $tarea->criterios_evaluacion) }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Recursos Actuales y Nuevos --}}
                <div class="card card-outline card-success">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-paperclip"></i> Recursos y Documentos</h3>
                    </div>
                    <div class="card-body">
                        @if($tarea->documentos->count() > 0)
                            <h6>Documentos actuales:</h6>
                            <ul class="list-group mb-3">
                                @foreach($tarea->documentos as $doc)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <span><i class="fas fa-file-alt"></i> {{ $doc->titulo }}</span>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ asset('storage/'.$doc->archivo) }}" target="_blank" class="btn btn-info"><i class="fas fa-eye"></i></a>
                                            <button type="button" class="btn btn-danger" onclick="eliminarArchivo({{ $doc->id }})"><i class="fas fa-trash"></i></button>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        <div class="form-group">
                            <label for="documentos">Agregar nuevos archivos</label>
                            <div class="custom-file">
                                <input type="file" name="documentos[]" id="documentos" class="custom-file-input" multiple>
                                <label class="custom-file-label" for="documentos">Seleccionar archivos...</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Columna derecha --}}
            <div class="col-md-4">
                {{-- Fechas --}}
                <div class="card card-outline card-warning">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-calendar-alt"></i> Fechas</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="fecha_apertura">Apertura</label>
                            <input type="datetime-local" name="fecha_apertura" id="fecha_apertura" class="form-control" 
                                   value="{{ old('fecha_apertura', $tarea->fecha_apertura ? date('Y-m-d\TH:i', strtotime($tarea->fecha_apertura)) : '') }}">
                        </div>
                        <div class="form-group">
                            <label for="fecha_entrega">Entrega <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="fecha_entrega" id="fecha_entrega" class="form-control" 
                                   value="{{ old('fecha_entrega', date('Y-m-d\TH:i', strtotime($tarea->fecha_entrega))) }}" required>
                        </div>
                    </div>
                </div>

                {{-- Calificación --}}
                <div class="card card-outline card-primary">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-star"></i> Calificación</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Nota Máxima</label>
                            <p class="form-control-plaintext">5.0 (todas las tareas usan la misma escala de evaluación)</p>
                            <input type="hidden" name="puntaje" value="5.0">
                        </div>

                        <div class="custom-control custom-checkbox mb-3">
                            <input type="checkbox" class="custom-control-input" id="permite_entregas_tardias" name="permite_entregas_tardias" 
                                   {{ old('permite_entregas_tardias', $tarea->permite_entregas_tardias) ? 'checked' : '' }} onchange="togglePenalizacion()">
                            <label class="custom-control-label" for="permite_entregas_tardias">Permitir entregas tardías</label>
                        </div>

                        <div id="div_penalizacion" class="form-group" style="display: none;">
                            <label for="penalizacion_tardia">Penalización (%)</label>
                            <input type="number" name="penalizacion_tardia" id="penalizacion_tardia" class="form-control" value="{{ old('penalizacion_tardia', $tarea->penalizacion_tardia) }}">
                        </div>
                    </div>
                </div>

                {{-- Formato de Entrega --}}
                <div class="card card-outline card-info">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-upload"></i> Formato de Entrega</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="formato_entrega">Tipo de Entrega <span class="text-danger">*</span></label>
                            <select name="formato_entrega" id="formato_entrega" class="form-control @error('formato_entrega') is-invalid @enderror" required>
                                <option value="archivo" {{ old('formato_entrega', $tarea->formato_entrega) == 'archivo' ? 'selected' : '' }}>Solo archivos</option>
                                <option value="enlace" {{ old('formato_entrega', $tarea->formato_entrega) == 'enlace' ? 'selected' : '' }}>Solo enlace (URL)</option>
                                <option value="texto" {{ old('formato_entrega', $tarea->formato_entrega) == 'texto' ? 'selected' : '' }}>Solo texto</option>
                                <option value="ambos" {{ old('formato_entrega', $tarea->formato_entrega) == 'ambos' ? 'selected' : '' }}>Archivos y enlace</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Visibilidad --}}
                <div class="card card-outline card-secondary">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-eye"></i> Visibilidad</h3>
                    </div>
                    <div class="card-body">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="visible" name="visible"
                                   {{ old('visible', $tarea->visible) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="visible">Visible para estudiantes</label>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-save"></i> Guardar Cambios</button>
                        <a href="{{ route('admin.profesor.tareas.index') }}" class="btn btn-secondary btn-block">Cancelar</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<form id="form-eliminar-doc" action="" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>
@stop

@section('js')
<script>
    const cursosData = @json($cursos);
    const moduloActualId = "{{ old('modulo_id', $tarea->modulo_id) }}";

    function cargarModulos(cursoId, selectedModuloId = null) {
        const moduloSelect = document.getElementById('modulo_id');
        moduloSelect.innerHTML = '<option value="">-- Seleccione un módulo --</option>';

        const curso = cursosData.find(c => c.id == cursoId);
        if (curso && curso.modulos && curso.modulos.length > 0) {
            curso.modulos.forEach(mod => {
                const option = document.createElement('option');
                option.value = mod.id;
                option.textContent = mod.nombre;
                if (selectedModuloId && selectedModuloId == mod.id) {
                    option.selected = true;
                }
                moduloSelect.appendChild(option);
            });
        }
    }

    document.getElementById('curso_id').addEventListener('change', function() {
        cargarModulos(this.value);
    });

    function togglePenalizacion() {
        const checkbox = document.getElementById('permite_entregas_tardias');
        const div = document.getElementById('div_penalizacion');
        div.style.display = checkbox.checked ? 'block' : 'none';
    }

    function eliminarArchivo(docId) {
        if(confirm('¿Estás seguro de eliminar este documento?')) {
            const form = document.getElementById('form-eliminar-doc');
            form.action = `/profesor/tareas/documentos/${docId}`;
            form.submit();
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        togglePenalizacion();
        const cursoIdInicial = document.getElementById('curso_id').value;
        if (cursoIdInicial) {
            cargarModulos(cursoIdInicial, moduloActualId);
        }
    });
</script>
@stop