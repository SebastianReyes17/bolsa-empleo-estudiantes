@extends('layouts.app')

@section('title', 'Mi perfil')

@section('content')
<section class="profile-page" aria-labelledby="profile-title">
    <header class="profile-heading">
        <span class="profile-eyebrow"><span></span> TU ESPACIO EMPLEAU</span>
        <h1 id="profile-title">Mi <em>perfil.</em></h1>
        <p>Mantén tu información al día para aprovechar mejor EmpleaU.</p>
    </header>

    <div class="profile-layout">
        <aside class="profile-summary">
            <div class="profile-avatar" aria-hidden="true">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
            <span class="profile-role">{{ $user->role === 'student' ? 'Perfil de estudiante' : 'Perfil de empresa' }}</span>
            <h2>{{ $user->name }}</h2>
            <p class="profile-summary-email">{{ $user->email }}</p>
            <div class="profile-summary-divider"></div>
            <div class="profile-summary-note"><span aria-hidden="true">✦</span><p>Un perfil completo ayuda a conectar con mejores oportunidades.</p></div>
        </aside>

        <div class="profile-form-card">
            <div class="profile-form-heading">
                <div><span class="profile-section-label">INFORMACIÓN PERSONAL</span><h2>Datos de tu cuenta</h2></div>
                <span class="profile-edit-mark" aria-hidden="true">✎</span>
            </div>

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')
                <div class="profile-fields">
                    <label class="profile-field profile-field-wide" for="profile-name">
                        <span>Nombre completo</span>
                        <input id="profile-name" name="name" value="{{ old('name', $user->name) }}" required autocomplete="name" placeholder="Tu nombre completo">
                    </label>
                    <label class="profile-field profile-field-wide" for="profile-email">
                        <span>Correo electrónico</span>
                        <input id="profile-email" type="email" value="{{ $user->email }}" disabled>
                        <small>El correo asociado a tu cuenta no se puede editar.</small>
                    </label>

                    @if($user->role === 'student')
                        <label class="profile-field profile-field-wide" for="profile-career">
                            <span>Programa académico o carrera</span>
                            <input id="profile-career" name="career" value="{{ old('career', $user->career) }}" autocomplete="organization-title" placeholder="Ej. Tecnología en Sistemas de Información">
                        </label>
                        <label class="profile-field" for="profile-phone">
                            <span>Teléfono</span>
                            <input id="profile-phone" type="tel" name="phone" value="{{ old('phone', $user->phone) }}" autocomplete="tel" placeholder="Tu número de contacto">
                        </label>
                        <label class="profile-field profile-field-wide" for="profile-bio">
                            <span>Sobre mí</span>
                            <textarea id="profile-bio" name="bio" rows="5" placeholder="Cuéntanos sobre tus habilidades e intereses">{{ old('bio', $user->bio) }}</textarea>
                            <small>Comparte tus intereses, habilidades o el tipo de oportunidad que buscas.</small>
                        </label>
                    @else
                        <label class="profile-field" for="profile-phone">
                            <span>Teléfono de contacto</span>
                            <input id="profile-phone" type="tel" name="phone" value="{{ old('phone', $user->phone) }}" autocomplete="tel" placeholder="Número de contacto">
                        </label>
                        <label class="profile-field profile-field-wide" for="profile-bio">
                            <span>Descripción de la empresa</span>
                            <textarea id="profile-bio" name="bio" rows="5" placeholder="Describe brevemente tu empresa">{{ old('bio', $user->bio) }}</textarea>
                        </label>
                    @endif
                </div>
                <div class="profile-form-actions"><span><span aria-hidden="true">✓</span> Los cambios se guardan en tu cuenta</span><button class="profile-save-button" type="submit">Guardar cambios <span aria-hidden="true">→</span></button></div>
            </form>
        </div>
    </div>
</section>
@endsection
