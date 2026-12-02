@extends('layouts.app')

@section('title', 'Mis postulaciones')

@section('content')
<section class="applications-page" aria-labelledby="applications-title">
    <header class="applications-heading">
        <div>
            <span class="applications-eyebrow"><span></span> TU PROGRESO</span>
            <h1 id="applications-title">Mis <em>postulaciones.</em></h1>
            <p>Haz seguimiento a cada oportunidad a la que has aplicado.</p>
        </div>
        <div class="applications-count"><span aria-hidden="true">↗</span><strong>{{ $applications->count() }}</strong><small>{{ $applications->count() === 1 ? 'postulación' : 'postulaciones' }}</small></div>
    </header>

    @if($applications->isNotEmpty())
        <div class="applications-list">
            @foreach($applications as $application)
                <article class="application-item">
                    <div class="application-company-mark" aria-hidden="true">{{ strtoupper(substr($application->job->company_name, 0, 1)) }}</div>
                    <div class="application-main">
                        <div class="application-title-row">
                            <h2><a href="{{ route('jobs.show', $application->job) }}">{{ $application->job->title }}</a></h2>
                            <span @class([
                                'application-status',
                                'application-status-review' => $application->status === 'En revisión',
                                'application-status-shortlisted' => $application->status === 'Preseleccionado',
                                'application-status-selected' => $application->status === 'Seleccionado',
                                'application-status-rejected' => $application->status === 'Rechazado',
                            ])><span></span>{{ $application->status }}</span>
                        </div>
                        <p class="application-company">{{ $application->job->company_name }}</p>
                        <div class="application-meta">
                            <span><span aria-hidden="true">⌖</span>{{ $application->job->location }}</span>
                            <span><span aria-hidden="true">◷</span>{{ $application->job->type }}</span>
                            <span><span aria-hidden="true">◴</span>Postulada el {{ $application->created_at->format('d/m/Y') }}</span>
                        </div>
                    </div>
                    <a class="application-view-link" href="{{ route('jobs.show', $application->job) }}" aria-label="Ver vacante: {{ $application->job->title }}">Ver vacante <span aria-hidden="true">→</span></a>
                </article>
            @endforeach
        </div>
    @else
        <div class="applications-empty">
            <div class="applications-empty-art" aria-hidden="true"><span>↗</span></div>
            <span class="applications-empty-kicker">TU PRÓXIMO PASO TE ESPERA</span>
            <h2>Aún no tienes postulaciones</h2>
            <p>Explora las vacantes disponibles y encuentra una oportunidad que conecte con lo que buscas.</p>
            <a href="{{ route('jobs.index') }}">Explorar vacantes <span aria-hidden="true">→</span></a>
        </div>
    @endif
</section>
@endsection
