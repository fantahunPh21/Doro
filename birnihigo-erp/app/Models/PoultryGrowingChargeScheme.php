<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;

class PoultryGrowingChargeScheme extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function rates(): HasMany
    {
        return $this->hasMany(PoultryGrowingChargeRate::class, 'scheme_id');
    }

    public function getRateForWeight(float $weightG): float
    {
        $rate = $this->rates()
            ->where('min_weight_g', '<=', $weightG)
            ->where('max_weight_g', '>=', $weightG)
            ->value('rate_per_kg');

        if ($rate === null) {
            throw ValidationException::withMessages([
                'growing_charge_scheme_id' => "No growing charge rate defined for body weight {$weightG} g in scheme {$this->scheme_name}.",
            ]);
        }

        return (float) $rate;
    }
}
