

<?php $__env->startSection('title', 'Administración de Pagos'); ?>

<?php $__env->startSection('content_header'); ?>
    <div class="d-flex justify-content-between align-items-center">
        <h1>Administración de Pagos</h1>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('admin.pagos.store')): ?>
            <a href="<?php echo e(route('admin.pagos.create')); ?>" class="btn btn-success">
                <i class="fas fa-plus"></i> Registrar pago manual
            </a>
        <?php endif; ?>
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
    $pasarelas = ['wompi' => 'Wompi', 'paypal' => 'PayPal', 'manual' => 'Manual'];
    $metodos = [
        'nequi' => 'Nequi', 'pse' => 'PSE', 'tarjeta' => 'Tarjeta',
        'bancolombia_transfer' => 'Transf. Bancolombia', 'paypal' => 'PayPal',
        'efectivo' => 'Efectivo', 'transferencia' => 'Transferencia', 'otro' => 'Otro',
    ];
?>

<?php $__env->startSection('content'); ?>


<div class="row">
    <div class="col-md-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>$<?php echo e(number_format($resumen['total_aprobado'], 0, ',', '.')); ?></h3>
                <p>Total aprobado (COP)</p>
            </div>
            <div class="icon"><i class="fas fa-coins"></i></div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3><?php echo e($resumen['cantidad_aprobados']); ?></h3>
                <p>Pagos aprobados</p>
            </div>
            <div class="icon"><i class="fas fa-check-circle"></i></div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3><?php echo e($resumen['cantidad_pendientes']); ?></h3>
                <p>Pendientes</p>
            </div>
            <div class="icon"><i class="fas fa-clock"></i></div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3><?php echo e($resumen['cantidad_rechazados']); ?></h3>
                <p>Rechazados/Error</p>
            </div>
            <div class="icon"><i class="fas fa-times-circle"></i></div>
        </div>
    </div>
</div>

<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title">Filtros</h3>
    </div>
    <div class="card-body">
        <form method="GET" action="<?php echo e(route('admin.pagos.index')); ?>" class="row g-2">
            <div class="col-md-3 mb-2">
                <label class="small mb-1">Estudiante</label>
                <input type="text" name="estudiante" class="form-control" placeholder="Nombre o correo"
                       value="<?php echo e(request('estudiante')); ?>">
            </div>
            <div class="col-md-3 mb-2">
                <label class="small mb-1">Curso</label>
                <select name="curso_id" class="form-control">
                    <option value="">Todos</option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $cursos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $curso): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($curso->id); ?>" <?php if(request('curso_id') == $curso->id): echo 'selected'; endif; ?>><?php echo e($curso->nombre); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </select>
            </div>
            <div class="col-md-2 mb-2">
                <label class="small mb-1">Estado</label>
                <select name="estado" class="form-control">
                    <option value="">Todos</option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $estados; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $valor => $info): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($valor); ?>" <?php if(request('estado') === $valor): echo 'selected'; endif; ?>><?php echo e($info['label']); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </select>
            </div>
            <div class="col-md-2 mb-2">
                <label class="small mb-1">Pasarela</label>
                <select name="pasarela" class="form-control">
                    <option value="">Todas</option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $pasarelas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $valor => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($valor); ?>" <?php if(request('pasarela') === $valor): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </select>
            </div>
            <div class="col-md-2 mb-2">
                <label class="small mb-1">Concepto</label>
                <select name="concepto" class="form-control">
                    <option value="">Todos</option>
                    <option value="matricula" <?php if(request('concepto') === 'matricula'): echo 'selected'; endif; ?>>Matrícula</option>
                    <option value="mensualidad" <?php if(request('concepto') === 'mensualidad'): echo 'selected'; endif; ?>>Mensualidad</option>
                </select>
            </div>

            <div class="col-md-3 mb-2">
                <label class="small mb-1">Desde</label>
                <input type="date" name="desde" class="form-control" value="<?php echo e(request('desde')); ?>">
            </div>
            <div class="col-md-3 mb-2">
                <label class="small mb-1">Hasta</label>
                <input type="date" name="hasta" class="form-control" value="<?php echo e(request('hasta')); ?>">
            </div>
            <div class="col-md-6 mb-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary mr-2"><i class="fas fa-filter"></i> Filtrar</button>
                <a href="<?php echo e(route('admin.pagos.index')); ?>" class="btn btn-secondary">Limpiar</a>
            </div>
        </form>
    </div>
</div>

<div class="card card-outline card-secondary">
    <div class="card-header">
        <h3 class="card-title">Pagos (<?php echo e($pagos->total()); ?>)</h3>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped table-bordered table-hover table-sm mb-0">
            <thead class="thead-dark">
                <tr>
                    <th>Fecha</th>
                    <th>Estudiante</th>
                    <th>Curso</th>
                    <th>Concepto</th>
                    <th>Pasarela</th>
                    <th>Método</th>
                    <th>Monto</th>
                    <th>Estado</th>
                    <th class="text-center">Detalle</th>
                </tr>
            </thead>
            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $pagos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pago): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($pago->created_at->format('d/m/Y H:i')); ?></td>
                        <td><?php echo e($pago->estudiante->nombre_completo ?? '—'); ?></td>
                        <td><?php echo e($pago->curso->nombre ?? '—'); ?></td>
                        <td class="text-capitalize"><?php echo e($pago->concepto); ?></td>
                        <td><?php echo e($pasarelas[$pago->pasarela] ?? $pago->pasarela); ?></td>
                        <td><?php echo e($metodos[$pago->metodo_pago] ?? $pago->metodo_pago); ?></td>
                        <td><?php echo e($pago->moneda === 'COP' ? '$' . number_format($pago->monto, 0, ',', '.') : '$' . number_format($pago->monto, 2) . ' ' . $pago->moneda); ?></td>
                        <td>
                            <span class="badge badge-<?php echo e($estados[$pago->estado]['color'] ?? 'secondary'); ?>">
                                <?php echo e($estados[$pago->estado]['label'] ?? $pago->estado); ?>

                            </span>
                        </td>
                        <td class="text-center">
                            <a href="<?php echo e(route('admin.pagos.show', $pago->id)); ?>" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">No hay pagos que coincidan con los filtros.</td>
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

<?php echo $__env->make('adminlte::page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\www\LMSpayment\resources\views/admin/pagos/index.blade.php ENDPATH**/ ?>