<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShippingZone extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'states',
        'base_price',
        'price_per_kg',
        'min_days',
        'max_days',
        'active',
    ];

    protected $casts = [
        'base_price' => 'decimal:2',
        'price_per_kg' => 'decimal:2',
        'active' => 'boolean',
    ];

    public function calculateShipping(float $totalWeight): float
    {
        return $this->base_price + ($this->price_per_kg * $totalWeight);
    }

    public function deliveryEstimate(): string
    {
        if ($this->min_days === $this->max_days) {
            return "{$this->min_days} días";
        }
        return "{$this->min_days}-{$this->max_days} días";
    }

    public static function findByState(string $state): ?self
    {
        $zones = self::where('active', true)->get();

        return $zones->first(function ($zone) use ($state) {
            if (empty($zone->states)) {
                return true;
            }

            $states = array_map('trim', explode(',', $zone->states));
            return in_array($state, $states, true);
        });
    }
}
