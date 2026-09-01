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

            <!-- Enlace directo o formulario hacia la pasarela de Wompi -->
            <div class="my-4">
                <form action="https://checkout.wompi.co/p/" method="GET" target="_blank">
                    <input type="hidden" name="public-key" value="{{ config('services.wompi.public_key') }}">
                    <input type="hidden" name="currency" value="COP">
                    <input type="hidden" name="amount-in-cents" value="5000000">
                    <input type="hidden" name="reference" value="TEST_REF_{{ time() }}">
                    <input type="hidden" name="redirect-url" value="{{ url('/gracias') }}">

                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="fas fa-credit-card"></i> Pagar con Wompi ($50.000 COP)
                    </button>
                </form>
            </div>
        </div>
    </div>
@stop