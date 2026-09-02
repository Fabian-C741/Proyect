<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ShippingZone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = $this->getCart();
        $cart->load('items.product');

        if ($cart->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Tu carrito está vacío.');
        }

        // Verificar stock de todos los productos
        foreach ($cart->items as $item) {
            if ($item->product->stock < $item->quantity) {
                return redirect()->route('cart.index')
                    ->with('error', "No hay suficiente stock de {$item->product->name}.");
            }
        }

        $shippingZones = ShippingZone::where('active', true)->get();
        $user = auth()->user();

        return view('checkout.index', compact('cart', 'shippingZones', 'user'));
    }

    public function calculateShipping(Request $request)
    {
        $request->validate([
            'state' => 'required|string',
        ]);

        $cart = $this->getCart();
        $cart->load('items.product');

        $zone = ShippingZone::findByState($request->state);

        if (!$zone) {
            return response()->json([
                'error' => 'No realizamos envíos a esa zona.',
            ], 400);
        }

        $shippingCost = $zone->calculateShipping($cart->total_weight);

        return response()->json([
            'shipping_cost' => number_format($shippingCost, 2),
            'delivery_estimate' => $zone->deliveryEstimate(),
            'total' => number_format($cart->subtotal + $shippingCost, 2),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'shipping_name' => 'required|string|max:255',
            'shipping_phone' => 'required|string|max:50',
            'shipping_address' => 'required|string|max:500',
            'shipping_city' => 'required|string|max:100',
            'shipping_state' => 'required|string|max:100',
            'shipping_zip' => 'required|string|max:20',
            'notes' => 'nullable|string|max:1000',
        ]);

        $cart = $this->getCart();
        $cart->load('items.product');

        if ($cart->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Tu carrito está vacío.');
        }

        // Calcular envío
        $zone = ShippingZone::findByState($request->shipping_state);
        $shippingCost = $zone ? $zone->calculateShipping($cart->total_weight) : 0;

        try {
            DB::beginTransaction();

            // Crear orden
            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'user_id' => auth()->id(),
                'status' => 'pending',
                'subtotal' => $cart->subtotal,
                'shipping_cost' => $shippingCost,
                'total' => $cart->subtotal + $shippingCost,
                'shipping_name' => $request->shipping_name,
                'shipping_phone' => $request->shipping_phone,
                'shipping_address' => $request->shipping_address,
                'shipping_city' => $request->shipping_city,
                'shipping_state' => $request->shipping_state,
                'shipping_zip' => $request->shipping_zip,
                'notes' => $request->notes,
            ]);

            // Crear items y actualizar stock
            foreach ($cart->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price,
                    'subtotal' => $item->subtotal,
                ]);

                // Descontar stock
                $item->product->decrement('stock', $item->quantity);
            }

            // Vaciar carrito
            $cart->clear();

            DB::commit();

            // Redirigir a pago
            return redirect()->route('checkout.payment', $order)
                ->with('success', 'Orden creada. Procede al pago.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al procesar la orden. Intenta de nuevo.');
        }
    }

    public function payment(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if ($order->isPaid()) {
            return redirect()->route('orders.show', $order)
                ->with('info', 'Esta orden ya fue pagada.');
        }

        return view('checkout.payment', compact('order'));
    }

    public function processPayment(Request $request, Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'payment_method' => 'required|in:mercadopago,transfer',
        ]);

        // Aquí iría la integración con MercadoPago
        // Por ahora simulamos el pago

        $order->update([
            'payment_method' => $request->payment_method,
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        return redirect()->route('orders.show', $order)
            ->with('success', '¡Pago procesado correctamente!');
    }

    protected function getCart(): Cart
    {
        $userId = auth()->id();
        $sessionId = session()->getId();

        return Cart::getOrCreate($userId, $sessionId);
    }
}
