

<?php $__env->startSection('title', 'Detalle del Pago'); ?>

<?php $__env->startSection('content_header'); ?>
    <div class="d-flex justify-content-between align-items-center">
        <h1>Pago #<?php echo e($pago->id); ?></h1>
        <a href="<?php echo e(route('admin.pagos.index')); ?>" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>
<?php $__env->stopSection(); ?>

<?php
    $estados = [
        'pendiente' => ['label' => 'Pendiente', 'color' => 'warning'],
        'aprobado'  => ['label' => 'Aprobado', 'color' => 'success'],
        'rechazado' => ['label' => 'Rechazado', 'color' => 'danger'],
        'anulado'   => ['label' => 'Anulado', 'color' => 'secondary'],
        'error'     => ['label' => 'Error', 'color' => 'danger'],
    ];
?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-md-6">
        <div class="card card-outline card-primary">
            <div class="card-header"><h3 class="card-title">Información del pago</h3></div>
            <div class="card-body">
                <p><strong>Estudiante:</strong> <?php echo e($pago->estudiante->nombre_completo ?? '—'); ?> (<?php echo e($pago->estudiante->user->email ?? '—'); ?>)</p>
                <p><strong>Curso:</strong> <?php echo e($pago->curso->nombre ?? '—'); ?></p>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pago->mensualidad): ?>
                    <p><strong>Mensualidad:</strong> Periodo <?php echo e($pago->mensualidad->periodo_mes); ?></p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <p><strong>Concepto:</strong> <span class="text-capitalize"><?php echo e($pago->concepto); ?></span></p>
                <p><strong>Monto:</strong> <?php echo e($pago->moneda === 'COP' ? '$' . number_format($pago->monto, 0, ',', '.') . ' COP' : '$' . number_format($pago->monto, 2) . ' ' . $pago->moneda); ?></p>
                <p><strong>Estado:</strong>
                    <span class="badge badge-<?php echo e($estados[$pago->estado]['color'] ?? 'secondary'); ?>">
                        <?php echo e($estados[$pago->estado]['label'] ?? $pago->estado); ?>

                    </span>
                </p>
                <p><strong>Fecha de creación:</strong> <?php echo e($pago->created_at->format('d/m/Y H:i')); ?></p>
                <p><strong>Fecha de pago:</strong> <?php echo e($pago->pagado_en?->format('d/m/Y H:i') ?? '—'); ?></p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card card-outline card-secondary">
            <div class="card-header"><h3 class="card-title">Pasarela y trazabilidad</h3></div>
            <div class="card-body">
                <p><strong>Pasarela:</strong> <?php echo e(ucfirst($pago->pasarela)); ?></p>
                <p><strong>Método:</strong> <?php echo e($pago->metodo_pago); ?></p>
                <p><strong>Referencia interna:</strong> <small class="text-muted"><?php echo e($pago->referencia); ?></small></p>
                <p><strong>ID transacción pasarela:</strong> <small class="text-muted"><?php echo e($pago->transaccion_id ?? '—'); ?></small></p>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pago->pasarela === 'manual'): ?>
                    <hr>
                    <p><strong>Registrado por:</strong> <?php echo e($pago->registradoPor->name ?? '—'); ?></p>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pago->notas): ?>
                        <p><strong>Notas:</strong> <?php echo e($pago->notas); ?></p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pago->respuesta_gateway): ?>
                    <hr>
                    <p class="mb-1"><strong>Respuesta de la pasarela (crudo):</strong></p>
                    <pre class="bg-light p-2" style="max-height:200px; overflow:auto; font-size:11px;"><?php echo e(json_encode($pago->respuesta_gateway, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)); ?></pre>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('admin.pagos.anular')): ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pago->estado !== 'anulado'): ?>
                    <div class="card-footer">
                        <form action="<?php echo e(route('admin.pagos.anular', $pago->id)); ?>" method="POST"
                              onsubmit="return confirm('¿Anular este pago? Esta acción no revierte automáticamente la inscripción del estudiante.');">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PATCH'); ?>
                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                <i class="fas fa-ban"></i> Anular pago
                            </button>
                        </form>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('adminlte::page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\www\LMSpayment\resources\views/admin/pagos/show.blade.php ENDPATH**/ ?>