@extends('adminlte::page')

@section('title', 'Seguimiento académico')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div><h1 class="mb-0">Calendario de seguimiento</h1><small class="text-muted">Historial académico del proceso de tesis</small></div>
        @if($canManage)<button class="btn btn-primary" data-toggle="modal" data-target="#createModal"><i class="fas fa-plus mr-1"></i> Registrar etapa</button>@endif
    </div>
@stop

@section('content')
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

    <div class="card card-outline card-primary">
        <div class="card-header"><h3 class="card-title">Filtros</h3></div>
        <div class="card-body py-2">
            <div class="form-row">
                <div class="col-md-4"><label>Alumno</label><select id="filterAlumno" class="form-control"><option value="">Todos</option>@foreach($alumnos as $alumno)<option value="{{ $alumno->id }}">{{ $alumno->full_name }}</option>@endforeach</select></div>
                <div class="col-md-4"><label>Tutor</label><select id="filterTutor" class="form-control"><option value="">Todos</option>@foreach($tutores as $tutor)<option value="{{ $tutor->id }}">{{ $tutor->full_name }}</option>@endforeach</select></div>
                <div class="col-md-4"><label>Etapa</label><select id="filterEtapa" class="form-control"><option value="">Todas</option>@foreach($etapas as $key => $label)<option value="{{ $key }}">{{ $label }}</option>@endforeach</select></div>
            </div>
            <div class="mt-2"><span class="badge badge-warning">Pendiente</span> <span class="badge badge-info">En proceso</span> <span class="badge badge-success">Finalizada</span></div>
        </div>
    </div>
    <div class="card"><div class="card-body"><div id="calendar"></div></div></div>

    @if($canManage)
    <div class="modal fade" id="createModal" tabindex="-1"><div class="modal-dialog modal-lg"><form method="POST" action="{{ route('seguimiento.store') }}" class="modal-content">@csrf
        <div class="modal-header"><h5 class="modal-title">Registrar etapa de tesis</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
        <div class="modal-body">@include('seguimientos.partials.form')</div>
        <div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button><button class="btn btn-primary">Guardar en historial</button></div>
    </form></div></div>
    @endif

    <div class="modal fade" id="detailModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
        <div class="modal-header"><h5 class="modal-title" id="detailTitle"></h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
        <div class="modal-body"><dl><dt>Tesis</dt><dd id="detailTesis"></dd><dt>Alumno</dt><dd id="detailAlumno"></dd><dt>Tutor</dt><dd id="detailTutor"></dd><dt>Estado</dt><dd id="detailEstado"></dd><dt>Observaciones</dt><dd id="detailObs"></dd></dl></div>
        <div class="modal-footer">@if($canManage)<form id="deleteForm" method="POST">@csrf @method('DELETE')<button class="btn btn-danger" onclick="return confirm('¿Eliminar este evento del historial?')"><i class="fas fa-trash"></i> Eliminar</button></form><button id="openEdit" class="btn btn-primary"><i class="fas fa-edit"></i> Editar</button>@endif<button class="btn btn-secondary" data-dismiss="modal">Cerrar</button></div>
    </div></div></div>

    @if($canManage)
    <div class="modal fade" id="editModal" tabindex="-1"><div class="modal-dialog modal-lg"><form id="editForm" method="POST" class="modal-content">@csrf @method('PUT')
        <div class="modal-header"><h5 class="modal-title">Editar evento de seguimiento</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
        <div class="modal-body"><div class="form-row">
            <div class="form-group col-12"><label>Tesis y alumno *</label><select id="editTesis" name="tesis_id" class="form-control" required>@foreach($tesis as $item)<option value="{{ $item->id }}">{{ $item->alumno->full_name }} — {{ $item->titulo }}</option>@endforeach</select></div>
            <div class="form-group col-md-7"><label>Etapa *</label><select id="editEtapa" name="etapa" class="form-control" required>@foreach($etapas as $key => $label)<option value="{{ $key }}">{{ $label }}</option>@endforeach</select></div>
            <div class="form-group col-md-5"><label>Estado *</label><select id="editEstado" name="estado" class="form-control" required>@foreach($estados as $key => $label)<option value="{{ $key }}">{{ $label }}</option>@endforeach</select></div>
            <div class="form-group col-md-5"><label>Fecha *</label><input id="editFecha" type="date" name="fecha" class="form-control" required></div>
            <div class="form-group col-12"><label>Observaciones</label><textarea id="editObs" name="observaciones" class="form-control" rows="4" maxlength="3000"></textarea></div>
        </div></div>
        <div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button><button class="btn btn-primary">Guardar cambios</button></div>
    </form></div></div>
    @endif
@stop

@section('css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css">
    <style>#calendar{min-height:650px}.fc-event{cursor:pointer}.fc .fc-toolbar-title{font-size:1.4rem}@media(max-width:767px){.fc .fc-toolbar{display:block}.fc .fc-toolbar-chunk{margin-bottom:.5rem}}</style>
@stop

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/locales-all.global.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            let selectedEvent = null;
            const calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {
                locale: 'es', initialView: 'dayGridMonth', height: 'auto',
                headerToolbar: {left:'prev,next today', center:'title', right:'dayGridMonth,listMonth'},
                events: {url: @json(route('seguimiento.events')), extraParams: () => ({alumno_id: $('#filterAlumno').val(), tutor_id: $('#filterTutor').val(), etapa: $('#filterEtapa').val()})},
                eventClick: function(info) {
                    selectedEvent = info.event;
                    const p = info.event.extendedProps;
                    $('#detailTitle').text(p.etapa); $('#detailTesis').text(p.tesis); $('#detailAlumno').text(p.alumno);
                    $('#detailTutor').text(p.tutor); $('#detailEstado').text(p.estado); $('#detailObs').text(p.observaciones || 'Sin observaciones');
                    $('#deleteForm').attr('action', @json(url('seguimiento')) + '/' + info.event.id); $('#detailModal').modal('show');
                }
            });
            calendar.render();
            $('#filterAlumno,#filterTutor,#filterEtapa').on('change', () => calendar.refetchEvents());
            $('#openEdit').on('click', function () {
                const p = selectedEvent.extendedProps;
                $('#editForm').attr('action', @json(url('seguimiento')) + '/' + selectedEvent.id);
                $('#editTesis').val(p.tesis_id); $('#editEtapa').val(p.etapa_key); $('#editEstado').val(p.estado_key);
                $('#editFecha').val(p.fecha); $('#editObs').val(p.observaciones || '');
                $('#detailModal').modal('hide'); $('#editModal').modal('show');
            });
        });
    </script>
@stop
