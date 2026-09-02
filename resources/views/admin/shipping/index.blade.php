@extends('layouts.admin')

@section('title', 'Zonas de Envío')

@section('content')
    <div class="admin-actions mb-4">
        <div class="filters"></div>
        <a href="{{ route('admin.shipping.create') }}" class="btn btn-primary">
            + Nueva Zona
        </a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Provincias</th>
                        <th>Tarifa base</th>
                        <th>Precio / kg</th>
                        <th>Plazo</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($zones as $zone)
                        <tr>
                            <td><strong>{{ $zone->name }}</strong></td>
                            <td>
                                @if($zone->states)
                                    {{ $zone->states }}
                                @else
                                    <span class="text-muted">Todo el país</span>
                                @endif
                            </td>
                            <td>${{ number_format($zone->base_price, 2) }}</td>
                            <td>${{ number_format($zone->price_per_kg, 2) }}</td>
                            <td>{{ $zone->deliveryEstimate() }}</td>
                            <td>
                                <span class="badge {{ $zone->active ? 'badge-green' : 'badge-red' }}">
                                    {{ $zone->active ? 'Activa' : 'Inactiva' }}
                                </span>
                            </td>
                            <td>
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.shipping.edit', $zone) }}" class="btn-icon"
                                        title="Editar">✏️</a>
                                    <form action="{{ route('admin.shipping.destroy', $zone) }}" method="POST"
                                        onsubmit="return confirm('¿Eliminar zona de envío?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-icon text-danger">🗑️</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">No hay zonas de envío configuradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $zones->links() }}
    </div>

    <style>
        .admin-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .btn-icon {
            font-size: 1.25rem;
            padding: 0.25rem;
        }

        .flex {
            display: flex;
        }

        .gap-2 {
            gap: 0.5rem;
        }

        .text-danger {
            color: #ef4444;
        }

        .text-muted {
            color: var(--text-muted);
        }

        .badge {
            padding: 0.25rem 0.5rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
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