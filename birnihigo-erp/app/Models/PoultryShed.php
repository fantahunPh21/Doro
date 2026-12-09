<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PoultryShed extends Model
{
    protected $guarded = [];

    protected $casts = [
        'capacity' => 'integer',
        'is_active' => 'boolean',
    ];

    public function defaultFeedWarehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'default_feed_warehouse_id');
    }
}
