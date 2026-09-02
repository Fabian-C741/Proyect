<article class="product-card">
    <a href="{{ route('shop.show', $product->slug) }}" class="product-image-link">
        @if($product->image)
            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="product-image">
        @else
            <div class="product-image-placeholder">📷</div>
        @endif

        @if($product->hasDiscount())
            <span class="product-badge badge-sale">-{{ $product->discountPercentage() }}%</span>
        @endif

        @if($product->featured)
            <span class="product-badge badge-featured">Destacado</span>
        @endif

        @if(!$product->isInStock())
            <span class="product-badge badge-out">Agotado</span>
        @elseif($product->isLowStock())
            <span class="product-badge badge-low">Últimas unidades</span>
        @endif
    </a>

    <div class="product-info">
        <span class="product-category">{{ $product->category->name ?? 'Sin categoría' }}</span>
        <h3 class="product-name">
            <a href="{{ route('shop.show', $product->slug) }}">{{ $product->name }}</a>
        </h3>

        <div class="product-price">
            @if($product->hasDiscount())
                <span class="price-old">${{ number_format($product->compare_price, 2) }}</span>
            @endif
            <span class="price-current">${{ number_format($product->price, 2) }}</span>
        </div>

        @if($product->isInStock())
            <form action="{{ route('cart.add', $product) }}" method="POST" class="add-to-cart-form">
                @csrf
                <button type="submit" class="btn btn-primary btn-block">
                    🛒 Agregar al Carrito
                </button>
            </form>
        @else
            <button class="btn btn-disabled btn-block" disabled>Agotado</button>
        @endif
    </div>
</article>