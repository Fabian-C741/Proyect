@extends('layouts.app')

@section('title', 'Pago - TiendaOnline')

@section('content')
    <div class="container">
        <div class="payment-page">
            <div class="payment-card">
                <div class="payment-header">
                    <h1 class="payment-title">Completa tu Pago</h1>
                    <p class="payment-order">Orden: <strong>{{ $order->order_number }}</strong></p>
                </div>

                <div class="payment-summary">
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span>${{ number_format($order->subtotal, 2) }}</span>
                    </div>
                    <div class="summary-row">
                        <span>Envío</span>
                        <span>${{ number_format($order->shipping_cost, 2) }}</span>
                    </div>
                    <div class="summary-row summary-total">
                        <span>Total a Pagar</span>
                        <span>${{ number_format($order->total, 2) }}</span>
                    </div>
                </div>

                <form action="{{ route('checkout.process', $order) }}" method="POST">
                    @csrf

                    <h3 class="payment-subtitle">Selecciona método de pago</h3>

                    <div class="payment-methods">
                        <label class="payment-method">
                            <input type="radio" name="payment_method" value="mercadopago" checked>
                            <div class="method-content">
                                <span class="method-icon">💳</span>
                                <div class="method-info">
                                    <span class="method-name">MercadoPago</span>
                                    <span class="method-desc">Tarjeta de crédito/débito</span>
                                </div>
                            </div>
                        </label>

                        <label class="payment-method">
                            <input type="radio" name="payment_method" value="transfer">
                            <div class="method-content">
                                <span class="method-icon">🏦</span>
                                <div class="method-info">
                                    <span class="method-name">Transferencia</span>
                                    <span class="method-desc">Transferencia bancaria</span>
                                </div>
                            </div>
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg btn-block">
                        Pagar ${{ number_format($order->total, 2) }}
                    </button>
                </form>

                <p class="payment-secure">
                    🔒 Pago 100% seguro
                </p>
            </div>
        </div>
    </div>
@endsection