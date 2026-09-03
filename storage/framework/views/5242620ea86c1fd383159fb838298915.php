

<?php $__env->startSection('title', 'Sin Curso Asignado'); ?>

<?php $__env->startSection('content_header'); ?>
    <h1>Mi Curso</h1>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-exclamation-triangle fa-5x text-warning mb-4"></i>
                        <h3>No tienes un curso asignado actualmente</h3>
                        <p class="text-muted">
                            Por favor, contacta con la secretaría académica para que te asignen a un curso.
                        </p>
                        <a href="<?php echo e(route('admin.home')); ?>" class="btn btn-primary mt-3">
                            <i class="fas fa-arrow-left"></i> Volver al inicio
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('adminlte::page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\www\LMSpayment\resources\views/estudiante/sin-curso.blade.php ENDPATH**/ ?>