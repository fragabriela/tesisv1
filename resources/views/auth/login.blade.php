@extends('adminlte::master')
@section('title', 'Acceso | UC Caacupé')
@section('classes_body', 'uc-login-page')

@section('body')
<main class="uc-auth">
    <section class="uc-identity">
        <div class="circle circle-one"></div><div class="circle circle-two"></div>
        <div class="identity-content">
            <img src="{{ asset('img/catolica-caacupe.jpg') }}" alt="Universidad Católica de Caacupé">
            <span class="eyebrow">Universidad Católica</span>
            <h1>Campus<br>Caacupé</h1>
            <p>Formación, investigación y compromiso al servicio de nuestra comunidad.</p>
        </div>
        <div class="system-name"><i></i>Sistema de Gestión de Tesis</div>
    </section>

    <section class="uc-access">
        <div class="mobile-brand"><img src="{{ asset('img/catolica-caacupe.jpg') }}" alt="UC"><div><b>UC Caacupé</b><small>Sistema de Gestión de Tesis</small></div></div>
        <div class="login-card">
            <header><span class="eyebrow">Bienvenido</span><h2>Iniciar sesión</h2><p>Ingrese sus credenciales institucionales para acceder al sistema.</p></header>
            @if(session('status'))<div class="alert-success">{{ session('status') }}</div>@endif
            <form method="POST" action="{{ route('login') }}">@csrf
                <div class="field"><label for="email">Correo electrónico</label><div class="input-shell @error('email') invalid @enderror"><i class="far fa-envelope"></i><input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nombre@correo.com" autocomplete="email" autofocus required></div>@error('email')<small class="error">{{ $message }}</small>@enderror</div>
                <div class="field"><label for="password">Contraseña</label><div class="input-shell @error('password') invalid @enderror"><i class="fas fa-lock"></i><input id="password" type="password" name="password" placeholder="Ingrese su contraseña" autocomplete="current-password" required><button id="togglePassword" type="button" aria-label="Mostrar contraseña"><i class="far fa-eye"></i></button></div>@error('password')<small class="error">{{ $message }}</small>@enderror</div>
                <label class="remember"><input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}><i></i> Mantener mi sesión iniciada</label>
                <button class="submit" type="submit"><span>Ingresar al sistema</span><i class="fas fa-arrow-right"></i></button>
            </form>
            <div class="secure"><i class="fas fa-shield-alt"></i><span>Acceso exclusivo para alumnos, tutores y coordinadores autorizados.</span></div>
        </div>
        <footer>Universidad Católica “Nuestra Señora de la Asunción” · Campus Caacupé</footer>
    </section>
</main>
@stop

