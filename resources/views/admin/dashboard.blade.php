@extends('layouts.admin')

@section('title', 'Panel de Control')

@section('content')
    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon stat-icon-revenue">💰</div>
            <div class="stat-info">
                <span class="stat-label">Ventas Totales</span>
                <div class="stat-value">${{ number_format($stats['total_revenue'], 2) }}</div>
                <span class="stat-hint">{{ $stats['total_orders'] }} pedidos</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-icon-pending">📋</div>
            <div class="stat-info">
                <span class="stat-label">Pedidos Pendientes</span>
                <div class="stat-value {{ $stats['pending_orders'] > 0 ? 'text-warning' : '' }}">{{ $stats['pending_orders'] }}</div>
                <span class="stat-hint">de {{ $stats['total_orders'] }} totales</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-icon-products">📦</div>
            <div class="stat-info">
                <span class="stat-label">Total Productos</span>
                <div class="stat-value">{{ $stats['total_products'] }}</div>
                <span class="stat-hint">{{ $stats['total_categories'] }} categorías</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-icon-stock">⚠️</div>
            <div class="stat-info">
                <span class="stat-label">Stock Bajo</span>
                <div class="stat-value {{ $stats['low_stock_products'] > 0 ? 'text-danger' : '' }}">{{ $stats['low_stock_products'] }}</div>
                <span class="stat-hint">{{ $stats['out_of_stock'] }} agotados</span>
            </div>
        </div>
    </div>

    <div class="admin-grid">
        <!-- Recent Orders -->
        <div class="card">
            <div class="card-header">
                <div class="card-header-title">
                    <span class="card-header-icon">📝</span>
                    <h3>Pedidos Recientes</h3>
                </div>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-outline btn-sm">Ver Todos</a>
            </div>
            <div class="card-body">
                @if($recentOrders->count() > 0)
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Orden</th>
                                    <th>Cliente</th>
                                    <th>Fecha</th>
                                    <th>Total</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentOrders as $order)
                                    <tr>
                                        <td>
                                            <a href="{{ route('admin.orders.show', $order) }}" class="order-link">{{ $order->order_number }}</a>
                                        </td>
                                        <td class="order-customer">{{ $order->user->name }}</td>
                                        <td class="order-date">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                        <td class="order-total">${{ number_format($order->total, 2) }}</td>
                                        <td><span class="badge badge-{{ $order->status_color }}">{{ $order->status_label }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty-state">
                        <span class="empty-icon">🗒️</span>
                        <p>Aún no hay pedidos.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Top Products -->
        <div class="card">
            <div class="card-header">
                <div class="card-header-title">
                    <span class="card-header-icon">🏆</span>
                    <h3>Productos Más Vendidos</h3>
                </div>
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline btn-sm">Ver Todos</a>
            </div>
            <div class="card-body">
                @forelse($topProducts as $index => $product)
                    <div class="top-product-item">
                        <span class="top-rank">{{ $index + 1 }}</span>
                        <div class="top-thumb">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="">
                            @else
                                <span>📦</span>
                            @endif
                        </div>
                        <div class="product-mini-info">
                            <strong>{{ $product->name }}</strong>
                            <span>{{ $product->category->name ?? 'Sin categoría' }}</span>
                        </div>
                        <div class="top-sales">
                            <strong>{{ $product->total_sold }}</strong>
                            <span>${{ number_format($product->total_revenue, 2) }} en ventas</span>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <span class="empty-icon">🏆</span>
                        <p>Aún no hay ventas registradas.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Low stock alert -->
    @if($lowStockProducts->count() > 0)
        <div class="card">
            <div class="card-header">
                <div class="card-header-title">
                    <span class="card-header-icon">🚨</span>
                    <h3>Stock Bajo / Agotados</h3>
                </div>
                <a href="{{ route('admin.products.index', ['status' => 'low_stock']) }}" class="btn btn-outline btn-sm">Ver Todos</a>
            </div>
            <div class="card-body">
                <div class="low-stock-grid">
                    @foreach($lowStockProducts as $product)
                        <div class="low-stock-item">
                            <div class="low-stock-name">
                                <strong>{{ $product->name }}</strong>
                                <span>{{ $product->category->name ?? 'Sin categoría' }}</span>
                            </div>
                            <span class="stock-status {{ $product->stock === 0 ? 'stock-out' : 'stock-low' }}">
                                {{ $product->stock === 0 ? 'Agotado' : $product->stock . ' restantes' }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
@endsection