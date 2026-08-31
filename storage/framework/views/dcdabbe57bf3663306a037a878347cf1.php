<?php $__env->startSection('title', 'Catálogo de Cursos'); ?>

<?php $__env->startSection('content_header'); ?>
    <h1 class="m-0 text-dark">Catálogo de Cursos</h1>
    <p class="text-muted small mb-0">Explora e inscríbete en los cursos disponibles</p>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $cursos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $curso): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-header bg-primary">
                    <h5 class="card-title text-white mb-0"><?php echo e($curso->nombre); ?></h5>
                </div>
                <div class="card-body d-flex flex-column">
                    <p class="text-muted small mb-1">Código: <?php echo e($curso->codigo); ?> | Período: <?php echo e($curso->periodo); ?></p>
                    <p class="mb-3"><?php echo e(\Illuminate\Support\Str::limit($curso->descripcion, 120)); ?></p>

                    <div class="mt-auto">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($curso->precio_matricula > 0): ?>
                            <h4 class="text-success mb-1">$<?php echo e(number_format($curso->precio_matricula, 0, ',', '.')); ?> COP</h4>
                            <p class="text-muted small mb-3">Matrícula única
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($curso->precio_mensualidad > 0): ?>
                                    + $<?php echo e(number_format($curso->precio_mensualidad, 0, ',', '.')); ?> COP/mes
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </p>
                            <a href="<?php echo e(route('estudiante.pagos.matricula', $curso->id)); ?>" class="btn btn-success btn-block">
                                <i class="fas fa-credit-card"></i> Pagar e inscribirme
                            </a>
                        <?php else: ?>
                            <h4 class="text-info mb-3">Gratis</h4>
                            <form action="<?php echo e(route('estudiante.catalogo.inscribirme', $curso->id)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="btn btn-primary btn-block">
                                    <i class="fas fa-check-circle"></i> Inscribirme
                                </button>
                            </form>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-12">
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> No hay cursos disponibles para inscripción en este momento. Ya podrías estar inscrito en todos los cursos activos.
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('adminlte::page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\www\Remanente-LMS\resources\views/estudiante/catalogo/index.blade.php ENDPATH**/ ?>