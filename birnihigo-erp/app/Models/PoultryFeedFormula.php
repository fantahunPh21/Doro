<?php

namespace App\Models;

use App\Domains\FeedMill\Services\FeedMillService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PoultryFeedFormula extends Model
{
    protected $guarded = [];

    protected $casts = [
        'batch_size_kg' => 'float',
        'is_active' => 'boolean',
    ];

    public function feedItem(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'feed_item_id');
    }

    public function bom(): BelongsTo
    {
        return $this->belongsTo(Bom::class, 'bom_id');
    }

    public function ingredients(): HasMany
    {
        return $this->hasMany(PoultryFeedFormulaIngredient::class, 'formula_id');
    }

    public function nutrients(): HasMany
    {
        return $this->hasMany(PoultryFeedFormulaNutrient::class, 'formula_id');
    }

    public function recomputePercentages(): void
    {
        $batchSize = (float) $this->batch_size_kg;
        if ($batchSize <= 0) {
            return;
        }
        foreach ($this->ingredients()->get() as $row) {
            $row->update(['percentage' => ((float) $row->quantity_kg / $batchSize) * 100.0]);
        }
    }

    public function createOrUpdateBom(?int $companyId = null): Bom
    {
        return FeedMillService::syncBom($this, $companyId);
    }

    public function makeWorkOrder(float $qty, ?int $sourceWarehouseId = null, ?int $targetWarehouseId = null): WorkOrder
    {
        return FeedMillService::createWorkOrder($this, $qty, $sourceWarehouseId, $targetWarehouseId);
    }
}