@section('adminlte_css')
<style>
:root{--navy:#063b73;--blue:#07549a;--sky:#078ed1;--pale:#e9f5fb;--ink:#15324b;--muted:#6c7f90}*{box-sizing:border-box}.uc-login-page{margin:0;min-height:100vh;background:#fff;color:var(--ink);font-family:"Source Sans Pro",Arial,sans-serif}.uc-auth{display:grid;grid-template-columns:minmax(420px,46%) 1fr;min-height:100vh}.uc-identity{position:relative;display:flex;min-height:100vh;overflow:hidden;padding:55px 7vw;color:#fff;background:linear-gradient(145deg,#042f61,#07579d 58%,#087dbd)}.uc-identity:before{position:absolute;inset:0;content:"";opacity:.2;background:radial-gradient(circle at 20% 15%,#60c9f4,transparent 32%),linear-gradient(120deg,transparent 56%,rgba(255,255,255,.15) 56.2%,transparent 56.5%)}.circle{position:absolute;border:1px solid rgba(255,255,255,.16);border-radius:50%}.circle-one{width:470px;height:470px;right:-220px;top:-120px}.circle-two{width:650px;height:650px;left:-390px;bottom:-390px}.identity-content{position:relative;z-index:1;display:flex;flex-direction:column;justify-content:center;align-items:flex-start;width:100%;max-width:520px;margin:auto}.identity-content img{width:164px;height:164px;margin-bottom:36px;border:6px solid rgba(255,255,255,.16);border-radius:50%;object-fit:cover;box-shadow:0 20px 50px rgba(0,25,60,.28)}.eyebrow{display:block;margin-bottom:12px;color:#75cdef;font-size:.78rem;font-weight:700;letter-spacing:.2em;text-transform:uppercase}.identity-content h1{margin:0 0 20px;font:400 clamp(3rem,5vw,5.2rem)/.93 Georgia,serif;letter-spacing:-.04em}.identity-content p{max-width:420px;margin:0;color:rgba(255,255,255,.78);font-size:1.05rem;line-height:1.7}.system-name{position:absolute;left:7vw;bottom:40px;z-index:1;display:flex;align-items:center;gap:13px;font-size:.78rem;font-weight:600;letter-spacing:.12em;text-transform:uppercase}.system-name i{width:42px;height:2px;background:#56c5ef}.uc-access{position:relative;display:flex;flex-direction:column;align-items:center;justify-content:center;min-height:100vh;padding:55px 8%;background:radial-gradient(circle at 100% 0,#edf8fd,transparent 29%),#fff}.login-card{width:100%;max-width:470px}.login-card header{margin-bottom:36px}.login-card header h2{margin:0 0 10px;color:var(--navy);font:600 2.65rem Georgia,serif}.login-card header p{margin:0;color:var(--muted);font-size:1rem;line-height:1.6}.field{margin-bottom:21px}.field label{display:block;margin-bottom:8px;color:#294a65;font-size:.9rem;font-weight:700}.input-shell{display:flex;align-items:center;height:56px;border:1px solid #d6e2eb;border-radius:12px;background:#fbfdff;transition:.2s}.input-shell:focus-within{border-color:var(--sky);background:#fff;box-shadow:0 0 0 4px rgba(7,142,209,.11)}.input-shell.invalid{border-color:#d84b55}.input-shell>i{width:48px;color:#7490a7;text-align:center}.input-shell input{min-width:0;flex:1;height:100%;border:0;outline:0;background:transparent;color:var(--ink);font-size:.98rem}.input-shell input::placeholder{color:#a0b0bd}.input-shell button{width:48px;height:100%;border:0;background:transparent;color:#7890a4;cursor:pointer}.error{display:block;margin-top:6px;color:#c93442}.remember{display:flex;align-items:center;margin:3px 0 27px;color:#60788c;font-size:.88rem;font-weight:400;cursor:pointer}.remember input{position:absolute;opacity:0}.remember i{display:grid;width:19px;height:19px;margin-right:9px;border:1px solid #bdccd7;border-radius:5px;place-items:center}.remember input:checked+i{border-color:var(--sky);background:var(--sky)}.remember input:checked+i:after{content:"✓";color:#fff;font-size:.75rem;font-style:normal;font-weight:700}.submit{display:flex;align-items:center;justify-content:space-between;width:100%;height:58px;padding:0 24px;border:0;border-radius:12px;background:linear-gradient(100deg,var(--navy),var(--sky));box-shadow:0 12px 28px rgba(5,77,139,.24);color:#fff;font-size:1rem;font-weight:700;cursor:pointer;transition:.2s}.submit:hover{transform:translateY(-2px);box-shadow:0 16px 32px rgba(5,77,139,.3)}.secure{display:flex;align-items:flex-start;gap:12px;margin-top:30px;padding:16px 18px;border-radius:12px;background:var(--pale);color:#537189;font-size:.84rem;line-height:1.5}.secure>i{margin-top:3px;color:var(--blue)}.uc-access footer{position:absolute;right:8%;bottom:22px;left:8%;color:#94a5b2;font-size:.74rem;text-align:center}.mobile-brand{display:none}.alert-success{margin-bottom:18px;padding:12px 15px;border-radius:8px;background:#e7f7ef;color:#19764a}@media(max-width:900px){.uc-auth{grid-template-columns:1fr}.uc-identity{display:none}.uc-access{padding:38px 24px 68px}.mobile-brand{display:flex;align-items:center;gap:13px;width:100%;max-width:470px;margin-bottom:42px}.mobile-brand img{width:62px;height:62px;border-radius:50%}.mobile-brand b,.mobile-brand small{display:block}.mobile-brand b{color:var(--navy);font:1.3rem Georgia,serif}.mobile-brand small{color:var(--muted)}.login-card header h2{font-size:2.25rem}}@media(max-width:420px){.uc-access{justify-content:flex-start}.mobile-brand{margin-bottom:32px}.login-card header{margin-bottom:27px}.input-shell{height:53px}}
</style>
@stop

@section('adminlte_js')
<script>document.getElementById('togglePassword').addEventListener('click',function(){const p=document.getElementById('password'),v=p.type==='text',i=this.querySelector('i');p.type=v?'password':'text';i.className=v?'far fa-eye':'far fa-eye-slash';this.setAttribute('aria-label',v?'Mostrar contraseña':'Ocultar contraseña')});</script>
@stop
