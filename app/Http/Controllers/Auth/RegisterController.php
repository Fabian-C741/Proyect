<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register', ['title' => 'Registrarse']);
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => ['required', 'confirmed', Password::min(8)],
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'zip' => 'nullable|string|max:20',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'city' => $validated['city'] ?? null,
            'state' => $validated['state'] ?? null,
            'zip' => $validated['zip'] ?? null,
        ]);

        Auth::login($user);

        // Vincular carrito de invitado con la cuenta
        $this->mergeGuestCart($user);

        return redirect()->route('home')->with('success', '¡Bienvenido ' . $user->name . '! Tu cuenta fue creada.');
    }

    protected function mergeGuestCart(User $user)
    {
        $sessionCart = \App\Models\Cart::where('session_id', session()->getId())->whereNull('user_id')->first();

        if (!$sessionCart) {
            return;
        }

        $userCart = \App\Models\Cart::where('user_id', $user->id)->first();

        if (!$userCart) {
            $sessionCart->update(['user_id' => $user->id]);
            return;
        }

        foreach ($sessionCart->items as $item) {
            $existing = $userCart->items()->where('product_id', $item->product_id)->first();
            if ($existing) {
                $existing->increment('quantity', $item->quantity);
            } else {
                $userCart->items()->create([
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                ]);
            }
        }

        $sessionCart->clear();
        $sessionCart->delete();
    }
}