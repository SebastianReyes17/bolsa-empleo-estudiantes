<?php $__env->startSection('title', 'Vacantes'); ?>

<?php $__env->startSection('content'); ?>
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

    <form class="jobs-search" method="GET" action="<?php echo e(route('jobs.index')); ?>" role="search">
        <label class="jobs-search-field jobs-search-keyword">
            <span class="jobs-search-icon" aria-hidden="true">⌕</span>
            <span class="visually-hidden">Cargo, empresa o palabra clave</span>
            <input name="q" value="<?php echo e(request('q')); ?>" placeholder="Cargo, empresa o palabra clave">
        </label>
        <label class="jobs-search-field jobs-search-location">
            <span class="jobs-search-icon" aria-hidden="true">⌖</span>
            <span class="visually-hidden">Ciudad o ubicación</span>
            <input name="location" value="<?php echo e(request('location')); ?>" placeholder="Ciudad o ubicación">
        </label>
        <label class="jobs-search-field jobs-search-modality">
            <span class="visually-hidden">Modalidad</span>
            <select name="modality">
                <option value="">Todas las modalidades</option>
                <?php $__currentLoopData = ['Presencial', 'Remoto', 'Híbrido']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $modality): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($modality); ?>" <?php if(request('modality') === $modality): echo 'selected'; endif; ?>><?php echo e($modality); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </label>
        <button class="jobs-search-button" type="submit"><span aria-hidden="true">⌕</span> Buscar vacantes</button>
    </form>

    <div class="jobs-results-bar">
        <div>
            <h2>Vacantes disponibles</h2>
            <p><strong><?php echo e($jobs->total()); ?></strong> <?php echo e($jobs->total() === 1 ? 'oportunidad encontrada' : 'oportunidades encontradas'); ?></p>
        </div>
        <?php if(request()->hasAny(['q', 'location', 'modality'])): ?>
            <a class="jobs-clear-filters" href="<?php echo e(route('jobs.index')); ?>">Limpiar filtros <span aria-hidden="true">×</span></a>
        <?php else: ?>
            <span class="jobs-sort-note"><span aria-hidden="true">◷</span> Más recientes primero</span>
        <?php endif; ?>
    </div>

    <div class="jobs-grid">
        <?php $__empty_1 = true; $__currentLoopData = $jobs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $job): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <article class="jobs-card">
                <div class="jobs-card-top">
                    <div class="jobs-company-mark" aria-hidden="true"><?php echo e(strtoupper(substr($job->company_name, 0, 1))); ?></div>
                    <span class="jobs-modality"><?php echo e($job->modality); ?></span>
                </div>
                <div class="jobs-card-content">
                    <h3><a href="<?php echo e(route('jobs.show', $job)); ?>"><?php echo e($job->title); ?></a></h3>
                    <p class="jobs-company-name"><?php echo e($job->company_name); ?></p>
                    <div class="jobs-meta">
                        <span><span aria-hidden="true">⌖</span><?php echo e($job->location); ?></span>
                        <span><span aria-hidden="true">◷</span><?php echo e($job->type); ?></span>
                    </div>
                </div>
                <div class="jobs-card-bottom">
                    <span class="jobs-salary-label"><?php echo e($job->salary ?: 'Salario a convenir'); ?></span>
                    <a href="<?php echo e(route('jobs.show', $job)); ?>">Ver detalles <span aria-hidden="true">→</span></a>
                </div>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="jobs-empty">
                <span class="jobs-empty-icon" aria-hidden="true">⌕</span>
                <h3>No encontramos vacantes</h3>
                <p>Prueba con otro cargo, ciudad o modalidad para ampliar tu búsqueda.</p>
                <?php if(request()->hasAny(['q', 'location', 'modality'])): ?>
                    <a href="<?php echo e(route('jobs.index')); ?>">Ver todas las vacantes</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <?php if($jobs->hasPages()): ?>
        <nav class="jobs-pagination" aria-label="Paginación de vacantes"><?php echo e($jobs->links()); ?></nav>
    <?php endif; ?>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\santi\bolsa-empleo-estudiantes\resources\views/jobs/index.blade.php ENDPATH**/ ?>