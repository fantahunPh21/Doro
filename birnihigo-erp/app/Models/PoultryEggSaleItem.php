<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PoultryEggSaleItem extends Model
{
    protected $guarded = [];

    protected $casts = [
        'quantity' => 'integer',
        'rate' => 'float',
        'amount' => 'float',
    ];

    public function eggSale(): BelongsTo
    {
        return $this->belongsTo(PoultryEggSale::class, 'egg_sale_id');
    }
}
