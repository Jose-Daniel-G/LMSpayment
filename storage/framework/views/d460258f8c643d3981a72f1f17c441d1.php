<?php $__env->startSection('title', 'Mis Cursos'); ?>

<?php $__env->startSection('content_header'); ?>
    <h1 class="m-0 text-dark">Mis Cursos</h1>
    <p class="text-muted small mb-0">Cursos en los que estás inscrito actualmente</p>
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
                    <p class="mb-3"><?php echo e(\Illuminate\Support\Str::limit($curso->descripcion, 100)); ?></p>
                    <p class="text-muted small mb-3"><i class="fas fa-layer-group"></i> <?php echo e($curso->modulos_count); ?> módulo(s)</p>

                    <div class="mt-auto d-flex gap-2">
                        <a href="<?php echo e(route('estudiante.cursos.presentacion', $curso->id)); ?>" class="btn btn-outline-primary btn-sm flex-fill">
                            <i class="fas fa-info-circle"></i> Presentación
                        </a>
                        <a href="<?php echo e(route('estudiante.modulos.index', $curso->id)); ?>" class="btn btn-primary btn-sm flex-fill">
                            <i class="fas fa-layer-group"></i> Módulos
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-12">
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Aún no estás inscrito en ningún curso.
                <a href="<?php echo e(route('estudiante.catalogo.index')); ?>" class="alert-link">Ve al catálogo de cursos</a> para inscribirte.
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('adminlte::page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\www\Remanente-LMS\resources\views/estudiante/cursos/index.blade.php ENDPATH**/ ?>