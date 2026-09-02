@extends('layouts.admin')

@section('title', 'Pedido ' . $order->order_number)

@section('content')
    <div class="order-detail-admin">
        <div class="admin-header-actions mb-4">
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline">← Volver</a>
        </div>

        <div class="admin-grid-two">
            <!-- Order Info -->
            <div class="card">
                <div class="card-header">
                    <h3>Detalles de la Orden</h3>
                    <span class="badge badge-{{ $order->status_color }} status-large">
                        {{ $order->status_label }}
                    </span>
                </div>
                <div class="card-body">
                    <div class="admin-order-items">
                        @foreach($order->items as $item)
                            <div class="order-item-row">
                                <div class="item-info">
                                    <strong>{{ $item->product_name }}</strong>
                                    <span>{{ $item->quantity }} × ${{ number_format($item->price, 2) }}</span>
                                </div>
                                <span class="item-subtotal">${{ number_format($item->subtotal, 2) }}</span>
                            </div>
                        @endforeach
                    </div>

                    <hr class="my-4">

                    <div class="totals-area">
                        <div class="total-line">
                            <span>Subtotal</span>
                            <span>${{ number_format($order->subtotal, 2) }}</span>
                        </div>
                        <div class="total-line">
                            <span>Envío</span>
                            <span>${{ number_format($order->shipping_cost, 2) }}</span>
                        </div>
                        <div class="total-line total-final">
                            <span>Total</span>
                            <span>${{ number_format($order->total, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Customer & Management -->
            <div class="admin-sidebar-cards">
                <div class="card mb-4">
                    <div class="card-header">
                        <h3>Cliente y Envío</h3>
                    </div>
                    <div class="card-body">
                        <p><strong>Nombre:</strong> {{ $order->shipping_name }}</p>
                        <p><strong>Email:</strong> {{ $order->user->email }}</p>
                        <p><strong>Teléfono:</strong> {{ $order->shipping_phone }}</p>
                        <hr class="my-3">
                        <p><strong>Dirección:</strong></p>
                        <p>{{ $order->shipping_address }}</p>
                        <p>{{ $order->shipping_city }}, {{ $order->shipping_state }} ({{ $order->shipping_zip }})</p>
                        @if($order->notes)
                            <div class="mt-3 p-3 bg-light rounded">
                                <small><strong>Notas:</strong> {{ $order->notes }}</small>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3>Gestionar Estado</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <div class="form-group mb-3">
                                <label>Cambiar estado a:</label>
                                <select name="status" class="form-input mt-1">
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pendiente
                                    </option>
                                    <option value="paid" {{ $order->status == 'paid' ? 'selected' : '' }}>Pagado</option>
                                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>
                                        Procesando</option>
                                    <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Enviado
                                    </option>
                                    <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Entregado
                                    </option>
                                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelado
                                    </option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">Actualizar Estado</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .order-item-row {
            display: flex;
            justify-content: space-between;
            padding: 0.75rem 0;
            border-bottom: 1px solid var(--border);
        }

        .item-info {
            display: flex;
            flex-direction: column;
        }

        .total-line {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
        }

        .total-final {
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--primary);
            margin-top: 1rem;
        }

        .my-4 {
            margin: 1.5rem 0;
        }

        .bg-light {
            background-color: #f8fafc;
        }

        .rounded {
            border-radius: 0.5rem;
        }
    </style>
@endsection