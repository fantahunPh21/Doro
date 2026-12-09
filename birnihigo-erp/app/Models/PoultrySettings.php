<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PoultrySettings extends Model
{
    protected $guarded = [];

    protected $casts = [
        'eggs_per_tray' => 'integer',
        'hatchery_capacity_eggs' => 'integer',
        'feed_mill_capacity_tph' => 'float',
        'processing_capacity_bph' => 'integer',
    ];

    public static function current(): self
    {
        return self::firstOrCreate([], ['eggs_per_tray' => 30]);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
