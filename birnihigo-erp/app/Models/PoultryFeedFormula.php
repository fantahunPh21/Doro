<?php

namespace App\Models;

use App\Services\NamingSeries;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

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
        return DB::transaction(function () use ($companyId): Bom {
            $this->recomputePercentages();
            $ingredients = $this->ingredients()->with('rawMaterial')->get();
            if ($ingredients->isEmpty()) {
                throw ValidationException::withMessages(['ingredients' => 'Add at least one ingredient before creating a BOM.']);
            }

            $resolvedCompanyId = $companyId
                ?? PoultrySettings::current()->company_id
                ?? Company::query()->value('id');

            if (! $resolvedCompanyId) {
                throw ValidationException::withMessages(['company_id' => 'Set up a Company before creating a BOM.']);
            }

            $feedItem = $this->feedItem()->firstOrFail();

            if ($this->bom_id && ($bom = Bom::find($this->bom_id))) {
                $bom->items()->delete();
            } else {
                $bom = Bom::create([
                    'name' => NamingSeries::next('boms', 'BOM'),
                    'item_id' => $feedItem->id,
                    'company_id' => $resolvedCompanyId,
                    'quantity' => $this->batch_size_kg,
                    'uom_id' => $feedItem->stock_uom_id,
                    'is_active' => true,
                    'is_default' => true,
                    'docstatus' => 1,
                ]);
            }

            $totalCost = 0.0;
            foreach ($ingredients as $ing) {
                $rate = (float) ($ing->rawMaterial?->valuation_rate ?? 0);
                $amount = (float) $ing->quantity_kg * $rate;
                $totalCost += $amount;

                $bom->items()->create([
                    'item_id' => $ing->raw_material_id,
                    'qty' => $ing->quantity_kg,
                    'uom_id' => $ing->rawMaterial?->stock_uom_id,
                    'rate' => $rate,
                    'amount' => $amount,
                ]);
            }

            $bom->update(['quantity' => $this->batch_size_kg, 'total_cost' => $totalCost]);
            $this->update(['bom_id' => $bom->id]);

            return $bom->fresh('items');
        });
    }

    public function makeWorkOrder(float $qty, ?int $sourceWarehouseId = null, ?int $targetWarehouseId = null): WorkOrder
    {
        $bom = $this->bom_id ? Bom::find($this->bom_id) : $this->createOrUpdateBom();
        if (! $bom) {
            $bom = $this->createOrUpdateBom();
        }

        return WorkOrder::create([
            'name' => NamingSeries::next('work_orders', 'MFG-WO'),
            'production_item_id' => $this->feed_item_id,
            'bom_id' => $bom->id,
            'company_id' => $bom->company_id,
            'qty' => $qty,
            'source_warehouse_id' => $sourceWarehouseId,
            'target_warehouse_id' => $targetWarehouseId,
            'planned_start_date' => now(),
            'status' => 'Draft',
            'docstatus' => 0,
        ]);
    }
}
