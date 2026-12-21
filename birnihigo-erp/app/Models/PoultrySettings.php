<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;

class PoultrySettings extends Model
{
    protected $guarded = [];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('birnihigo_brand_meta'));
    }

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
