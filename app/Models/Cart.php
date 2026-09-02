<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'session_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function getSubtotalAttribute(): float
    {
        return $this->items->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });
    }

    public function getTotalItemsAttribute(): int
    {
        return $this->items->sum('quantity');
    }

    public function getTotalWeightAttribute(): float
    {
        return $this->items->sum(function ($item) {
            return ($item->product->weight ?? 0) * $item->quantity;
        });
    }

    public function isEmpty(): bool
    {
        return $this->items->count() === 0;
    }

    public static function getOrCreate(?int $userId = null, ?string $sessionId = null): self
    {
        $cart = null;

        if ($userId) {
            $cart = self::where('user_id', $userId)->first();
        }

        if (!$cart && $sessionId) {
            $cart = self::where('session_id', $sessionId)->first();
        }

        if (!$cart) {
            $cart = self::create([
                'user_id' => $userId,
                'session_id' => $sessionId,
            ]);
        }

        // Si tenemos usuario y el carrito no lo tenía, actualizarlo
        if ($userId && !$cart->user_id) {
            $cart->update(['user_id' => $userId]);
        }

        return $cart;
    }

    public function addProduct(Product $product, int $quantity = 1): CartItem
    {
        $item = $this->items()->where('product_id', $product->id)->first();

        if ($item) {
            $item->increment('quantity', $quantity);
            return $item->fresh();
        }

        return $this->items()->create([
            'product_id' => $product->id,
            'quantity' => $quantity,
        ]);
    }

    public function updateQuantity(int $productId, int $quantity): void
    {
        if ($quantity <= 0) {
            $this->items()->where('product_id', $productId)->delete();
        } else {
            $this->items()->where('product_id', $productId)->update(['quantity' => $quantity]);
        }
    }

    public function removeProduct(int $productId): void
    {
        $this->items()->where('product_id', $productId)->delete();
    }

    public function clear(): void
    {
        $this->items()->delete();
    }
}
