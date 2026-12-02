@extends('layouts.app')

@section('title', 'Crear cuenta')

@section('content')
<section class="register-page" aria-labelledby="register-title">
    <div class="register-intro">
        <span class="register-kicker"><span class="register-kicker-dot"></span> TU FUTURO PROFESIONAL EMPIEZA AQUÍ</span>
        <h1>Abre la puerta<br>a tu próxima <em>oportunidad.</em></h1>
        <p>Crea tu cuenta en EmpleaU y encuentra el espacio para dar el siguiente paso.</p>

        <div class="register-benefits" aria-label="Beneficios de crear una cuenta">
            <div class="register-benefit"><span class="benefit-icon" aria-hidden="true">↗</span><span><strong>Oportunidades a tu alcance</strong><small>Explora vacantes pensadas para ti.</small></span></div>
            <div class="register-benefit"><span class="benefit-icon" aria-hidden="true">✓</span><span><strong>Un perfil, nuevas posibilidades</strong><small>Haz visible tu talento ante empresas.</small></span></div>
        </div>

        <div class="register-quote"><span aria-hidden="true">“</span><p>Tu próximo gran paso puede empezar hoy.</p></div>
    </div>

    <form class="register-card" method="POST" action="{{ route('register.store') }}">
        @csrf
        <div class="register-card-heading">
            <span class="register-step">EMPIEZA EN UN MOMENTO</span>
            <h2 id="register-title">Crear tu cuenta</h2>
            <p>Completa tus datos para unirte a EmpleaU.</p>
        </div>

        <div class="register-fields">
            <label class="register-field" for="register-name">
                <span>Nombre completo</span>
                <input id="register-name" name="name" value="{{ old('name') }}" required autocomplete="name" placeholder="Ej. Laura Gómez">
            </label>
            <label class="register-field" for="register-email">
                <span>Correo electrónico</span>
                <input id="register-email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nombre@correo.com">
            </label>
            <label class="register-field register-field-wide" for="register-role">
                <span>¿Cómo usarás EmpleaU?</span>
                <select id="register-role" name="role" required>
                    <option value="student" @selected(old('role', 'student') === 'student')>Soy estudiante y busco oportunidades</option>
                    <option value="company" @selected(old('role') === 'company')>Soy empresa o reclutador</option>
                </select>
            </label>
            <label class="register-field" for="register-password">
                <span>Contraseña</span>
                <input id="register-password" type="password" name="password" required autocomplete="new-password" minlength="8" placeholder="Mínimo 8 caracteres">
            </label>
            <label class="register-field" for="register-password-confirmation">
                <span>Confirmar contraseña</span>
                <input id="register-password-confirmation" type="password" name="password_confirmation" required autocomplete="new-password" minlength="8" placeholder="Repite tu contraseña">
            </label>
        </div>

        <button class="register-submit" type="submit">Crear mi cuenta <span aria-hidden="true">→</span></button>
        <p class="register-login">¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a></p>
        <p class="register-privacy"><span aria-hidden="true">▣</span> Tus datos están protegidos y solo se usan para tu cuenta.</p>
    </form>
</section>
@endsection
