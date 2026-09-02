@extends('layouts.app')

@section('title', 'Pedido ' . $order->order_number . ' - TiendaOnline')

@section('content')
    <div class="container">
        <nav class="breadcrumb">
            <a href="{{ route('orders.index') }}">Mis Pedidos</a>
            <span>/</span>
            <span class="current">{{ $order->order_number }}</span>
        </nav>

        <div class="order-detail">
            <div class="order-detail-header">
                <div>
                    <h1 class="page-title">Pedido {{ $order->order_number }}</h1>
                    <p class="order-date">Realizado el {{ $order->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <span class="order-status status-{{ $order->status_color }} status-large">
                    {{ $order->status_label }}
                </span>
            </div>

            <div class="order-detail-grid">
                <!-- Order Items -->
                <div class="order-section">
                    <h3 class="section-subtitle">Productos</h3>
                    <div class="order-items-list">
                        @foreach($order->items as $item)
                            <div class="order-item">
                                <div class="order-item-info">
                                    <span class="item-name">{{ $item->product_name }}</span>
                                    <span class="item-qty">× {{ $item->quantity }}</span>
                                </div>
                                <span class="item-price">${{ number_format($item->subtotal, 2) }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="order-totals">
                        <div class="total-row">
                            <span>Subtotal</span>
                            <span>${{ number_format($order->subtotal, 2) }}</span>
                        </div>
                        <div class="total-row">
                            <span>Envío</span>
                            <span>${{ number_format($order->shipping_cost, 2) }}</span>
                        </div>
                        <div class="total-row total-final">
                            <span>Total</span>
                            <span>${{ number_format($order->total, 2) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Shipping Info -->
                <div class="order-section">
                    <h3 class="section-subtitle">Dirección de Envío</h3>
                    <div class="address-card">
                        <p><strong>{{ $order->shipping_name }}</strong></p>
                        <p>{{ $order->shipping_address }}</p>
                        <p>{{ $order->shipping_city }}, {{ $order->shipping_state }}</p>
                        <p>CP: {{ $order->shipping_zip }}</p>
                        <p>📞 {{ $order->shipping_phone }}</p>
                    </div>

                    @if($order->notes)
                        <h3 class="section-subtitle mt-3">Notas</h3>
                        <p class="order-notes">{{ $order->notes }}</p>
                    @endif

                    @if($order->canBeCancelled())
                        <form action="{{ route('orders.cancel', $order) }}" method="POST" class="mt-3">
                            @csrf
                            <button type="submit" class="btn btn-outline text-danger"
                                onclick="return confirm('¿Estás seguro de cancelar este pedido?')">
                                Cancelar Pedido
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection