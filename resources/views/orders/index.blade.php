@extends('layouts.app')

@section('title', 'Mis Pedidos - TiendaOnline')

@section('content')
    <div class="container">
        <h1 class="page-title">Mis Pedidos</h1>

        @if($orders->count() > 0)
            <div class="orders-list">
                @foreach($orders as $order)
                    <div class="order-card">
                        <div class="order-header">
                            <div class="order-info">
                                <span class="order-number">{{ $order->order_number }}</span>
                                <span class="order-date">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                            </div>
                            <span class="order-status status-{{ $order->status_color }}">
                                {{ $order->status_label }}
                            </span>
                        </div>

                        <div class="order-items-preview">
                            @foreach($order->items->take(3) as $item)
                                <span class="item-preview">{{ $item->product_name }}</span>
                            @endforeach
                            @if($order->items->count() > 3)
                                <span class="item-preview">+{{ $order->items->count() - 3 }} más</span>
                            @endif
                        </div>

                        <div class="order-footer">
                            <span class="order-total">Total: ${{ number_format($order->total, 2) }}</span>
                            <a href="{{ route('orders.show', $order) }}" class="btn btn-outline btn-sm">Ver Detalles</a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="pagination-wrapper">
                {{ $orders->links() }}
            </div>
        @else
            <div class="empty-state">
                <div class="empty-icon">📦</div>
                <h2>No tienes pedidos aún</h2>
                <p>¡Comienza a comprar para ver tus pedidos aquí!</p>
                <a href="{{ route('shop.index') }}" class="btn btn-primary">Ver Productos</a>
            </div>
        @endif
    </div>
@endsection