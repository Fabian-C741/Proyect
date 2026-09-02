@extends('layouts.admin')

@section('title', 'Editar Producto')

@section('content')
    <div class="admin-card">
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @if($errors->any())
                <div class="form-error">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="form-row">
                <div class="form-group">
                    <label for="name" class="form-label">Nombre *</label>
                    <input type="text" name="name" id="name" class="form-input"
                        value="{{ old('name', $product->name) }}" required>
                </div>
                <div class="form-group">
                    <label for="category_id" class="form-label">Categoría *</label>
                    <select name="category_id" id="category_id" class="form-input" required>
                        <option value="">Selecciona una categoría</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="description" class="form-label">Descripción</label>
                <textarea name="description" id="description" class="form-input" rows="4">{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="price" class="form-label">Precio (AR$) *</label>
                    <input type="number" name="price" id="price" class="form-input"
                        value="{{ old('price', $product->price) }}" step="0.01" min="0" required>
                </div>
                <div class="form-group">
                    <label for="compare_price" class="form-label">Precio anterior (tachado)</label>
                    <input type="number" name="compare_price" id="compare_price" class="form-input"
                        value="{{ old('compare_price', $product->compare_price) }}" step="0.01" min="0">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="stock" class="form-label">Stock *</label>
                    <input type="number" name="stock" id="stock" class="form-input"
                        value="{{ old('stock', $product->stock) }}" min="0" step="1" required>
                </div>
                <div class="form-group">
                    <label for="low_stock_threshold" class="form-label">Alerta stock bajo</label>
                    <input type="number" name="low_stock_threshold" id="low_stock_threshold" class="form-input"
                        value="{{ old('low_stock_threshold', $product->low_stock_threshold) }}" min="0" step="1">
                </div>
                <div class="form-group">
                    <label for="weight" class="form-label">Peso (kg)</label>
                    <input type="number" name="weight" id="weight" class="form-input"
                        value="{{ old('weight', $product->weight) }}" step="0.01" min="0">
                </div>
            </div>

            <div class="form-group">
                <label for="image" class="form-label">Imagen principal</label>
                @if($product->image)
                    <div class="current-image">
                        <img src="{{ asset('storage/' . $product->image) }}" alt="Imagen actual" width="120" style="border-radius: 6px;">
                    </div>
                @endif
                <input type="file" name="image" id="image" class="form-input" accept="image/*">
            </div>

            <div class="form-row form-checks">
                <div class="form-group form-check">
                    <label class="checkbox-label">
                        <input type="checkbox" name="featured" value="1"
                            {{ $product->featured ? 'checked' : '' }}>
                        <span>Destacado</span>
                    </label>
                </div>
                <div class="form-group form-check">
                    <label class="checkbox-label">
                        <input type="checkbox" name="active" value="1"
                            {{ $product->active ? 'checked' : '' }}>
                        <span>Activo</span>
                    </label>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Actualizar Producto</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline">Cancelar</a>
            </div>
        </form>
    </div>

    <style>
        .admin-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 2rem;
            max-width: 860px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            margin-bottom: 1.25rem;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.875rem;
        }

        .form-check {
            flex-direction: row;
            align-items: center;
        }

        .form-checks {
            max-width: 400px;
        }

        .checkbox-label {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
        }

        .current-image {
            margin-bottom: 0.5rem;
        }

        .form-actions {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .form-error {
            background-color: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
            border-radius: var(--radius);
            padding: 0.875rem 1rem;
            margin-bottom: 1.5rem;
        }

        .form-error ul {
            margin: 0;
            padding-left: 1.25rem;
            list-style: disc;
        }
    </style>
@endsection