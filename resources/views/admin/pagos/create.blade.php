@extends('adminlte::page')

@section('title', 'Registrar Pago Manual')

@section('content_header')
    <h1>Registrar Pago Manual</h1>
    <p class="text-muted small mb-0">Para pagos en efectivo, transferencia directa o cualquier caso que no pasó por una pasarela en línea.</p>
@stop

@section('content')
<div class="card card-outline card-success">
    <div class="card-body">
        <form action="{{ route('admin.pagos.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="estudiante_id">Estudiante</label>
                <select name="estudiante_id" id="estudiante_id" class="form-control @error('estudiante_id') is-invalid @enderror" required>
                    <option value="">Selecciona un estudiante</option>
                    @foreach($estudiantes as $est)
                        <option value="{{ $est->id }}" data-cursos="{{ $est->cursos()->pluck('cursos.id')->join(',') }}"
                            @selected(old('estudiante_id') == $est->id)>
                            {{ $est->nombre_completo }} ({{ $est->user->email ?? 'sin correo' }})
                        </option>
                    @endforeach
                </select>
                @error('estudiante_id') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label for="curso_id">Curso</label>
                <select name="curso_id" id="curso_id" class="form-control @error('curso_id') is-invalid @enderror" required>
                    <option value="">Selecciona primero un estudiante</option>
                    @foreach($cursos as $curso)
                        <option value="{{ $curso->id }}" @selected(old('curso_id') == $curso->id)>{{ $curso->nombre }}</option>
                    @endforeach
                </select>
                <small class="text-muted">Se filtra automáticamente a los cursos en los que el estudiante ya está inscrito. Si es matrícula nueva, deja el estudiante y elige el curso al que se va a inscribir.</small>
                @error('curso_id') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label for="concepto">Concepto</label>
                <select name="concepto" id="concepto" class="form-control @error('concepto') is-invalid @enderror" required>
                    <option value="matricula" @selected(old('concepto', 'matricula') === 'matricula')>Matrícula (inscribe automáticamente si aprueba)</option>
                    <option value="mensualidad" @selected(old('concepto') === 'mensualidad')>Mensualidad</option>
                </select>
                @error('concepto') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-group" id="grupo-mensualidad" style="display:none;">
                <label for="mensualidad_id">Mensualidad pendiente</label>
                <select name="mensualidad_id" id="mensualidad_id" class="form-control">
                    <option value="">Selecciona estudiante y curso primero</option>
                </select>
                <small class="text-muted">Si no aparece ninguna, puedes dejarlo vacío y solo se registrará el pago sin marcar una mensualidad específica.</small>
            </div>

            <div class="form-group">
                <label for="metodo_pago">Método</label>
                <select name="metodo_pago" id="metodo_pago" class="form-control @error('metodo_pago') is-invalid @enderror" required>
                    <option value="efectivo" @selected(old('metodo_pago', 'efectivo') === 'efectivo')>Efectivo</option>
                    <option value="transferencia" @selected(old('metodo_pago') === 'transferencia')>Transferencia bancaria</option>
                    <option value="otro" @selected(old('metodo_pago') === 'otro')>Otro</option>
                </select>
                @error('metodo_pago') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label for="monto">Monto (COP)</label>
                <input type="number" step="0.01" min="0" name="monto" id="monto" class="form-control @error('monto') is-invalid @enderror"
                       value="{{ old('monto') }}" required>
                @error('monto') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label for="notas">Notas (opcional)</label>
                <textarea name="notas" id="notas" class="form-control" rows="2" placeholder="Ej: recibo #123, pagó en secretaría">{{ old('notas') }}</textarea>
            </div>

            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Este pago quedará registrado como <strong>aprobado de inmediato</strong>. Si es matrícula, el estudiante quedará inscrito automáticamente en el curso.
            </div>

            <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Registrar pago</button>
            <a href="{{ route('admin.pagos.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@stop

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const estudianteSelect = document.getElementById('estudiante_id');
    const cursoSelect = document.getElementById('curso_id');
    const conceptoSelect = document.getElementById('concepto');
    const grupoMensualidad = document.getElementById('grupo-mensualidad');
    const mensualidadSelect = document.getElementById('mensualidad_id');
    const todasLasOpcionesCurso = Array.from(cursoSelect.options).slice(1); // sin el placeholder

    function filtrarCursosPorEstudiante() {
        const selected = estudianteSelect.selectedOptions[0];
        const cursosIds = (selected?.dataset.cursos || '').split(',').filter(Boolean);

        cursoSelect.innerHTML = '<option value="">Selecciona un curso</option>';
        todasLasOpcionesCurso.forEach(opt => {
            if (cursosIds.length === 0 || cursosIds.includes(opt.value)) {
                cursoSelect.appendChild(opt.cloneNode(true));
            }
        });
    }

    function toggleMensualidad() {
        grupoMensualidad.style.display = conceptoSelect.value === 'mensualidad' ? 'block' : 'none';
        if (conceptoSelect.value === 'mensualidad') cargarMensualidades();
    }

    async function cargarMensualidades() {
        const estudianteId = estudianteSelect.value;
        const cursoId = cursoSelect.value;
        mensualidadSelect.innerHTML = '<option value="">Cargando...</option>';

        if (!estudianteId || !cursoId) {
            mensualidadSelect.innerHTML = '<option value="">Selecciona estudiante y curso primero</option>';
            return;
        }

        try {
            const res = await fetch(`/admin/pagos/mensualidades/${estudianteId}/${cursoId}`, { headers: { 'Accept': 'application/json' } });
            const data = await res.json();
            mensualidadSelect.innerHTML = '<option value="">Sin mensualidad específica</option>';
            data.forEach(m => {
                const opt = document.createElement('option');
                opt.value = m.id;
                opt.textContent = `${m.periodo_mes} - $${Number(m.monto).toLocaleString('es-CO')}`;
                mensualidadSelect.appendChild(opt);
            });
        } catch (err) {
            mensualidadSelect.innerHTML = '<option value="">No se pudieron cargar las mensualidades</option>';
        }
    }

    estudianteSelect.addEventListener('change', function () {
        filtrarCursosPorEstudiante();
        if (conceptoSelect.value === 'mensualidad') cargarMensualidades();
    });
    cursoSelect.addEventListener('change', function () {
        if (conceptoSelect.value === 'mensualidad') cargarMensualidades();
    });
    conceptoSelect.addEventListener('change', toggleMensualidad);

    // Estado inicial
    filtrarCursosPorEstudiante();
    toggleMensualidad();
});
</script>
@stop
