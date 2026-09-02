@extends('layouts.admin')

@section('title', 'Editar Zona de Envío')

@section('content')
    <div class="admin-card">
        <form action="{{ route('admin.shipping.update', $zone) }}" method="POST">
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

            <div class="form-group">
                <label for="name" class="form-label">Nombre *</label>
                <input type="text" name="name" id="name" class="form-input"
                    value="{{ old('name', $zone->name) }}" required>
            </div>

            <div class="form-group">
                <label for="states" class="form-label">Provincias (separadas por coma)</label>
                <input type="text" name="states" id="states" class="form-input"
                    value="{{ old('states', $zone->states) }}" placeholder="Ej: CABA,Buenos Aires,Córdoba">
                <small class="form-hint">Si se deja vacío, se aplica a todo el país.</small>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="base_price" class="form-label">Tarifa base (AR$) *</label>
                    <input type="number" name="base_price" id="base_price" class="form-input"
                        value="{{ old('base_price', $zone->base_price) }}" step="0.01" min="0" required>
                </div>
                <div class="form-group">
                    <label for="price_per_kg" class="form-label">Precio por kg (AR$)</label>
                    <input type="number" name="price_per_kg" id="price_per_kg" class="form-input"
                        value="{{ old('price_per_kg', $zone->price_per_kg) }}" step="0.01" min="0">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="min_days" class="form-label">Días mínimos *</label>
                    <input type="number" name="min_days" id="min_days" class="form-input"
                        value="{{ old('min_days', $zone->min_days) }}" min="1" step="1" required>
                </div>
                <div class="form-group">
                    <label for="max_days" class="form-label">Días máximos *</label>
                    <input type="number" name="max_days" id="max_days" class="form-input"
                        value="{{ old('max_days', $zone->max_days) }}" min="1" step="1" required>
                </div>
            </div>

            <div class="form-group form-check">
                <label class="checkbox-label">
                    <input type="checkbox" name="active" value="1"
                        {{ $zone->active ? 'checked' : '' }}>
                    <span>Activa</span>
                </label>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Actualizar Zona</button>
                <a href="{{ route('admin.shipping.index') }}" class="btn btn-outline">Cancelar</a>
            </div>
        </form>
    </div>

    <style>
        .admin-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 2rem;
            max-width: 720px;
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

        .form-hint {
            font-size: 0.75rem;
            color: var(--text-muted);
        }

        .form-check {
            flex-direction: row;
            align-items: center;
        }

        .checkbox-label {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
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