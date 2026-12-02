@extends('layouts.app')

@section('title', 'Iniciar sesión')

@section('content')
<section class="login-page" aria-labelledby="login-title">
    <div class="login-intro">
        <span class="login-kicker"><span></span> QUÉ BUENO TENERTE DE VUELTA</span>
        <h1>Tu próxima<br>oportunidad<br>te está <em>esperando.</em></h1>
        <p>Inicia sesión para continuar construyendo tu camino profesional.</p>
        <div class="login-highlight"><span aria-hidden="true">✦</span><div><strong>Todo empieza con un paso.</strong><small>Encuentra oportunidades y sigue avanzando.</small></div></div>
        <div class="login-orbit login-orbit-one" aria-hidden="true"></div>
        <div class="login-orbit login-orbit-two" aria-hidden="true"></div>
    </div>

    <form class="login-card" method="POST" action="{{ route('login.store') }}">
        @csrf
        <div class="login-card-heading">
            <span class="login-step">ACCEDE A TU CUENTA</span>
            <h2 id="login-title">Iniciar sesión</h2>
            <p>Ingresa tus datos para continuar.</p>
        </div>

        <label class="login-field" for="login-email">
            <span>Correo electrónico</span>
            <input id="login-email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="nombre@correo.com">
        </label>
        <label class="login-field" for="login-password">
            <span>Contraseña</span>
            <input id="login-password" type="password" name="password" required autocomplete="current-password" placeholder="Tu contraseña">
        </label>
        <label class="login-remember" for="login-remember"><input id="login-remember" type="checkbox" name="remember"> <span>Recordarme en este dispositivo</span></label>

        <button class="login-submit" type="submit">Iniciar sesión <span aria-hidden="true">→</span></button>
        <p class="login-register">¿Aún no tienes cuenta? <a href="{{ route('register') }}">Crear cuenta</a></p>
        <p class="login-security"><span aria-hidden="true">▣</span> Tu acceso es privado y seguro.</p>
    </form>
</section>
@endsection
