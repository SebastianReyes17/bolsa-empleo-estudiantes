@extends('layouts.app')

@section('title', 'Mi panel')

@section('content')
<section class="dashboard-page" aria-labelledby="dashboard-title">
    <header class="dashboard-hero">
        <div class="dashboard-hero-copy">
            <span class="dashboard-eyebrow"><span></span> TU ESPACIO EMPLEAU</span>
            <h1 id="dashboard-title">Hola, {{ explode(' ', auth()->user()->name)[0] }} <span aria-hidden="true">✦</span></h1>
            @if(auth()->user()->role === 'company')
                <p>Administra tus oportunidades y conoce a las personas que quieren unirse a tu equipo.</p>
                <a class="dashboard-hero-button" href="{{ route('company.jobs.create') }}"><span aria-hidden="true">＋</span> Publicar vacante</a>
            @else
                <p>Tu próximo paso profesional puede comenzar hoy. Explora nuevas oportunidades y sigue tus procesos.</p>
                <a class="dashboard-hero-button" href="{{ route('jobs.index') }}">Explorar vacantes <span aria-hidden="true">→</span></a>
            @endif
        </div>
        <div class="dashboard-hero-art" aria-hidden="true"><span class="dashboard-art-star">✦</span><div class="dashboard-art-card"><span>EMPLEAU</span><strong>Tu talento<br>abre caminos.</strong><i>↗</i></div><span class="dashboard-art-orbit"></span></div>
    </header>

    @if(auth()->user()->role === 'company')
        <div class="dashboard-stats" aria-label="Resumen de vacantes">
            <article class="dashboard-stat"><span class="dashboard-stat-icon">▤</span><div><strong>{{ $jobs->count() }}</strong><small>Vacantes publicadas</small></div></article>
            <article class="dashboard-stat"><span class="dashboard-stat-icon dashboard-stat-green">✓</span><div><strong>{{ $jobs->where('is_active', true)->count() }}</strong><small>Vacantes activas</small></div></article>
            <article class="dashboard-stat"><span class="dashboard-stat-icon dashboard-stat-violet">♧</span><div><strong>{{ $jobs->sum('applications_count') }}</strong><small>Candidaturas recibidas</small></div></article>
        </div>

        <section class="dashboard-section" aria-labelledby="company-jobs-title">
            <div class="dashboard-section-heading"><div><span class="dashboard-section-kicker">GESTIÓN</span><h2 id="company-jobs-title">Tus vacantes</h2><p>Consulta el estado y administra las oportunidades que publicaste.</p></div><a href="{{ route('company.jobs.create') }}">＋ Nueva vacante</a></div>

            @if($jobs->isNotEmpty())
                <div class="company-jobs-list">
                    @foreach($jobs as $job)
                        <article class="company-job-item">
                            <div class="company-job-mark" aria-hidden="true">{{ strtoupper(substr($job->title, 0, 1)) }}</div>
                            <div class="company-job-main"><h3><a href="{{ route('jobs.show', $job) }}">{{ $job->title }}</a></h3><p>{{ $job->location }} <span>·</span> {{ $job->modality }} <span>·</span> {{ $job->type }}</p></div>
                            <div class="company-job-applications"><strong>{{ $job->applications_count }}</strong><span>{{ $job->applications_count === 1 ? 'candidatura' : 'candidaturas' }}</span></div>
                            <span @class(['company-job-state', 'company-job-active' => $job->is_active, 'company-job-inactive' => !$job->is_active])><span></span>{{ $job->is_active ? 'Activa' : 'Inactiva' }}</span>
                            <div class="company-job-actions"><a href="{{ route('company.jobs.edit', $job) }}">Editar</a>@if($job->is_active)<form method="POST" action="{{ route('company.jobs.destroy', $job) }}" onsubmit="return confirm('¿Desactivar esta vacante?')">@csrf @method('DELETE')<button type="submit">Desactivar</button></form>@endif</div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="dashboard-empty dashboard-empty-company"><span aria-hidden="true">＋</span><div><h3>Aún no has publicado vacantes</h3><p>Publica una oportunidad para empezar a recibir candidaturas.</p></div><a href="{{ route('company.jobs.create') }}">Publicar vacante <span aria-hidden="true">→</span></a></div>
            @endif
        </section>

        <section class="dashboard-section dashboard-candidates" aria-labelledby="candidates-title">
            <div class="dashboard-section-heading"><div><span class="dashboard-section-kicker">SELECCIÓN</span><h2 id="candidates-title">Candidaturas recibidas</h2><p>Revisa los perfiles y actualiza el estado de cada proceso.</p></div></div>
            @php($hasCandidates = $jobs->contains(fn ($job) => $job->applications->isNotEmpty()))
            @if($hasCandidates)
                <div class="candidate-groups">
                    @foreach($jobs as $job)
                        @if($job->applications->isNotEmpty())
                            <div class="candidate-group">
                                <div class="candidate-group-heading"><span class="company-job-mark" aria-hidden="true">{{ strtoupper(substr($job->title, 0, 1)) }}</span><div><h3>{{ $job->title }}</h3><p>{{ $job->applications->count() }} {{ $job->applications->count() === 1 ? 'persona postulada' : 'personas postuladas' }}</p></div></div>
                                <div class="candidate-list">
                                    @foreach($job->applications as $application)
                                        <article class="candidate-item">
                                            <div class="candidate-avatar" aria-hidden="true">{{ strtoupper(substr($application->student->name, 0, 1)) }}</div>
                                            <div class="candidate-person"><strong>{{ $application->student->name }}</strong><a href="mailto:{{ $application->student->email }}">{{ $application->student->email }}</a></div>
                                            <p class="candidate-message">{{ $application->cover_letter ?: 'No incluyó un mensaje de presentación.' }}</p>
                                            <form class="candidate-status-form" method="POST" action="{{ route('applications.status', $application) }}">
                                                @csrf
                                                @method('PATCH')
                                                <label class="visually-hidden" for="candidate-status-{{ $application->id }}">Estado de {{ $application->student->name }}</label>
                                                <select id="candidate-status-{{ $application->id }}" name="status">@foreach(['En revisión', 'Preseleccionado', 'Rechazado', 'Seleccionado'] as $status)<option value="{{ $status }}" @selected($application->status === $status)>{{ $status }}</option>@endforeach</select>
                                                <button type="submit">Guardar</button>
                                            </form>
                                        </article>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            @else
                <div class="dashboard-empty"><span aria-hidden="true">♧</span><div><h3>Todavía no hay candidaturas</h3><p>Cuando alguien se postule, podrás revisar aquí su información y actualizar el estado.</p></div></div>
            @endif
        </section>
    @else
        <div class="dashboard-stats" aria-label="Resumen de tu actividad">
            <article class="dashboard-stat"><span class="dashboard-stat-icon">↗</span><div><strong>{{ $applications->count() }}</strong><small>{{ $applications->count() === 1 ? 'Postulación enviada' : 'Postulaciones enviadas' }}</small></div></article>
            <article class="dashboard-stat"><span class="dashboard-stat-icon dashboard-stat-green">◷</span><div><strong>{{ $applications->where('status', 'En revisión')->count() }}</strong><small>En revisión</small></div></article>
            <article class="dashboard-stat"><span class="dashboard-stat-icon dashboard-stat-violet">✦</span><div><strong>{{ $suggestedJobs->count() }}</strong><small>Oportunidades recientes</small></div></article>
        </div>

        <section class="dashboard-section" aria-labelledby="student-applications-title">
            <div class="dashboard-section-heading"><div><span class="dashboard-section-kicker">TU PROGRESO</span><h2 id="student-applications-title">Mis postulaciones</h2><p>Consulta el avance de tus procesos de selección.</p></div><a href="{{ route('applications.index') }}">Ver todas <span aria-hidden="true">→</span></a></div>
            @if($applications->isNotEmpty())
                <div class="dashboard-application-list">
                    @foreach($applications->take(3) as $application)
                        <article class="dashboard-application">
                            <div class="dashboard-application-mark" aria-hidden="true">{{ strtoupper(substr($application->job->company_name, 0, 1)) }}</div>
                            <div class="dashboard-application-info"><h3><a href="{{ route('jobs.show', $application->job) }}">{{ $application->job->title }}</a></h3><p>{{ $application->job->company_name }} <span>·</span> {{ $application->job->location }}</p></div>
                            <span @class(['application-status', 'application-status-review' => $application->status === 'En revisión', 'application-status-shortlisted' => $application->status === 'Preseleccionado', 'application-status-selected' => $application->status === 'Seleccionado', 'application-status-rejected' => $application->status === 'Rechazado'])><span></span>{{ $application->status }}</span>
                            <small class="dashboard-application-date">{{ $application->created_at->format('d/m/Y') }}</small>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="dashboard-empty dashboard-empty-student"><span aria-hidden="true">↗</span><div><h3>Aún no tienes postulaciones</h3><p>Encuentra una oportunidad que conecte con tus intereses y da el siguiente paso.</p></div><a href="{{ route('jobs.index') }}">Explorar vacantes <span aria-hidden="true">→</span></a></div>
            @endif
        </section>

        <section class="dashboard-section dashboard-opportunities" aria-labelledby="opportunities-title">
            <div class="dashboard-section-heading"><div><span class="dashboard-section-kicker">PARA TI</span><h2 id="opportunities-title">Oportunidades recientes</h2><p>Vacantes nuevas para explorar y guardar en tu radar.</p></div><a href="{{ route('jobs.index') }}">Explorar todas <span aria-hidden="true">→</span></a></div>
            @if($suggestedJobs->isNotEmpty())
                <div class="dashboard-job-grid">
                    @foreach($suggestedJobs as $job)
                        <article class="dashboard-job-card">
                            <div class="dashboard-job-card-top"><div class="dashboard-application-mark" aria-hidden="true">{{ strtoupper(substr($job->company_name, 0, 1)) }}</div><span>{{ $job->modality }}</span></div>
                            <h3><a href="{{ route('jobs.show', $job) }}">{{ $job->title }}</a></h3><p class="dashboard-job-company">{{ $job->company_name }}</p>
                            <div class="dashboard-job-meta"><span>⌖ {{ $job->location }}</span><span>◷ {{ $job->type }}</span></div>
                            <div class="dashboard-job-bottom"><span>{{ $job->salary ?: 'Salario a convenir' }}</span><a href="{{ route('jobs.show', $job) }}">Ver detalles <span aria-hidden="true">→</span></a></div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="dashboard-empty"><span aria-hidden="true">⌕</span><div><h3>No hay vacantes nuevas por ahora</h3><p>Vuelve pronto para descubrir nuevas oportunidades.</p></div></div>
            @endif
        </section>
    @endif
</section>
@endsection
