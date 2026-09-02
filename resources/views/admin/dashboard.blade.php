@extends('layouts.admin')

@section('title', 'Panel de Control')

@section('content')
    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <span class="stat-label">Ventas Totales</span>
            <div class="stat-value">${{ number_format($stats['total_revenue'], 2) }}</div>
        </div>
        <div class="stat-card">
            <span class="stat-label">Pedidos Pendientes</span>
            <div class="stat-value">{{ $stats['pending_orders'] }}</div>
        </div>
        <div class="stat-card">
            <span class="stat-label">Total Productos</span>
            <div class="stat-value">{{ $stats['total_products'] }}</div>
        </div>
        <div class="stat-card">
            <span class="stat-label">Stock Bajo</span>
            <div class="stat-value {{ $stats['low_stock_products'] > 0 ? 'text-danger' : '' }}">
                {{ $stats['low_stock_products'] }}
            </div>
        </div>
    </div>

    <div class="admin-grid-two">
        <!-- Recent Orders -->
        <div class="card">
            <div class="card-header">
                <h3>Pedidos Recientes</h3>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-outline btn-sm">Ver Todos</a>
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Orden</th>
                            <th>Cliente</th>
                            <th>Total</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrders as $order)
                            <tr>
                                <td>{{ $order->order_number }}</td>
                                <td>{{ $order->user->name }}</td>
                                <td>${{ number_format($order->total, 2) }}</td>
                                <td>
                                    <span class="badge badge-{{ $order->status_color }}">
                                        {{ $order->status_label }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Top Products -->
        <div class="card">
            <div class="card-header">
                <h3>Productos Más Vendidos</h3>
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline btn-sm">Ver Todos</a>
            </div>
            <div class="card-body">
                @foreach($topProducts as $product)
                    <div class="top-product-item">
                        <div class="product-mini-info">
                            <strong>{{ $product->name }}</strong>
                            <span>{{ $product->category->name }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <style>
        .admin-grid-two {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        .card {
            background: white;
            border-radius: var(--radius);
            border: 1px solid var(--border);
            overflow: hidden;
        }

        .card-header {
            padding: 1.5rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-body {
            padding: 1.5rem;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th,
        .table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }

        .badge {
            padding: 0.25rem 0.5rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-yellow {
            background-color: #fef3c7;
            color: #92400e;
        }

        .badge-blue {
            background-color: #dbeafe;
            color: #1e40af;
        }

        .badge-green {
            background-color: #dcfce7;
            color: #166534;
        }

        .badge-red {
            background-color: #fee2e2;
            color: #991b1b;
        }
    </style>
@endsection