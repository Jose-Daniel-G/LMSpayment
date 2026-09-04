

<?php $__env->startSection('title', 'Pagar ' . ($concepto === 'matricula' ? 'Matrícula' : 'Mensualidad')); ?>

<?php $__env->startSection('content_header'); ?>
    <h1 class="m-0 text-dark">
        Pagar <?php echo e($concepto === 'matricula' ? 'Matrícula' : 'Mensualidad'); ?>

    </h1>
    <p class="text-muted small mb-0"><?php echo e($curso->nombre); ?> (<?php echo e($curso->codigo); ?>)</p>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-md-5">
        <div class="card card-outline card-primary">
            <div class="card-header"><h3 class="card-title">Resumen</h3></div>
            <div class="card-body">
                <p class="mb-1"><strong>Curso:</strong> <?php echo e($curso->nombre); ?></p>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($mensualidad): ?>
                    <p class="mb-1"><strong>Periodo:</strong> <?php echo e($mensualidad->periodo_mes); ?></p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <p class="mb-1"><strong>Concepto:</strong> <?php echo e($concepto === 'matricula' ? 'Matrícula / Inscripción' : 'Mensualidad'); ?></p>
                <hr>
                <h4>Total a pagar: <span class="text-success" id="monto-cop">$<?php echo e(number_format($monto, 0, ',', '.')); ?> COP</span></h4>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card card-outline card-success">
            <div class="card-header"><h3 class="card-title">Elige tu método de pago</h3></div>
            <div class="card-body">

                <ul class="nav nav-tabs" id="metodosTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="tab-nequi" data-toggle="tab" href="#panel-nequi" role="tab">
                            <i class="fas fa-mobile-alt"></i> Nequi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="tab-pse" data-toggle="tab" href="#panel-pse" role="tab">
                            <i class="fas fa-university"></i> PSE
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="tab-tarjeta" data-toggle="tab" href="#panel-tarjeta" role="tab">
                            <i class="fas fa-credit-card"></i> Tarjeta
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="tab-paypal" data-toggle="tab" href="#panel-paypal" role="tab">
                            <i class="fab fa-paypal"></i> PayPal
                        </a>
                    </li>
                </ul>

                <div class="tab-content pt-3" id="metodosTabContent">

                    
                    <div class="tab-pane fade show active" id="panel-nequi" role="tabpanel">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($wompiPublicKey): ?>
                            <p class="text-muted small">Recibirás una notificación push en tu app Nequi para aprobar el pago.</p>
                            <form id="form-nequi">
                                <div class="form-group">
                                    <label>Número de celular Nequi</label>
                                    <input type="tel" class="form-control" id="telefono_nequi" placeholder="3001234567" maxlength="10" required>
                                </div>
                                <button type="submit" class="btn btn-success" id="btn-nequi">
                                    <i class="fas fa-mobile-alt"></i> Pagar con Nequi
                                </button>
                                <div id="nequi-status" class="mt-2"></div>
                            </form>
                        <?php else: ?>
                            <div class="alert alert-warning mb-0">
                                <i class="fas fa-exclamation-triangle"></i> Nequi no está configurado todavía (falta <code>WOMPI_PUBLIC_KEY</code> / <code>WOMPI_PRIVATE_KEY</code> en el <code>.env</code>).
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    
                    <div class="tab-pane fade" id="panel-pse" role="tabpanel">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($wompiPublicKey): ?>
                            <p class="text-muted small">Serás redirigido para seleccionar tu banco y completar el pago vía PSE.</p>
                            <button type="button" class="btn btn-primary" id="btn-pse">
                                <i class="fas fa-university"></i> Pagar con PSE
                            </button>
                            <div id="pse-status" class="mt-2"></div>
                        <?php else: ?>
                            <div class="alert alert-warning mb-0">
                                <i class="fas fa-exclamation-triangle"></i> PSE no está configurado todavía (falta <code>WOMPI_PUBLIC_KEY</code> en el <code>.env</code>).
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    
                    <div class="tab-pane fade" id="panel-tarjeta" role="tabpanel">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($wompiPublicKey): ?>
                            <p class="text-muted small">Aceptamos tarjetas de crédito y débito Visa / Mastercard.</p>
                            <button type="button" class="btn btn-dark" id="btn-tarjeta">
                                <i class="fas fa-credit-card"></i> Pagar con Tarjeta
                            </button>
                            <div id="tarjeta-status" class="mt-2"></div>
                        <?php else: ?>
                            <div class="alert alert-warning mb-0">
                                <i class="fas fa-exclamation-triangle"></i> Tarjeta no está configurada todavía (falta <code>WOMPI_PUBLIC_KEY</code> en el <code>.env</code>).
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    
                    <div class="tab-pane fade" id="panel-paypal" role="tabpanel">
                        <p class="text-muted small">Pago internacional en USD a través de PayPal.</p>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($paypalClientId): ?>
                            <div id="paypal-button-container" style="max-width:300px;"></div>
                        <?php else: ?>
                            <div class="alert alert-warning">PayPal no está configurado todavía (falta PAYPAL_CLIENT_ID).</div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>
