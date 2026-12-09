<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockEntryItem extends Model
{
    protected $guarded = [];

    protected $casts = [
        'qty' => 'float',
        'conversion_factor' => 'float',
        'stock_qty' => 'float',
        'basic_rate' => 'float',
        'amount' => 'float',
        'allow_zero_valuation_rate' => 'boolean',
        'is_finished_item' => 'boolean',
    ];

    public function stockEntry(): BelongsTo
    {
        return $this->belongsTo(StockEntry::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function sourceWarehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 's_warehouse_id');
    }

    public function targetWarehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 't_warehouse_id');
    }

    public function uom(): BelongsTo
    {
        return $this->belongsTo(Uom::class);
    }
}
