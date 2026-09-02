@extends('layouts.admin')

@section('title', 'Gestión de Pedidos')

@section('content')
    <!-- Status Tabs -->
    <div class="status-tabs mb-4">
        <a href="{{ route('admin.orders.index') }}" class="tab-item {{ !request('status') ? 'active' : '' }}">
            Todos <span class="tab-count">{{ $statusCounts['all'] }}</span>
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}"
            class="tab-item {{ request('status') == 'pending' ? 'active' : '' }}">
            Pendientes <span class="tab-count">{{ $statusCounts['pending'] }}</span>
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'paid']) }}"
            class="tab-item {{ request('status') == 'paid' ? 'active' : '' }}">
            Pagados <span class="tab-count">{{ $statusCounts['paid'] }}</span>
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'shipped']) }}"
            class="tab-item {{ request('status') == 'shipped' ? 'active' : '' }}">
            Enviados <span class="tab-count">{{ $statusCounts['shipped'] }}</span>
        </a>
    </div>

    <!-- Search and Filter -->
    <div class="admin-actions mb-4">
        <form action="{{ route('admin.orders.index') }}" method="GET" class="admin-filter-form">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Orden o cliente..."
                class="form-input">
            <button type="submit" class="btn btn-outline">Buscar</button>
        </form>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Orden</th>
                        <th>Fecha</th>
                        <th>Cliente</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td><strong>{{ $order->order_number }}</strong></td>
                            <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <div>{{ $order->user->name }}</div>
                                <small class="text-muted">{{ $order->user->email }}</small>
                            </td>
                            <td>${{ number_format($order->total, 2) }}</td>
                            <td>
                                <span class="badge badge-{{ $order->status_color }}">
                                    {{ $order->status_label }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn-icon" title="Ver Detalles">👁️</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">No se encontraron pedidos.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $orders->links() }}
    </div>

    <style>
        .status-tabs {
            display: flex;
            gap: 1rem;
            border-bottom: 2px solid var(--border);
            padding-bottom: 1rem;
        }

        .tab-item {
            color: var(--text-muted);
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .tab-item.active {
            background-color: var(--primary-light);
            color: var(--primary);
        }

        .tab-count {
            background: rgba(0, 0, 0, 0.1);
            padding: 0.125rem 0.375rem;
            border-radius: 999px;
            font-size: 0.75rem;
        }
    </style>
@endsection