<?php

namespace App\Models;

use App\Services\NamingSeries;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PoultryFeedProduction extends Model
{
    protected $guarded = [];

    protected $casts = [
        'production_date' => 'date',
        'planned_batches' => 'float',
        'planned_qty_kg' => 'float',
        'actual_output_kg' => 'float',
        'yield_percent' => 'float',
    ];

    protected static function booted(): void
    {
        static::creating(function (PoultryFeedProduction $prod): void {
            if (! $prod->name) {
                $prod->name = NamingSeries::next('poultry_feed_productions', 'FP');
            }
        });

        static::saving(function (PoultryFeedProduction $prod): void {
            $batchSizeKg = (float) (PoultryFeedFormula::whereKey($prod->formula_id)->value('batch_size_kg') ?? 0);
            $prod->planned_qty_kg = $batchSizeKg * (float) $prod->planned_batches;
            if ($prod->actual_output_kg && $prod->planned_qty_kg > 0) {
                $prod->yield_percent = ((float) $prod->actual_output_kg / (float) $prod->planned_qty_kg) * 100.0;
            } else {
                $prod->yield_percent = null;
            }
        });
    }

    public function formula(): BelongsTo
    {
        return $this->belongsTo(PoultryFeedFormula::class, 'formula_id');
    }

    public function workOrder(): BelongsTo
    {
        return $this->belongsTo(WorkOrder::class, 'work_order_id');
    }

    public function createWorkOrder(?int $sourceWarehouseId = null, ?int $targetWarehouseId = null): WorkOrder
    {
        $formula = $this->formula()->firstOrFail();
        $wo = $formula->makeWorkOrder((float) $this->planned_qty_kg, $sourceWarehouseId, $targetWarehouseId);
        $this->update(['work_order_id' => $wo->id]);

        return $wo;
    }
}