<script src="https://checkout.wompi.co/widget.js"></script>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($paypalClientId): ?>
<script src="https://www.paypal.com/sdk/js?client-id=<?php echo e($paypalClientId); ?>&currency=<?php echo e(config('services.paypal.currency')); ?>"></script>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<script>
const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.content || '<?php echo e(csrf_token()); ?>';
const PAGO_BASE = {
    curso_id: <?php echo e($curso->id); ?>,
    mensualidad_id: <?php echo e($mensualidad?->id ?? 'null'); ?>,
    concepto: '<?php echo e($concepto); ?>',
    monto: <?php echo e($monto); ?>,
};
const WOMPI_PUBLIC_KEY = <?php echo json_encode($wompiPublicKey, 15, 512) ?>;

function irAHistorial() {
    window.location.href = '<?php echo e(route('estudiante.pagos.index')); ?>';
}

<?php if($wompiPublicKey): ?>
// -------- NEQUI --------
document.getElementById('form-nequi').addEventListener('submit', async function (e) {
    e.preventDefault();
    const telefono = document.getElementById('telefono_nequi').value.trim();
    const statusBox = document.getElementById('nequi-status');
    const btn = document.getElementById('btn-nequi');
    btn.disabled = true;
    statusBox.innerHTML = '<div class="text-info"><i class="fas fa-spinner fa-spin"></i> Enviando solicitud a Nequi...</div>';

    try {
        const res = await fetch('<?php echo e(route('estudiante.pagos.wompi.iniciar')); ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' },
            body: JSON.stringify({ ...PAGO_BASE, metodo_pago: 'nequi', telefono_nequi: telefono })
        });
        const data = await res.json();
        if (!res.ok) throw new Error(data.message || 'Error al iniciar el pago');

        statusBox.innerHTML = '<div class="alert alert-info mt-2">Abre tu app Nequi y aprueba la notificación. Verificando estado...</div>';
        pollEstado(data.pago_id, statusBox);
    } catch (err) {
        statusBox.innerHTML = `<div class="alert alert-danger mt-2">${err.message}</div>`;
        btn.disabled = false;
    }
});

function pollEstado(pagoId, box, wompiTransactionId) {
    let intentos = 0;
    const query = wompiTransactionId ? `?wompi_transaction_id=${encodeURIComponent(wompiTransactionId)}` : '';
    const interval = setInterval(async () => {
        intentos++;
        try {
            const res = await fetch(`/estudiante/pagos/${pagoId}/estado${query}`, { headers: { 'Accept': 'application/json' } });
            const data = await res.json();
            if (data.estado === 'aprobado') {
                clearInterval(interval);
                box.innerHTML = '<div class="alert alert-success mt-2"><i class="fas fa-check-circle"></i> ¡Pago aprobado!</div>';
                setTimeout(irAHistorial, 1500);
            } else if (['rechazado', 'anulado', 'error'].includes(data.estado)) {
                clearInterval(interval);
                box.innerHTML = '<div class="alert alert-danger mt-2">El pago no fue aprobado. Intenta nuevamente.</div>';
            } else if (intentos > 40) { // ~2 minutos
                clearInterval(interval);
                box.innerHTML = '<div class="alert alert-warning mt-2">Sigue pendiente. Revisa tu historial de pagos más tarde.</div>';
            }
        } catch (err) {
            clearInterval(interval);
            box.innerHTML = '<div class="alert alert-danger mt-2">No se pudo verificar el estado del pago. Revisa tu conexión.</div>';
        }
    }, 3000);
}

