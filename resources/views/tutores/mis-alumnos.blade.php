@extends('adminlte::page')

@section('title', 'Mis alumnos')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="mb-0">Mis alumnos</h1>
            <small class="text-muted">Alumnos asociados a {{ $tutor->full_name }}</small>
        </div>
        <span class="badge badge-primary p-2">{{ $alumnos->count() }} asociados</span>
    </div>
@stop

@section('content')
    @if($alumnos->isEmpty())
        <div class="alert alert-info">
            <i class="fas fa-info-circle mr-1"></i>
            No hay alumnos asociados a su perfil. El coordinador o administrador puede realizar la asociación desde la gestión de usuarios.
        </div>
    @else
        <div class="row">
            @foreach($alumnos as $alumno)
                <div class="col-lg-6">
                    <div class="card card-outline card-primary h-100">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-user-graduate mr-2"></i>{{ $alumno->full_name }}</h3>
                            <span class="badge badge-{{ $alumno->estado === 'activo' ? 'success' : 'secondary' }} float-right">
                                {{ ucfirst($alumno->estado) }}
                            </span>
                        </div>
                        <div class="card-body">
                            <dl class="row mb-2">
                                <dt class="col-sm-4">Matrícula</dt><dd class="col-sm-8">{{ $alumno->matricula }}</dd>
                                <dt class="col-sm-4">Carrera</dt><dd class="col-sm-8">{{ optional($alumno->carrera)->nombre ?? 'Sin carrera' }}</dd>
                                <dt class="col-sm-4">Correo</dt><dd class="col-sm-8">{{ $alumno->email }}</dd>
                            </dl>
                            <h6 class="font-weight-bold">Tesis supervisadas</h6>
                            @forelse($alumno->tesis as $tesis)
                                <div class="border rounded p-2 mb-2">
                                    <a href="{{ route('tesis.show', $tesis) }}">{{ $tesis->titulo }}</a>
                                    <span class="badge badge-info float-right">{{ ucfirst(str_replace('_', ' ', $tesis->estado)) }}</span>
                                </div>
                            @empty
                                <p class="text-muted mb-0">No existe una tesis asignada directamente a este tutor.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@stop
