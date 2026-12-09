<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PoultryBenchmark extends Model
{
    protected $guarded = [];

    protected $casts = [
        'age_in_days' => 'integer',
        'standard_mortality_pct' => 'float',
        'standard_feed_per_bird_g' => 'float',
        'standard_body_weight_g' => 'float',
    ];

    public function breed(): BelongsTo
    {
        return $this->belongsTo(PoultryBreed::class, 'breed_id');
    }
}
