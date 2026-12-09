<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PoultryFeedFormulaIngredient extends Model
{
    protected $guarded = [];

    protected $casts = [
        'quantity_kg' => 'float',
        'percentage' => 'float',
    ];

    public function formula(): BelongsTo
    {
        return $this->belongsTo(PoultryFeedFormula::class, 'formula_id');
    }

    public function rawMaterial(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'raw_material_id');
    }
}
