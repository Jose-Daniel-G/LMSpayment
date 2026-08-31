<div id="custom-tabs-three-descripcion" class="mt-4">
    <div class="row">
        <div class="col-12">
            {{-- ================= DESCRIPCIÓN ================= --}}
            <h4>Descripción del curso</h4>

            {{-- Código y Nombre del curso --}}
            <div class="form-group">
                <div class="row">
                    {{-- Código del curso --}}
                    <div class="col-md-4">
                        <label for="codigo">Código</label>
                        <input type="text" name="codigo" id="codigo" class="form-control"
                            placeholder="COD-001"
                            value="{{ old('codigo', $curso->codigo) }}" required>
                    </div>

                    {{-- Nombre del curso --}}
                    <div class="col-md-4">
                        <label for="nombre">Nombre del curso</label>
                        <input type="text" name="nombre" id="nombre" class="form-control"
                            placeholder="Escribe el nombre"
                            value="{{ old('nombre', $curso->nombre) }}" required>
                    </div>
                                        {{-- Período académico --}}
                    <div class="col-md-4">
                        <label for="periodo">Período académico</label>
                        <select name="periodo" id="periodo" class="form-control" required>
                            <option value="">Seleccione un período</option>
                            <option value="2026-1" {{ old('periodo', $curso->periodo) == '2026-1' ? 'selected' : '' }}>2026 - I</option>
                            <option value="2026-2" {{ old('periodo', $curso->periodo) == '2026-2' ? 'selected' : '' }}>2026 - II</option>
                            <option value="2027-1" {{ old('periodo', $curso->periodo) == '2027-1' ? 'selected' : '' }}>2027 - I</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Descripción y Período Académico --}}
            <div class="form-group">
                <div class="row">
                    {{-- Descripción --}}
                    <div class="col-md-12">
                        <label for="descripcion">Descripción</label>
                        <textarea name="descripcion" id="descripcion" class="form-control" rows="3"
                            placeholder="Escribe la descripción del curso..." required>{{ old('descripcion', $curso->descripcion) }}</textarea>
                    </div>


                </div>
            </div>

            {{-- Fechas del curso (usadas para calcular la nota final) --}}
            <div class="form-group">
                <div class="row">
                    <div class="col-md-4">
                        <label for="fecha_inicio">Fecha de inicio del curso</label>
                        <input type="date" name="fecha_inicio" id="fecha_inicio" class="form-control"
                            value="{{ old('fecha_inicio', optional($curso->fecha_inicio)->format('Y-m-d')) }}">
                        <small class="form-text text-muted">La nota final solo promedia calificaciones registradas dentro de este rango.</small>
                    </div>
                    <div class="col-md-4">
                        <label for="fecha_fin">Fecha de finalización del curso</label>
                        <input type="date" name="fecha_fin" id="fecha_fin" class="form-control"
                            value="{{ old('fecha_fin', optional($curso->fecha_fin)->format('Y-m-d')) }}">
                    </div>
                </div>
            </div>

            {{-- Precios: Matrícula y Mensualidad --}}
            <div class="form-group">
                <div class="row">
                    <div class="col-md-4">
                        <label for="precio_matricula">Precio matrícula (COP)</label>
                        <input type="number" step="0.01" min="0" name="precio_matricula" id="precio_matricula"
                            class="form-control" placeholder="Ej: 250000"
                            value="{{ old('precio_matricula', $curso->precio_matricula) }}">
                        <small class="text-muted">Déjalo vacío si el curso no tiene costo de matrícula.</small>
                    </div>
                    <div class="col-md-4">
                        <label for="precio_mensualidad">Precio mensualidad (COP)</label>
                        <input type="number" step="0.01" min="0" name="precio_mensualidad" id="precio_mensualidad"
                            class="form-control" placeholder="Ej: 150000"
                            value="{{ old('precio_mensualidad', $curso->precio_mensualidad) }}">
                        <small class="text-muted">Déjalo vacío si el curso no tiene mensualidad.</small>
                    </div>
                </div>
            </div>

            <hr>
        </div>
    </div>
</div>
