<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockLedgerEntry extends Model
{
    protected $guarded = [];

    protected $casts = [
        'posting_date' => 'date',
        'actual_qty' => 'float',
        'qty_after_transaction' => 'float',
        'incoming_rate' => 'float',
        'valuation_rate' => 'float',
        'stock_value' => 'float',
        'is_cancelled' => 'boolean',
    ];

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function stockEntry(): BelongsTo
    {
        return $this->belongsTo(StockEntry::class);
    }
}
