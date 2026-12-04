@extends('adminlte::page')

@section('title', 'Cambiar contraseña')

@section('content_header')
    <div>
        <h1 class="mb-0">Cambiar contraseña</h1>
        <small class="text-muted">Actualice la contraseña de su cuenta personal</small>
    </div>
@stop

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7 col-xl-6">
            @if(session('success'))
                <div class="alert alert-success"><i class="fas fa-check-circle mr-2"></i>{{ session('success') }}</div>
            @endif

            <div class="card card-outline card-primary shadow-sm">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-shield-alt mr-2"></i>Seguridad de la cuenta</h3>
                </div>
                <form method="POST" action="{{ route('perfil.password.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="alert alert-light border">
                            Sesión iniciada como <strong>{{ auth()->user()->name }}</strong><br>
                            <small class="text-muted">{{ auth()->user()->email }}</small>
                        </div>

                        <div class="form-group">
                            <label for="current_password">Contraseña actual</label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-key"></i></span></div>
                                <input id="current_password" type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" autocomplete="current-password" required autofocus>
                                <div class="input-group-append"><button type="button" class="btn btn-outline-secondary password-toggle" data-target="current_password" aria-label="Mostrar contraseña"><i class="far fa-eye"></i></button></div>
                                @error('current_password')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="password">Nueva contraseña</label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-lock"></i></span></div>
                                <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password" required>
                                <div class="input-group-append"><button type="button" class="btn btn-outline-secondary password-toggle" data-target="password" aria-label="Mostrar contraseña"><i class="far fa-eye"></i></button></div>
                                @error('password')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                            </div>
                            <small class="form-text text-muted">Debe contener al menos 8 caracteres, letras y números.</small>
                        </div>

                        <div class="form-group mb-0">
                            <label for="password_confirmation">Confirmar nueva contraseña</label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-lock"></i></span></div>
                                <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" autocomplete="new-password" required>
                                <div class="input-group-append"><button type="button" class="btn btn-outline-secondary password-toggle" data-target="password_confirmation" aria-label="Mostrar contraseña"><i class="far fa-eye"></i></button></div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Actualizar contraseña</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop

@section('js')
    <script>
        document.querySelectorAll('.password-toggle').forEach(function (button) {
            button.addEventListener('click', function () {
                const input = document.getElementById(this.dataset.target);
                const visible = input.type === 'text';
                input.type = visible ? 'password' : 'text';
                this.querySelector('i').className = visible ? 'far fa-eye' : 'far fa-eye-slash';
                this.setAttribute('aria-label', visible ? 'Mostrar contraseña' : 'Ocultar contraseña');
            });
        });
    </script>
@stop
