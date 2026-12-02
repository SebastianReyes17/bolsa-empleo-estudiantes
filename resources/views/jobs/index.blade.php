@extends('layouts.app')

@section('title', 'Vacantes')

@section('content')
<section class="jobs-page" aria-labelledby="jobs-title">
    <header class="jobs-hero">
        <div class="jobs-hero-copy">
            <span class="jobs-eyebrow"><span></span> OPORTUNIDADES PARA CRECER</span>
            <h1 id="jobs-title">Encuentra tu próxima<br><em>oportunidad.</em></h1>
            <p>Explora vacantes y da el siguiente paso en tu vida profesional.</p>
        </div>
        <div class="jobs-hero-art" aria-hidden="true">
            <div class="jobs-art-orbit jobs-art-orbit-one"></div>
            <div class="jobs-art-orbit jobs-art-orbit-two"></div>
            <div class="jobs-art-card"><span>✦</span><strong>Tu talento<br>tiene lugar.</strong><small>EMPLEAU · OPORTUNIDADES</small></div>
            <span class="jobs-art-spark jobs-art-spark-one">✦</span>
            <span class="jobs-art-spark jobs-art-spark-two">✧</span>
        </div>
    </header>

    <form class="jobs-search" method="GET" action="{{ route('jobs.index') }}" role="search">
        <label class="jobs-search-field jobs-search-keyword">
            <span class="jobs-search-icon" aria-hidden="true">⌕</span>
            <span class="visually-hidden">Cargo, empresa o palabra clave</span>
            <input name="q" value="{{ request('q') }}" placeholder="Cargo, empresa o palabra clave">
        </label>
        <label class="jobs-search-field jobs-search-location">
            <span class="jobs-search-icon" aria-hidden="true">⌖</span>
            <span class="visually-hidden">Ciudad o ubicación</span>
            <input name="location" value="{{ request('location') }}" placeholder="Ciudad o ubicación">
        </label>
        <label class="jobs-search-field jobs-search-modality">
            <span class="visually-hidden">Modalidad</span>
            <select name="modality">
                <option value="">Todas las modalidades</option>
                @foreach(['Presencial', 'Remoto', 'Híbrido'] as $modality)
                    <option value="{{ $modality }}" @selected(request('modality') === $modality)>{{ $modality }}</option>
                @endforeach
            </select>
        </label>
        <button class="jobs-search-button" type="submit"><span aria-hidden="true">⌕</span> Buscar vacantes</button>
    </form>

    <div class="jobs-results-bar">
        <div>
            <h2>Vacantes disponibles</h2>
            <p><strong>{{ $jobs->total() }}</strong> {{ $jobs->total() === 1 ? 'oportunidad encontrada' : 'oportunidades encontradas' }}</p>
        </div>
        @if(request()->hasAny(['q', 'location', 'modality']))
            <a class="jobs-clear-filters" href="{{ route('jobs.index') }}">Limpiar filtros <span aria-hidden="true">×</span></a>
        @else
            <span class="jobs-sort-note"><span aria-hidden="true">◷</span> Más recientes primero</span>
        @endif
    </div>

    <div class="jobs-grid">
        @forelse($jobs as $job)
            <article class="jobs-card">
                <div class="jobs-card-top">
                    <div class="jobs-company-mark" aria-hidden="true">{{ strtoupper(substr($job->company_name, 0, 1)) }}</div>
                    <span class="jobs-modality">{{ $job->modality }}</span>
                </div>
                <div class="jobs-card-content">
                    <h3><a href="{{ route('jobs.show', $job) }}">{{ $job->title }}</a></h3>
                    <p class="jobs-company-name">{{ $job->company_name }}</p>
                    <div class="jobs-meta">
                        <span><span aria-hidden="true">⌖</span>{{ $job->location }}</span>
                        <span><span aria-hidden="true">◷</span>{{ $job->type }}</span>
                    </div>
                </div>
                <div class="jobs-card-bottom">
                    <span class="jobs-salary-label">{{ $job->salary ?: 'Salario a convenir' }}</span>
                    <a href="{{ route('jobs.show', $job) }}">Ver detalles <span aria-hidden="true">→</span></a>
                </div>
            </article>
        @empty
            <div class="jobs-empty">
                <span class="jobs-empty-icon" aria-hidden="true">⌕</span>
                <h3>No encontramos vacantes</h3>
                <p>Prueba con otro cargo, ciudad o modalidad para ampliar tu búsqueda.</p>
                @if(request()->hasAny(['q', 'location', 'modality']))
                    <a href="{{ route('jobs.index') }}">Ver todas las vacantes</a>
                @endif
            </div>
        @endforelse
    </div>

    @if($jobs->hasPages())
        <nav class="jobs-pagination" aria-label="Paginación de vacantes">{{ $jobs->links() }}</nav>
    @endif
</section>
@endsection
