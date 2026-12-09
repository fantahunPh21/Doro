<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PoultryGrowingChargeRate extends Model
{
    protected $guarded = [];

    protected $casts = [
        'min_weight_g' => 'float',
        'max_weight_g' => 'float',
        'rate_per_kg' => 'float',
    ];

    public function scheme(): BelongsTo
    {
        return $this->belongsTo(PoultryGrowingChargeScheme::class, 'scheme_id');
    }
}
