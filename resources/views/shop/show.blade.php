@extends('layouts.app')

@section('title', $product->name . ' - TiendaOnline')

@section('content')
    <div class="container">
        <!-- Breadcrumb -->
        <nav class="breadcrumb">
            <a href="{{ route('home') }}">Inicio</a>
            <span>/</span>
            <a href="{{ route('shop.index') }}">Tienda</a>
            @if($product->category)
                <span>/</span>
                <a href="{{ route('shop.category', $product->category->slug) }}">{{ $product->category->name }}</a>
            @endif
            <span>/</span>
            <span class="current">{{ $product->name }}</span>
        </nav>

        <div class="product-detail">
            <!-- Product Image -->
            <div class="product-detail-image">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                @else
                    <div class="product-image-placeholder-large">📷</div>
                @endif

                @if($product->hasDiscount())
                    <span class="product-badge badge-sale">-{{ $product->discountPercentage() }}%</span>
                @endif
            </div>

            <!-- Product Info -->
            <div class="product-detail-info">
                <span class="product-category">{{ $product->category->name ?? 'Sin categoría' }}</span>
                <h1 class="product-detail-title">{{ $product->name }}</h1>

                <div class="product-detail-price">
                    @if($product->hasDiscount())
                        <span class="price-old">${{ number_format($product->compare_price, 2) }}</span>
                    @endif
                    <span class="price-current price-large">${{ number_format($product->price, 2) }}</span>
                </div>

                <!-- Stock Status -->
                <div class="stock-status">
                    @if($product->isInStock())
                        @if($product->isLowStock())
                            <span class="stock-low">⚠️ Últimas {{ $product->stock }} unidades</span>
                        @else
                            <span class="stock-available">✓ En stock ({{ $product->stock }} disponibles)</span>
                        @endif
                    @else
                        <span class="stock-out">✕ Agotado</span>
                    @endif
                </div>

                <!-- Description -->
                @if($product->description)
                    <div class="product-description">
                        <h3>Descripción</h3>
                        <p>{{ $product->description }}</p>
                    </div>
                @endif

                <!-- Add to Cart -->
                @if($product->isInStock())
                    <form action="{{ route('cart.add', $product) }}" method="POST" class="add-to-cart-form-detail">
                        @csrf
                        <div class="quantity-selector">
                            <label for="quantity">Cantidad:</label>
                            <div class="quantity-input">
                                <button type="button" onclick="decrementQty()">-</button>
                                <input type="number" name="quantity" id="quantity" value="1" min="1"
                                    max="{{ $product->stock }}">
                                <button type="button" onclick="incrementQty()">+</button>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg btn-block">
                            🛒 Agregar al Carrito
                        </button>
                    </form>
                @else
                    <button class="btn btn-disabled btn-lg btn-block" disabled>Producto Agotado</button>
                @endif

                <!-- Shipping Info -->
                <div class="shipping-info">
                    <div class="shipping-item">
                        <span class="shipping-icon">🚚</span>
                        <span>Envío a todo el país</span>
                    </div>
                    <div class="shipping-item">
                        <span class="shipping-icon">🔒</span>
                        <span>Compra segura</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        @if($relatedProducts->count() > 0)
            <section class="section related-products">
                <h2 class="section-title">Productos Relacionados</h2>
                <div class="products-grid">
                    @foreach($relatedProducts as $related)
                        @include('components.product-card', ['product' => $related])
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    @push('scripts')
        <script>
            function incrementQty() {
                const input = document.getElementById('quantity');
                const max = parseInt(input.max);
                const current = parseInt(input.value);
                if (current < max) input.value = current + 1;
            }

            function decrementQty() {
                const input = document.getElementById('quantity');
                const current = parseInt(input.value);
                if (current > 1) input.value = current - 1;
            }
        </script>
    @endpush
@endsection