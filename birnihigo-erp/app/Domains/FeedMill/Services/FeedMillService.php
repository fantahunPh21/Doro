<?php

namespace App\Domains\FeedMill\Services;

use App\Models\Bom;
use App\Models\Company;
use App\Models\PoultryFeedFormula;
use App\Models\PoultryFeedProduction;
use App\Models\PoultrySettings;
use App\Models\WorkOrder;
use App\Services\NamingSeries;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FeedMillService
{
    public static function syncBom(PoultryFeedFormula $formula, ?int $companyId = null): Bom
    {
        return DB::transaction(function () use ($formula, $companyId): Bom {
            $formula->recomputePercentages();
            $ingredients = $formula->ingredients()->with('rawMaterial')->get();
            if ($ingredients->isEmpty()) {
                throw ValidationException::withMessages(['ingredients' => 'Add at least one ingredient before creating a BOM.']);
            }

            $resolvedCompanyId = $companyId
                ?? PoultrySettings::current()->company_id
                ?? Company::query()->value('id');

            if (! $resolvedCompanyId) {
                throw ValidationException::withMessages(['company_id' => 'Set up a Company before creating a BOM.']);
            }

            $feedItem = $formula->feedItem()->firstOrFail();

            if ($formula->bom_id && ($bom = Bom::find($formula->bom_id))) {
                $bom->items()->delete();
            } else {
                $bom = Bom::create([
                    'name' => NamingSeries::next('boms', 'BOM'),
                    'item_id' => $feedItem->id,
                    'company_id' => $resolvedCompanyId,
                    'quantity' => $formula->batch_size_kg,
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

            $bom->update(['quantity' => $formula->batch_size_kg, 'total_cost' => $totalCost]);
            $formula->update(['bom_id' => $bom->id]);

            return $bom->fresh('items');
        });
    }

    public static function createWorkOrder(PoultryFeedFormula $formula, float $qty, ?int $sourceWarehouseId = null, ?int $targetWarehouseId = null): WorkOrder
    {
        $bom = $formula->bom_id ? Bom::find($formula->bom_id) : self::syncBom($formula);
        if (! $bom) {
            $bom = self::syncBom($formula);
        }

        return WorkOrder::create([
            'name' => NamingSeries::next('work_orders', 'MFG-WO'),
            'production_item_id' => $formula->feed_item_id,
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

    public static function createWorkOrderForProduction(PoultryFeedProduction $prod, ?int $sourceWarehouseId = null, ?int $targetWarehouseId = null): WorkOrder
    {
        $formula = $prod->formula()->firstOrFail();
        $wo = self::createWorkOrder($formula, (float) $prod->planned_qty_kg, $sourceWarehouseId, $targetWarehouseId);
        $prod->update(['work_order_id' => $wo->id]);

        return $wo;
    }
}
