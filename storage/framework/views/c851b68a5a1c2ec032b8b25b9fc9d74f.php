

<?php $__env->startSection('title', 'Checkout - JDsoft'); ?>

<?php $__env->startSection('content_header'); ?>
    <h1>Pasarela de Pagos</h1>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="card">
        <div class="card-body text-center">
            <h3>Finalizar Compra</h3>
            <p class="text-muted">Producto de Prueba / Software</p>

            <hr>

            <!-- Enlace directo o formulario hacia la pasarela de Wompi -->
            <div class="my-4">
                <form action="https://checkout.wompi.co/p/" method="GET" target="_blank">
                    <input type="hidden" name="public-key" value="<?php echo e(config('services.wompi.public_key')); ?>">
                    <input type="hidden" name="currency" value="COP">
                    <input type="hidden" name="amount-in-cents" value="5000000">
                    <input type="hidden" name="reference" value="TEST_REF_<?php echo e(time()); ?>">
                    <input type="hidden" name="redirect-url" value="<?php echo e(url('/gracias')); ?>">

                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="fas fa-credit-card"></i> Pagar con Wompi ($50.000 COP)
                    </button>
                </form>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('adminlte::page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\www\LMSpayment\resources\views/checkout.blade.php ENDPATH**/ ?>