// -------- PSE / TARJETA: Widget de Wompi --------
async function abrirWidgetWompi(metodo, botonId, statusId) {
    const btn = document.getElementById(botonId);
    const statusBox = document.getElementById(statusId);
    btn.disabled = true;
    statusBox.innerHTML = '<div class="text-info"><i class="fas fa-spinner fa-spin"></i> Preparando el pago...</div>';

    try {
        const res = await fetch('<?php echo e(route('estudiante.pagos.wompi.iniciar')); ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' },
            body: JSON.stringify({ ...PAGO_BASE, metodo_pago: metodo })
        });
        const data = await res.json();
        if (!res.ok) throw new Error(data.message || 'Error al iniciar el pago.');

        if (typeof WidgetCheckout === 'undefined') {
            throw new Error('No se pudo cargar el widget de pagos de Wompi. Verifica tu conexión a internet o si un bloqueador de anuncios lo está impidiendo.');
        }

        const checkout = data.checkout;
        const widget = new WidgetCheckout({
            currency: checkout.currency,
            amountInCents: checkout.amount_in_cents,
            reference: checkout.reference,
            publicKey: checkout.public_key,
            signature: { integrity: checkout.signature },
            redirectUrl: checkout.redirect_url,
        });

        statusBox.innerHTML = '<div class="alert alert-info mt-2">Verificando el resultado de tu pago...</div>';
        widget.open(function (result) {
            // El widget solo confirma que el checkout terminó (no que el pago ya
            // esté conciliado en nuestra BD); el webhook de Wompi llega poco después
            // de forma asíncrona. Pasamos el id de transacción que ya nos dio el
            // widget para que /estado pueda consultar a Wompi sin depender de que
            // el webhook haya llegado primero.
            const wompiTransactionId = result?.transaction?.id ?? null;
            pollEstado(data.pago_id, statusBox, wompiTransactionId);
        });
    } catch (err) {
        statusBox.innerHTML = `<div class="alert alert-danger mt-2">${err.message}</div>`;
    } finally {
        btn.disabled = false;
    }
}

document.getElementById('btn-pse').addEventListener('click', () => abrirWidgetWompi('pse', 'btn-pse', 'pse-status'));
document.getElementById('btn-tarjeta').addEventListener('click', () => abrirWidgetWompi('tarjeta', 'btn-tarjeta', 'tarjeta-status'));
<?php endif; ?>

// -------- PAYPAL --------
<?php if($paypalClientId): ?>
window.addEventListener('load', function () {
    if (typeof paypal === 'undefined') return;
    paypal.Buttons({
        createOrder: async function () {
            const res = await fetch('<?php echo e(route('estudiante.pagos.paypal.crear-orden')); ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' },
                body: JSON.stringify({
                    curso_id: PAGO_BASE.curso_id,
                    mensualidad_id: PAGO_BASE.mensualidad_id,
                    concepto: PAGO_BASE.concepto,
                    // PayPal opera en USD; ajusta esta conversión según tu tasa real.
                    monto: PAGO_BASE.monto,
                })
            });
            const data = await res.json();
            window.__pagoIdPaypal = data.pago_id;
            return data.order_id;
        },
        onApprove: async function (data) {
            const res = await fetch(`/estudiante/pagos/paypal/${window.__pagoIdPaypal}/capturar`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' },
            });
            const result = await res.json();
            if (result.estado === 'aprobado') {
                irAHistorial();
            } else {
                alert('El pago no pudo completarse.');
            }
        }
    }).render('#paypal-button-container');
});
<?php endif; ?>
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('adminlte::page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\www\LMSpayment\resources\views/estudiante/pagos/seleccionar.blade.php ENDPATH**/ ?>