<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PoultryProcessingOutput extends Model
{
    protected $guarded = [];

    protected $casts = [
        'weight_kg' => 'float',
        'package_count' => 'integer',
    ];

    public function processingBatch(): BelongsTo
    {
        return $this->belongsTo(PoultryProcessingBatch::class, 'processing_batch_id');
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'item_id');
    }

    public function targetWarehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'target_warehouse_id');
    }
}
