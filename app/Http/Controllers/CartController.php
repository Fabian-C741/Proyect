<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = $this->getCart();
        $cart->load('items.product');

        return view('cart.index', compact('cart'));
    }

    public function add(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'nullable|integer|min:1|max:99',
        ]);

        $cart = $this->getCart();
        $quantity = $request->get('quantity', 1);

        // Verificar stock
        if ($product->stock < $quantity) {
            return back()->with('error', 'No hay suficiente stock disponible.');
        }

        $cart->addProduct($product, $quantity);

        if ($request->ajax()) {
            return response()->json([
                'message' => 'Producto agregado al carrito',
                'cartCount' => $cart->fresh()->total_items,
            ]);
        }

        return back()->with('success', 'Producto agregado al carrito.');
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:0|max:99',
        ]);

        $cart = $this->getCart();
        $quantity = $request->quantity;

        // Verificar stock
        if ($quantity > 0 && $product->stock < $quantity) {
            return back()->with('error', 'No hay suficiente stock disponible.');
        }

        $cart->updateQuantity($product->id, $quantity);

        if ($request->ajax()) {
            $cart = $cart->fresh();
            $cart->load('items.product');

            return response()->json([
                'message' => $quantity > 0 ? 'Cantidad actualizada' : 'Producto eliminado',
                'cartCount' => $cart->total_items,
                'subtotal' => number_format($cart->subtotal, 2),
            ]);
        }

        return back()->with('success', $quantity > 0 ? 'Cantidad actualizada.' : 'Producto eliminado.');
    }

    public function remove(Product $product)
    {
        $cart = $this->getCart();
        $cart->removeProduct($product->id);

        if (request()->ajax()) {
            return response()->json([
                'message' => 'Producto eliminado',
                'cartCount' => $cart->fresh()->total_items,
            ]);
        }

        return back()->with('success', 'Producto eliminado del carrito.');
    }

    public function clear()
    {
        $cart = $this->getCart();
        $cart->clear();

        return back()->with('success', 'Carrito vaciado.');
    }

    protected function getCart(): Cart
    {
        $userId = auth()->id();
        $sessionId = session()->getId();

        return Cart::getOrCreate($userId, $sessionId);
    }
}
