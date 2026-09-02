@extends('layouts.app')

@section('title', 'Inicio - TiendaOnline')

@section('content')
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1 class="hero-title">Bienvenido a <span class="hero-highlight">TiendaOnline</span></h1>
            <p class="hero-subtitle">Descubre los mejores productos con envío a todo el país y precios que no podrás creer</p>
            <div class="hero-cta">
                <a href="{{ route('shop.index') }}" class="btn btn-primary btn-lg">Explorar Productos</a>
                <a href="{{ route('shop.index') }}?sort=price_low" class="btn btn-outline btn-lg">Ofertas</a>
            </div>
        </div>
        <div class="hero-decoration"></div>
    </section>

    <!-- Categories Section -->
    @if($categories->count() > 0)
        <section class="section">
            <div class="container">
                <h2 class="section-title">Categorías</h2>
                <div class="categories-grid">
                    @foreach($categories as $category)
                        <a href="{{ route('shop.category', $category->slug) }}" class="category-card">
                            <div class="category-icon">📦</div>
                            <h3 class="category-name">{{ $category->name }}</h3>
                            <span class="category-count">{{ $category->active_products_count }} productos</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Featured Products -->
    @if($featuredProducts->count() > 0)
        <section class="section section-alt">
            <div class="container">
                <h2 class="section-title">Productos Destacados</h2>
                <div class="products-grid">
                    @foreach($featuredProducts as $product)
                        @include('components.product-card', ['product' => $product])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Latest Products -->
    @if($latestProducts->count() > 0)
        <section class="section">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">Novedades</h2>
                    <a href="{{ route('shop.index') }}" class="btn btn-outline">Ver Todo</a>
                </div>
                <div class="products-grid">
                    @foreach($latestProducts as $product)
                        @include('components.product-card', ['product' => $product])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Features Section -->
    <section class="section section-features">
        <div class="container">
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">🚚</div>
                    <h3 class="feature-title">Envío Rápido</h3>
                    <p class="feature-text">Entrega a todo el país</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🔒</div>
                    <h3 class="feature-title">Pago Seguro</h3>
                    <p class="feature-text">Múltiples métodos de pago</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">💬</div>
                    <h3 class="feature-title">Soporte 24/7</h3>
                    <p class="feature-text">Atención personalizada</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">↩️</div>
                    <h3 class="feature-title">Devoluciones</h3>
                    <p class="feature-text">30 días de garantía</p>
                </div>
            </div>
        </div>
    </section>
@endsection