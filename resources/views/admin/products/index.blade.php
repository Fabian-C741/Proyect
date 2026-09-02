@extends('layouts.admin')

@section('title', 'Gestión de Productos')

@section('content')
    <div class="admin-actions mb-4">
        <div class="filters">
            <form action="{{ route('admin.products.index') }}" method="GET" class="admin-filter-form">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar productos..."
                    class="form-input">
                <select name="status" class="form-input">
                    <option value="">Todos los estados</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Activos</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactivos</option>
                    <option value="low_stock" {{ request('status') == 'low_stock' ? 'selected' : '' }}>Stock Bajo</option>
                </select>
                <button type="submit" class="btn btn-outline">Filtrar</button>
            </form>
        </div>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
            + Nuevo Producto
        </a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Imagen</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" width="50" style="border-radius: 4px;">
                                @else
                                    <div
                                        style="width: 50px; height: 50px; background: #eee; border-radius: 4px; display: flex; align-items: center; justify-content: center;">
                                        📷</div>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $product->name }}</strong>
                                @if($product->featured)
                                    <span class="badge badge-blue">Destacado</span>
                                @endif
                            </td>
                            <td>{{ $product->category->name ?? 'Sin categoría' }}</td>
                            <td>${{ number_format($product->price, 2) }}</td>
                            <td>
                                <span
                                    class="{{ $product->stock <= $product->low_stock_threshold ? 'text-danger font-bold' : '' }}">
                                    {{ $product->stock }}
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $product->active ? 'badge-green' : 'badge-red' }}">
                                    {{ $product->active ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td>
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="btn-icon"
                                        title="Editar">✏️</a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                        onsubmit="return confirm('¿Eliminar producto?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-icon text-danger">🗑️</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">No hay productos encontrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $products->links() }}
    </div>

    <style>
        .admin-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .admin-filter-form {
            display: flex;
            gap: 0.5rem;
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

        .font-bold {
            font-weight: 700;
        }
    </style>
@endsection