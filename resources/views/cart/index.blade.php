@extends('layouts.app')

@section('title', 'Carrito - TiendaOnline')

@section('content')
    <div class="container">
        <h1 class="page-title">Carrito de Compras</h1>

        @if($cart->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">🛒</div>
                <h2>Tu carrito está vacío</h2>
                <p>Agrega productos para comenzar tu compra.</p>
                <a href="{{ route('shop.index') }}" class="btn btn-primary">Ver Productos</a>
            </div>
        @else
            <div class="cart-layout">
                <div class="cart-items">
                    @foreach($cart->items as $item)
                        <div class="cart-item" data-product-id="{{ $item->product_id }}">
                            <div class="cart-item-image">
                                @if($item->product->image)
                                    <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}">
                                @else
                                    <div class="cart-item-placeholder">📷</div>
                                @endif
                            </div>

                            <div class="cart-item-info">
                                <h3 class="cart-item-name">
                                    <a href="{{ route('shop.show', $item->product->slug) }}">{{ $item->product->name }}</a>
                                </h3>
                                <p class="cart-item-price">${{ number_format($item->product->price, 2) }}</p>
                            </div>

                            <div class="cart-item-quantity">
                                <form action="{{ route('cart.update', $item->product) }}" method="POST" class="quantity-form">
                                    @csrf
                                    @method('PATCH')
                                    <div class="quantity-input">
                                        <button type="button" onclick="updateQty(this, -1)">-</button>
                                        <input type="number" name="quantity" value="{{ $item->quantity }}" min="1"
                                            max="{{ $item->product->stock }}" onchange="this.form.submit()">
                                        <button type="button" onclick="updateQty(this, 1)">+</button>
                                    </div>
                                </form>
                            </div>

                            <div class="cart-item-subtotal">
                                <span class="subtotal-label">Subtotal:</span>
                                <span class="subtotal-value">${{ number_format($item->subtotal, 2) }}</span>
                            </div>

                            <form action="{{ route('cart.remove', $item->product) }}" method="POST" class="cart-item-remove">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-remove" title="Eliminar">🗑️</button>
                            </form>
                        </div>
                    @endforeach
                </div>

                <div class="cart-summary">
                    <div class="summary-card">
                        <h3 class="summary-title">Resumen del Pedido</h3>

                        <div class="summary-row">
                            <span>Productos ({{ $cart->total_items }})</span>
                            <span>${{ number_format($cart->subtotal, 2) }}</span>
                        </div>

                        <div class="summary-row">
                            <span>Envío</span>
                            <span class="text-muted">Calculado en checkout</span>
                        </div>

                        <hr>

                        <div class="summary-row summary-total">
                            <span>Subtotal</span>
                            <span>${{ number_format($cart->subtotal, 2) }}</span>
                        </div>

                        @auth
                            <a href="{{ route('checkout.index') }}" class="btn btn-primary btn-lg btn-block">
                                Proceder al Pago
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary btn-lg btn-block">
                                Iniciar Sesión para Comprar
                            </a>
                            <p class="text-center text-muted mt-2">
                                ¿No tienes cuenta? <a href="{{ route('register') }}">Regístrate</a>
                            </p>
                        @endauth

                        <form action="{{ route('cart.clear') }}" method="POST" class="mt-3">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline btn-block"
                                onclick="return confirm('¿Vaciar el carrito?')">
                                Vaciar Carrito
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    </div>

    @push('scripts')
        <script>
            function updateQty(btn, delta) {
                const input = btn.parentElement.querySelector('input');
                const newVal = parseInt(input.value) + delta;
                const max = parseInt(input.max);
                if (newVal >= 1 && newVal <= max) {
                    input.value = newVal;
                    btn.closest('form').submit();
                }
            }
        </script>
    @endpush
@endsection