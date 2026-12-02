<?php $__env->startSection('title', 'Inicio'); ?>

<?php $__env->startSection('content'); ?>
<div class="home-page">
    <section class="home-hero" aria-labelledby="home-title">
        <div class="home-hero-copy">
            <span class="home-eyebrow"><span></span> TU FUTURO PROFESIONAL COMIENZA AQUÍ</span>
            <h1 id="home-title">Tu talento merece<br>una oportunidad <em>a su altura.</em></h1>
            <p>Encuentra prácticas y empleos pensados para estudiantes. Da el primer paso y construye tu camino profesional con EmpleaU.</p>
            <div class="home-actions">
                <a href="<?php echo e(route('jobs.index')); ?>" class="home-primary-button">Explorar vacantes <span aria-hidden="true">→</span></a>
                <?php if(auth()->guard()->guest()): ?>
                    <a href="<?php echo e(route('register')); ?>" class="home-secondary-button">Crear mi perfil</a>
                <?php else: ?>
                    <a href="<?php echo e(route('dashboard')); ?>" class="home-secondary-button">Ir a mi panel</a>
                <?php endif; ?>
            </div>
            <div class="home-trust-note"><span aria-hidden="true">✓</span> Oportunidades para empezar y crecer</div>
        </div>

        <div class="home-visual" aria-hidden="true">
            <div class="home-visual-glow"></div>
            <div class="home-orbit home-orbit-a"></div>
            <div class="home-orbit home-orbit-b"></div>
            <div class="home-opportunity-card">
                <div class="home-card-top"><span class="home-card-symbol">✦</span><span class="home-card-tag">EMPLEAU</span></div>
                <span class="home-card-label">TU SIGUIENTE PASO</span>
                <strong>Una oportunidad<br>puede cambiarlo<br>todo.</strong>
                <div class="home-card-footer"><span>Descubre lo que sigue</span><span>↗</span></div>
            </div>
            <div class="home-float home-float-one"><span>✓</span><div><strong>Tu perfil</strong><small>Listo para crecer</small></div></div>
            <div class="home-float home-float-two"><span>✦</span><div><strong>Nuevas posibilidades</strong><small>Encuentra tu lugar</small></div></div>
        </div>
    </section>

    <section class="home-steps" aria-label="Cómo funciona EmpleaU">
        <div class="home-step"><span>01</span><div><strong>Crea tu perfil</strong><small>Cuéntanos quién eres.</small></div></div>
        <span class="home-step-connector" aria-hidden="true"></span>
        <div class="home-step"><span>02</span><div><strong>Explora vacantes</strong><small>Encuentra una que encaje contigo.</small></div></div>
        <span class="home-step-connector" aria-hidden="true"></span>
        <div class="home-step"><span>03</span><div><strong>Da el siguiente paso</strong><small>Postúlate y sigue tu proceso.</small></div></div>
    </section>

    <section class="home-benefits" aria-labelledby="home-benefits-title">
        <div class="home-section-heading">
            <div><span class="home-section-kicker">SENCILLO Y DIRECTO</span><h2 id="home-benefits-title">Tu camino profesional<br><em>empieza aquí.</em></h2></div>
            <p>Las herramientas que necesitas para pasar de buscar oportunidades a dar el primer paso.</p>
        </div>
        <div class="home-benefit-grid">
            <article class="home-benefit-card"><span class="home-benefit-icon">◎</span><span class="home-benefit-number">01 / PERFIL</span><h3>Presenta quién eres</h3><p>Reúne tu formación, habilidades e intereses en un perfil sencillo de mantener actualizado.</p><?php if(auth()->guard()->guest()): ?><a href="<?php echo e(route('register')); ?>">Crear mi perfil <span aria-hidden="true">→</span></a><?php else: ?><a href="<?php echo e(route('profile.edit')); ?>">Actualizar mi perfil <span aria-hidden="true">→</span></a><?php endif; ?></article>
            <article class="home-benefit-card"><span class="home-benefit-icon home-icon-mint">⌕</span><span class="home-benefit-number">02 / BÚSQUEDA</span><h3>Encuentra tu oportunidad</h3><p>Filtra vacantes por ubicación, modalidad y tipo de empleo para encontrar opciones relevantes.</p><a href="<?php echo e(route('jobs.index')); ?>">Ver vacantes <span aria-hidden="true">→</span></a></article>
            <article class="home-benefit-card"><span class="home-benefit-icon home-icon-lilac">↗</span><span class="home-benefit-number">03 / SEGUIMIENTO</span><h3>Avanza con claridad</h3><p>Envía tus postulaciones y consulta el estado de cada proceso desde tu panel.</p><a href="<?php echo e(route('jobs.index')); ?>">Empezar a buscar <span aria-hidden="true">→</span></a></article>
        </div>
    </section>

    <section class="home-cta">
        <div><span class="home-section-kicker">TU PRÓXIMO PASO</span><h2>El comienzo de tu carrera<br>puede ser hoy.</h2><p>Explora oportunidades y encuentra dónde puede llevarte tu talento.</p></div>
        <div class="home-cta-actions"><a href="<?php echo e(route('jobs.index')); ?>">Explorar vacantes <span aria-hidden="true">→</span></a><?php if(auth()->guard()->guest()): ?><a class="home-cta-register" href="<?php echo e(route('register')); ?>">Crear cuenta gratis</a><?php endif; ?></div>
        <span class="home-cta-star" aria-hidden="true">✦</span>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\santi\bolsa-empleo-estudiantes\resources\views/welcome.blade.php ENDPATH**/ ?>