<?php $__env->startSection('title', 'Mis postulaciones'); ?>

<?php $__env->startSection('content'); ?>
<section class="applications-page" aria-labelledby="applications-title">
    <header class="applications-heading">
        <div>
            <span class="applications-eyebrow"><span></span> TU PROGRESO</span>
            <h1 id="applications-title">Mis <em>postulaciones.</em></h1>
            <p>Haz seguimiento a cada oportunidad a la que has aplicado.</p>
        </div>
        <div class="applications-count"><span aria-hidden="true">↗</span><strong><?php echo e($applications->count()); ?></strong><small><?php echo e($applications->count() === 1 ? 'postulación' : 'postulaciones'); ?></small></div>
    </header>

    <?php if($applications->isNotEmpty()): ?>
        <div class="applications-list">
            <?php $__currentLoopData = $applications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $application): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <article class="application-item">
                    <div class="application-company-mark" aria-hidden="true"><?php echo e(strtoupper(substr($application->job->company_name, 0, 1))); ?></div>
                    <div class="application-main">
                        <div class="application-title-row">
                            <h2><a href="<?php echo e(route('jobs.show', $application->job)); ?>"><?php echo e($application->job->title); ?></a></h2>
                            <span class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                                'application-status',
                                'application-status-review' => $application->status === 'En revisión',
                                'application-status-shortlisted' => $application->status === 'Preseleccionado',
                                'application-status-selected' => $application->status === 'Seleccionado',
                                'application-status-rejected' => $application->status === 'Rechazado',
                            ]); ?>"><span></span><?php echo e($application->status); ?></span>
                        </div>
                        <p class="application-company"><?php echo e($application->job->company_name); ?></p>
                        <div class="application-meta">
                            <span><span aria-hidden="true">⌖</span><?php echo e($application->job->location); ?></span>
                            <span><span aria-hidden="true">◷</span><?php echo e($application->job->type); ?></span>
                            <span><span aria-hidden="true">◴</span>Postulada el <?php echo e($application->created_at->format('d/m/Y')); ?></span>
                        </div>
                    </div>
                    <a class="application-view-link" href="<?php echo e(route('jobs.show', $application->job)); ?>" aria-label="Ver vacante: <?php echo e($application->job->title); ?>">Ver vacante <span aria-hidden="true">→</span></a>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php else: ?>
        <div class="applications-empty">
            <div class="applications-empty-art" aria-hidden="true"><span>↗</span></div>
            <span class="applications-empty-kicker">TU PRÓXIMO PASO TE ESPERA</span>
            <h2>Aún no tienes postulaciones</h2>
            <p>Explora las vacantes disponibles y encuentra una oportunidad que conecte con lo que buscas.</p>
            <a href="<?php echo e(route('jobs.index')); ?>">Explorar vacantes <span aria-hidden="true">→</span></a>
        </div>
    <?php endif; ?>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\santi\bolsa-empleo-estudiantes\resources\views/applications/index.blade.php ENDPATH**/ ?>