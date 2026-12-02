<?php $__env->startSection('title', 'Mi panel'); ?>

<?php $__env->startSection('content'); ?>
<section class="dashboard-page" aria-labelledby="dashboard-title">
    <header class="dashboard-hero">
        <div class="dashboard-hero-copy">
            <span class="dashboard-eyebrow"><span></span> TU ESPACIO EMPLEAU</span>
            <h1 id="dashboard-title">Hola, <?php echo e(explode(' ', auth()->user()->name)[0]); ?> <span aria-hidden="true">✦</span></h1>
            <?php if(auth()->user()->role === 'company'): ?>
                <p>Administra tus oportunidades y conoce a las personas que quieren unirse a tu equipo.</p>
                <a class="dashboard-hero-button" href="<?php echo e(route('company.jobs.create')); ?>"><span aria-hidden="true">＋</span> Publicar vacante</a>
            <?php else: ?>
                <p>Tu próximo paso profesional puede comenzar hoy. Explora nuevas oportunidades y sigue tus procesos.</p>
                <a class="dashboard-hero-button" href="<?php echo e(route('jobs.index')); ?>">Explorar vacantes <span aria-hidden="true">→</span></a>
            <?php endif; ?>
        </div>
        <div class="dashboard-hero-art" aria-hidden="true"><span class="dashboard-art-star">✦</span><div class="dashboard-art-card"><span>EMPLEAU</span><strong>Tu talento<br>abre caminos.</strong><i>↗</i></div><span class="dashboard-art-orbit"></span></div>
    </header>

    <?php if(auth()->user()->role === 'company'): ?>
        <div class="dashboard-stats" aria-label="Resumen de vacantes">
            <article class="dashboard-stat"><span class="dashboard-stat-icon">▤</span><div><strong><?php echo e($jobs->count()); ?></strong><small>Vacantes publicadas</small></div></article>
            <article class="dashboard-stat"><span class="dashboard-stat-icon dashboard-stat-green">✓</span><div><strong><?php echo e($jobs->where('is_active', true)->count()); ?></strong><small>Vacantes activas</small></div></article>
            <article class="dashboard-stat"><span class="dashboard-stat-icon dashboard-stat-violet">♧</span><div><strong><?php echo e($jobs->sum('applications_count')); ?></strong><small>Candidaturas recibidas</small></div></article>
        </div>

        <section class="dashboard-section" aria-labelledby="company-jobs-title">
            <div class="dashboard-section-heading"><div><span class="dashboard-section-kicker">GESTIÓN</span><h2 id="company-jobs-title">Tus vacantes</h2><p>Consulta el estado y administra las oportunidades que publicaste.</p></div><a href="<?php echo e(route('company.jobs.create')); ?>">＋ Nueva vacante</a></div>

            <?php if($jobs->isNotEmpty()): ?>
                <div class="company-jobs-list">
                    <?php $__currentLoopData = $jobs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $job): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <article class="company-job-item">
                            <div class="company-job-mark" aria-hidden="true"><?php echo e(strtoupper(substr($job->title, 0, 1))); ?></div>
                            <div class="company-job-main"><h3><a href="<?php echo e(route('jobs.show', $job)); ?>"><?php echo e($job->title); ?></a></h3><p><?php echo e($job->location); ?> <span>·</span> <?php echo e($job->modality); ?> <span>·</span> <?php echo e($job->type); ?></p></div>
                            <div class="company-job-applications"><strong><?php echo e($job->applications_count); ?></strong><span><?php echo e($job->applications_count === 1 ? 'candidatura' : 'candidaturas'); ?></span></div>
                            <span class="<?php echo \Illuminate\Support\Arr::toCssClasses(['company-job-state', 'company-job-active' => $job->is_active, 'company-job-inactive' => !$job->is_active]); ?>"><span></span><?php echo e($job->is_active ? 'Activa' : 'Inactiva'); ?></span>
                            <div class="company-job-actions"><a href="<?php echo e(route('company.jobs.edit', $job)); ?>">Editar</a><?php if($job->is_active): ?><form method="POST" action="<?php echo e(route('company.jobs.destroy', $job)); ?>" onsubmit="return confirm('¿Desactivar esta vacante?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button type="submit">Desactivar</button></form><?php endif; ?></div>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php else: ?>
                <div class="dashboard-empty dashboard-empty-company"><span aria-hidden="true">＋</span><div><h3>Aún no has publicado vacantes</h3><p>Publica una oportunidad para empezar a recibir candidaturas.</p></div><a href="<?php echo e(route('company.jobs.create')); ?>">Publicar vacante <span aria-hidden="true">→</span></a></div>
            <?php endif; ?>
        </section>

        <section class="dashboard-section dashboard-candidates" aria-labelledby="candidates-title">
            <div class="dashboard-section-heading"><div><span class="dashboard-section-kicker">SELECCIÓN</span><h2 id="candidates-title">Candidaturas recibidas</h2><p>Revisa los perfiles y actualiza el estado de cada proceso.</p></div></div>
            <?php ($hasCandidates = $jobs->contains(fn ($job) => $job->applications->isNotEmpty())); ?>
            <?php if($hasCandidates): ?>
                <div class="candidate-groups">
                    <?php $__currentLoopData = $jobs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $job): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($job->applications->isNotEmpty()): ?>
                            <div class="candidate-group">
                                <div class="candidate-group-heading"><span class="company-job-mark" aria-hidden="true"><?php echo e(strtoupper(substr($job->title, 0, 1))); ?></span><div><h3><?php echo e($job->title); ?></h3><p><?php echo e($job->applications->count()); ?> <?php echo e($job->applications->count() === 1 ? 'persona postulada' : 'personas postuladas'); ?></p></div></div>
                                <div class="candidate-list">
                                    <?php $__currentLoopData = $job->applications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $application): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <article class="candidate-item">
                                            <div class="candidate-avatar" aria-hidden="true"><?php echo e(strtoupper(substr($application->student->name, 0, 1))); ?></div>
                                            <div class="candidate-person"><strong><?php echo e($application->student->name); ?></strong><a href="mailto:<?php echo e($application->student->email); ?>"><?php echo e($application->student->email); ?></a></div>
                                            <p class="candidate-message"><?php echo e($application->cover_letter ?: 'No incluyó un mensaje de presentación.'); ?></p>
                                            <form class="candidate-status-form" method="POST" action="<?php echo e(route('applications.status', $application)); ?>">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('PATCH'); ?>
                                                <label class="visually-hidden" for="candidate-status-<?php echo e($application->id); ?>">Estado de <?php echo e($application->student->name); ?></label>
                                                <select id="candidate-status-<?php echo e($application->id); ?>" name="status"><?php $__currentLoopData = ['En revisión', 'Preseleccionado', 'Rechazado', 'Seleccionado']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($status); ?>" <?php if($application->status === $status): echo 'selected'; endif; ?>><?php echo e($status); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
                                                <button type="submit">Guardar</button>
                                            </form>
                                        </article>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php else: ?>
                <div class="dashboard-empty"><span aria-hidden="true">♧</span><div><h3>Todavía no hay candidaturas</h3><p>Cuando alguien se postule, podrás revisar aquí su información y actualizar el estado.</p></div></div>
            <?php endif; ?>
        </section>
    <?php else: ?>
        <div class="dashboard-stats" aria-label="Resumen de tu actividad">
            <article class="dashboard-stat"><span class="dashboard-stat-icon">↗</span><div><strong><?php echo e($applications->count()); ?></strong><small><?php echo e($applications->count() === 1 ? 'Postulación enviada' : 'Postulaciones enviadas'); ?></small></div></article>
            <article class="dashboard-stat"><span class="dashboard-stat-icon dashboard-stat-green">◷</span><div><strong><?php echo e($applications->where('status', 'En revisión')->count()); ?></strong><small>En revisión</small></div></article>
            <article class="dashboard-stat"><span class="dashboard-stat-icon dashboard-stat-violet">✦</span><div><strong><?php echo e($suggestedJobs->count()); ?></strong><small>Oportunidades recientes</small></div></article>
        </div>

        <section class="dashboard-section" aria-labelledby="student-applications-title">
            <div class="dashboard-section-heading"><div><span class="dashboard-section-kicker">TU PROGRESO</span><h2 id="student-applications-title">Mis postulaciones</h2><p>Consulta el avance de tus procesos de selección.</p></div><a href="<?php echo e(route('applications.index')); ?>">Ver todas <span aria-hidden="true">→</span></a></div>
            <?php if($applications->isNotEmpty()): ?>
                <div class="dashboard-application-list">
                    <?php $__currentLoopData = $applications->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $application): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <article class="dashboard-application">
                            <div class="dashboard-application-mark" aria-hidden="true"><?php echo e(strtoupper(substr($application->job->company_name, 0, 1))); ?></div>
                            <div class="dashboard-application-info"><h3><a href="<?php echo e(route('jobs.show', $application->job)); ?>"><?php echo e($application->job->title); ?></a></h3><p><?php echo e($application->job->company_name); ?> <span>·</span> <?php echo e($application->job->location); ?></p></div>
                            <span class="<?php echo \Illuminate\Support\Arr::toCssClasses(['application-status', 'application-status-review' => $application->status === 'En revisión', 'application-status-shortlisted' => $application->status === 'Preseleccionado', 'application-status-selected' => $application->status === 'Seleccionado', 'application-status-rejected' => $application->status === 'Rechazado']); ?>"><span></span><?php echo e($application->status); ?></span>
                            <small class="dashboard-application-date"><?php echo e($application->created_at->format('d/m/Y')); ?></small>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php else: ?>
                <div class="dashboard-empty dashboard-empty-student"><span aria-hidden="true">↗</span><div><h3>Aún no tienes postulaciones</h3><p>Encuentra una oportunidad que conecte con tus intereses y da el siguiente paso.</p></div><a href="<?php echo e(route('jobs.index')); ?>">Explorar vacantes <span aria-hidden="true">→</span></a></div>
            <?php endif; ?>
        </section>

        <section class="dashboard-section dashboard-opportunities" aria-labelledby="opportunities-title">
            <div class="dashboard-section-heading"><div><span class="dashboard-section-kicker">PARA TI</span><h2 id="opportunities-title">Oportunidades recientes</h2><p>Vacantes nuevas para explorar y guardar en tu radar.</p></div><a href="<?php echo e(route('jobs.index')); ?>">Explorar todas <span aria-hidden="true">→</span></a></div>
            <?php if($suggestedJobs->isNotEmpty()): ?>
                <div class="dashboard-job-grid">
                    <?php $__currentLoopData = $suggestedJobs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $job): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <article class="dashboard-job-card">
                            <div class="dashboard-job-card-top"><div class="dashboard-application-mark" aria-hidden="true"><?php echo e(strtoupper(substr($job->company_name, 0, 1))); ?></div><span><?php echo e($job->modality); ?></span></div>
                            <h3><a href="<?php echo e(route('jobs.show', $job)); ?>"><?php echo e($job->title); ?></a></h3><p class="dashboard-job-company"><?php echo e($job->company_name); ?></p>
                            <div class="dashboard-job-meta"><span>⌖ <?php echo e($job->location); ?></span><span>◷ <?php echo e($job->type); ?></span></div>
                            <div class="dashboard-job-bottom"><span><?php echo e($job->salary ?: 'Salario a convenir'); ?></span><a href="<?php echo e(route('jobs.show', $job)); ?>">Ver detalles <span aria-hidden="true">→</span></a></div>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php else: ?>
                <div class="dashboard-empty"><span aria-hidden="true">⌕</span><div><h3>No hay vacantes nuevas por ahora</h3><p>Vuelve pronto para descubrir nuevas oportunidades.</p></div></div>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\santi\bolsa-empleo-estudiantes\resources\views/dashboard.blade.php ENDPATH**/ ?>