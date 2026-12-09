<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PoultryFeedFormulaNutrient extends Model
{
    protected $guarded = [];

    protected $casts = [
        'value' => 'float',
    ];

    public function formula(): BelongsTo
    {
        return $this->belongsTo(PoultryFeedFormula::class, 'formula_id');
    }
}
