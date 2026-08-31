<?php $__env->startSection('title', 'Mis Pagos'); ?>

<?php $__env->startSection('content_header'); ?>
    <h1 class="m-0 text-dark">Mis Pagos</h1>
    <p class="text-muted small mb-0">Historial de matrículas y mensualidades pagadas</p>
<?php $__env->stopSection(); ?>

<?php
    $estados = [
        'pendiente' => ['label' => 'Pendiente', 'color' => 'warning'],
        'aprobado'  => ['label' => 'Aprobado', 'color' => 'success'],
        'rechazado' => ['label' => 'Rechazado', 'color' => 'danger'],
        'anulado'   => ['label' => 'Anulado', 'color' => 'secondary'],
        'error'     => ['label' => 'Error', 'color' => 'danger'],
    ];
    $metodos = [
        'nequi' => 'Nequi',
        'pse' => 'PSE',
        'tarjeta' => 'Tarjeta',
        'bancolombia_transfer' => 'Transferencia Bancolombia',
        'paypal' => 'PayPal',
    ];
?>

<?php $__env->startSection('content'); ?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($cursosConMatriculaPendiente->isNotEmpty() || $mensualidadesPendientes->isNotEmpty()): ?>
<div class="card card-outline card-warning">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-exclamation-circle"></i> Pagos pendientes</h3></div>
    <div class="card-body p-0">
        <table class="table mb-0">
            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $cursosConMatriculaPendiente; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $curso): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td>Matrícula — <strong><?php echo e($curso->nombre); ?></strong></td>
                        <td>$<?php echo e(number_format($curso->precio_matricula, 0, ',', '.')); ?> COP</td>
                        <td class="text-right">
                            <a href="<?php echo e(route('estudiante.pagos.matricula', $curso->id)); ?>" class="btn btn-sm btn-warning">
                                <i class="fas fa-credit-card"></i> Pagar ahora
                            </a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $mensualidadesPendientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mensualidad): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td>Mensualidad <?php echo e($mensualidad->periodo_mes); ?> — <strong><?php echo e($mensualidad->curso->nombre); ?></strong></td>
                        <td>$<?php echo e(number_format($mensualidad->monto, 0, ',', '.')); ?> COP</td>
                        <td class="text-right">
                            <a href="<?php echo e(route('estudiante.pagos.mensualidad', $mensualidad->id)); ?>" class="btn btn-sm btn-warning">
                                <i class="fas fa-credit-card"></i> Pagar ahora
                            </a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<div class="card card-outline card-primary">
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Curso</th>
                    <th>Concepto</th>
                    <th>Método</th>
                    <th>Monto</th>
                    <th>Referencia</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $pagos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pago): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($pago->created_at->format('d/m/Y H:i')); ?></td>
                        <td><?php echo e($pago->curso->nombre ?? '-'); ?></td>
                        <td class="text-capitalize"><?php echo e($pago->concepto); ?></td>
                        <td><?php echo e($metodos[$pago->metodo_pago] ?? $pago->metodo_pago); ?></td>
                        <td><?php echo e($pago->moneda === 'COP' ? '$' . number_format($pago->monto, 0, ',', '.') : '$' . number_format($pago->monto, 2) . ' ' . $pago->moneda); ?></td>
                        <td><small class="text-muted"><?php echo e($pago->referencia); ?></small></td>
                        <td>
                            <span class="badge badge-<?php echo e($estados[$pago->estado]['color'] ?? 'secondary'); ?>">
                                <?php echo e($estados[$pago->estado]['label'] ?? $pago->estado); ?>

                            </span>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Aún no tienes pagos registrados.</td>
                    </tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        <?php echo e($pagos->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('adminlte::page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\www\Remanente-LMS\resources\views/estudiante/pagos/index.blade.php ENDPATH**/ ?>