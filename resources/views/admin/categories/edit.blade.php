@extends('layouts.admin')

@section('title', 'Editar Categoría')

@section('content')
    <div class="admin-card">
        <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data">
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
                    value="{{ old('name', $category->name) }}" required>
            </div>

            <div class="form-group">
                <label for="description" class="form-label">Descripción</label>
                <textarea name="description" id="description" class="form-input" rows="3">{{ old('description', $category->description) }}</textarea>
            </div>

            <div class="form-group">
                <label for="image" class="form-label">Imagen</label>
                @if($category->image)
                    <div class="current-image">
                        <img src="{{ asset('storage/' . $category->image) }}" alt="Imagen actual" width="120" style="border-radius: 6px;">
                    </div>
                @endif
                <input type="file" name="image" id="image" class="form-input" accept="image/*">
            </div>

            <div class="form-group form-check">
                <label class="checkbox-label">
                    <input type="checkbox" name="active" value="1"
                        {{ $category->active ? 'checked' : '' }}>
                    <span>Activa</span>
                </label>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Actualizar Categoría</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline">Cancelar</a>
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