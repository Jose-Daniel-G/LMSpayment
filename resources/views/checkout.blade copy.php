@extends('adminlte::page')

@section('title', 'Checkout - JDsoft')

@section('content_header')
    <h1>Pasarela de Pagos</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body text-center">
            <h3>Finalizar Compra</h3>
            <p class="text-muted">Producto de Prueba / Software</p>

            <hr>

            <!-- Botón de pago -->
            <div class="my-4">
                <button type="button" id="btn-pagar" class="btn btn-success btn-lg">
                    <i class="fas fa-credit-card"></i> Pagar con Wompi ($50.000 COP)
                </button>
            </div>
        </div>
    </div>

    <!-- Script de Wompi cargado de forma directa -->
    <script src="https://checkout.wompi.co/widget.js"></script>
    <script>
        document.getElementById('btn-pagar').addEventListener('click', function () {
            var checkout = new WidgetCheckout({
                currency: 'COP',
                amountInCents: 5000000,
                reference: 'TEST_REF_' + Date.now(),
                publicKey: '{{ config('services.wompi.public_key') }}',
                redirectUrl: '{{ url('/gracias') }}'
            });

            checkout.open(function (result) {
                var transaction = result.transaction;
                console.log('ID de transacción:', transaction.id);
                console.log('Estado:', transaction.status);
            });
        });
    </script>
@stop