<div class="form-row">
    <div class="form-group col-md-12"><label>Tesis y alumno *</label><select name="tesis_id" class="form-control" required><option value="">Seleccione...</option>@foreach($tesis as $item)<option value="{{ $item->id }}" @selected(old('tesis_id') == $item->id)>{{ $item->alumno->full_name }} — {{ $item->titulo }} (Tutor: {{ $item->tutor->full_name }})</option>@endforeach</select></div>
    <div class="form-group col-md-7"><label>Etapa *</label><select name="etapa" class="form-control" required>@foreach($etapas as $key => $label)<option value="{{ $key }}" @selected(old('etapa') === $key)>{{ $label }}</option>@endforeach</select></div>
    <div class="form-group col-md-5"><label>Estado *</label><select name="estado" class="form-control" required>@foreach($estados as $key => $label)<option value="{{ $key }}" @selected(old('estado', 'pendiente') === $key)>{{ $label }}</option>@endforeach</select></div>
    <div class="form-group col-md-5"><label>Fecha *</label><input type="date" name="fecha" value="{{ old('fecha', now()->format('Y-m-d')) }}" class="form-control" required></div>
    <div class="form-group col-md-12"><label>Observaciones</label><textarea name="observaciones" class="form-control" rows="4" maxlength="3000" placeholder="Resultado, acuerdos, correcciones o próximos pasos...">{{ old('observaciones') }}</textarea></div>
</div>
