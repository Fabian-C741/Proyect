@extends('layouts.app')

@section('title', 'Tienda - TiendaOnline')

@section('content')
    <div class="container">
        <div class="shop-header">
            <h1 class="page-title">
                @if(isset($category))
                    {{ $category->name }}
                @else
                    Tienda
                @endif
            </h1>

            <!-- Search Form -->
            <form action="{{ route('shop.index') }}" method="GET" class="search-form">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar productos..."
                    class="search-input">
                <button type="submit" class="search-btn">🔍</button>
            </form>
        </div>

        <div class="shop-layout">
            <!-- Sidebar -->
            <aside class="shop-sidebar">
                <div class="sidebar-section">
                    <h3 class="sidebar-title">Categorías</h3>
                    <ul class="category-list">
                        <li>
                            <a href="{{ route('shop.index') }}"
                                class="{{ !request('category') && !isset($category) ? 'active' : '' }}">
                                Todas las categorías
                            </a>
                        </li>
                        @foreach($categories as $cat)
                            <li>
                                <a href="{{ route('shop.category', $cat->slug) }}"
                                    class="{{ (isset($category) && $category->id == $cat->id) || request('category') == $cat->slug ? 'active' : '' }}">
                                    {{ $cat->name }}
                                    <span class="category-count">({{ $cat->active_products_count }})</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="sidebar-section">
                    <h3 class="sidebar-title">Precio</h3>
                    <form action="{{ route('shop.index') }}" method="GET" class="price-filter-form">
                        @if(request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        @if(request('search'))
                            <input type="hidden" name="search" value="{{ request('search') }}">
                        @endif
                        <div class="price-inputs">
                            <input type="number" name="min_price" placeholder="Min" class="form-input"
                                value="{{ request('min_price') }}" min="0" step="0.01">
                            <span class="price-sep">–</span>
                            <input type="number" name="max_price" placeholder="Max" class="form-input"
                                value="{{ request('max_price') }}" min="0" step="0.01">
                        </div>
                        <button type="submit" class="btn btn-outline btn-block btn-sm">Aplicar</button>
                    </form>
                </div>

                <div class="sidebar-section">
                    <h3 class="sidebar-title">Ordenar por</h3>
                    <select onchange="window.location.href=this.value" class="sort-select">
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'latest']) }}" {{ request('sort', 'latest') == 'latest' ? 'selected' : '' }}>
                            Más recientes
                        </option>
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_low']) }}" {{ request('sort') == 'price_low' ? 'selected' : '' }}>
                            Precio: menor a mayor
                        </option>
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_high']) }}" {{ request('sort') == 'price_high' ? 'selected' : '' }}>
                            Precio: mayor a menor
                        </option>
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'name']) }}" {{ request('sort') == 'name' ? 'selected' : '' }}>
                            Nombre A-Z
                        </option>
                    </select>
                </div>
            </aside>

            <!-- Products Grid -->
            <div class="shop-content">
                @if($products->count() > 0)
                    <div class="products-grid">
                        @foreach($products as $product)
                            @include('components.product-card', ['product' => $product])
                        @endforeach
                    </div>

                    <div class="pagination-wrapper">
                        {{ $products->links() }}
                    </div>
                @else
                    <div class="empty-state">
                        <div class="empty-icon">🔍</div>
                        <h2>No se encontraron productos</h2>
                        <p>Intenta con otros términos de búsqueda o categoría.</p>
                        <a href="{{ route('shop.index') }}" class="btn btn-primary">Ver todos los productos</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection