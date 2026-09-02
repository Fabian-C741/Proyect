@extends('layouts.app')

@section('title', 'Checkout - TiendaOnline')

@section('content')
    <div class="container">
        <h1 class="page-title">Finalizar Compra</h1>

        <form action="{{ route('checkout.store') }}" method="POST" class="checkout-form">
            @csrf

            <div class="checkout-layout">
                <!-- Shipping Information -->
                <div class="checkout-section">
                    <h2 class="section-subtitle">Información de Envío</h2>

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="shipping_name">Nombre Completo *</label>
                            <input type="text" name="shipping_name" id="shipping_name"
                                value="{{ old('shipping_name', $user->name ?? '') }}" required class="form-input">
                            @error('shipping_name') <span class="error">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group">
                            <label for="shipping_phone">Teléfono *</label>
                            <input type="tel" name="shipping_phone" id="shipping_phone"
                                value="{{ old('shipping_phone', $user->phone ?? '') }}" required class="form-input">
                            @error('shipping_phone') <span class="error">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group form-full">
                            <label for="shipping_address">Dirección *</label>
                            <input type="text" name="shipping_address" id="shipping_address"
                                value="{{ old('shipping_address', $user->address ?? '') }}" required class="form-input"
                                placeholder="Calle, número, piso, depto...">
                            @error('shipping_address') <span class="error">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group">
                            <label for="shipping_city">Ciudad *</label>
                            <input type="text" name="shipping_city" id="shipping_city"
                                value="{{ old('shipping_city', $user->city ?? '') }}" required class="form-input">
                            @error('shipping_city') <span class="error">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group">
                            <label for="shipping_state">Provincia *</label>
                            <select name="shipping_state" id="shipping_state" required class="form-input"
                                onchange="calculateShipping()">
                                <option value="">Selecciona una provincia</option>
                                <option value="Buenos Aires" {{ old('shipping_state', $user->state ?? '') == 'Buenos Aires' ? 'selected' : '' }}>Buenos Aires</option>
                                <option value="CABA" {{ old('shipping_state', $user->state ?? '') == 'CABA' ? 'selected' : '' }}>CABA</option>
                                <option value="Córdoba" {{ old('shipping_state', $user->state ?? '') == 'Córdoba' ? 'selected' : '' }}>Córdoba</option>
                                <option value="Santa Fe" {{ old('shipping_state', $user->state ?? '') == 'Santa Fe' ? 'selected' : '' }}>Santa Fe</option>
                                <option value="Mendoza" {{ old('shipping_state', $user->state ?? '') == 'Mendoza' ? 'selected' : '' }}>Mendoza</option>
                                <option value="Tucumán" {{ old('shipping_state', $user->state ?? '') == 'Tucumán' ? 'selected' : '' }}>Tucumán</option>
                                <option value="Otro" {{ old('shipping_state', $user->state ?? '') == 'Otro' ? 'selected' : '' }}>Otra provincia</option>
                            </select>
                            @error('shipping_state') <span class="error">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group">
                            <label for="shipping_zip">Código Postal *</label>
                            <input type="text" name="shipping_zip" id="shipping_zip"
                                value="{{ old('shipping_zip', $user->zip ?? '') }}" required class="form-input">
                            @error('shipping_zip') <span class="error">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group form-full">
                            <label for="notes">Notas adicionales (opcional)</label>
                            <textarea name="notes" id="notes" rows="3" class="form-input"
                                placeholder="Instrucciones especiales para la entrega...">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="checkout-summary">
                    <div class="summary-card">
                        <h3 class="summary-title">Tu Pedido</h3>

                        <div class="checkout-items">
                            @foreach($cart->items as $item)
                                <div class="checkout-item">
                                    <span class="item-name">{{ $item->product->name }} × {{ $item->quantity }}</span>
                                    <span class="item-price">${{ number_format($item->subtotal, 2) }}</span>
                                </div>
                            @endforeach
                        </div>

                        <hr>

                        <div class="summary-row">
                            <span>Subtotal</span>
                            <span>${{ number_format($cart->subtotal, 2) }}</span>
                        </div>

                        <div class="summary-row" id="shippingRow">
                            <span>Envío</span>
                            <span id="shippingCost">Selecciona provincia</span>
                        </div>

                        <div class="summary-row" id="deliveryRow" style="display: none;">
                            <span>Entrega estimada</span>
                            <span id="deliveryEstimate"></span>
                        </div>

                        <hr>

                        <div class="summary-row summary-total">
                            <span>Total</span>
                            <span id="totalAmount">${{ number_format($cart->subtotal, 2) }}</span>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg btn-block" id="submitBtn">
                            Confirmar Pedido
                        </button>

                        <p class="text-center text-muted mt-2">
                            <a href="{{ route('cart.index') }}">← Volver al carrito</a>
                        </p>
                    </div>
                </div>
            </div>
        </form>
    </div>

    @push('scripts')
        <script>
            function calculateShipping() {
                const state = document.getElementById('shipping_state').value;
                if (!state) return;

                fetch('{{ route("checkout.shipping") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ state: state })
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data.error) {
                            document.getElementById('shippingCost').textContent = data.error;
                            document.getElementById('deliveryRow').style.display = 'none';
                        } else {
                            document.getElementById('shippingCost').textContent = '$' + data.shipping_cost;
                            document.getElementById('totalAmount').textContent = '$' + data.total;
                            document.getElementById('deliveryEstimate').textContent = data.delivery_estimate;
                            document.getElementById('deliveryRow').style.display = 'flex';
                        }
                    });
            }

            // Calculate on page load if state is already selected
            if (document.getElementById('shipping_state').value) {
                calculateShipping();
            }
        </script>
    @endpush
@endsection