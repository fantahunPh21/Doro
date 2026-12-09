<?php

namespace App\Services;

use App\Models\StockEntry;
use App\Models\WorkOrder;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ManufacturingService
{
    public static function completeWorkOrder(WorkOrder $workOrder, ?float $qtyToProduce = null): StockEntry
    {
        return DB::transaction(function () use ($workOrder, $qtyToProduce): StockEntry {
            $qty = $qtyToProduce ?? (float) $workOrder->qty;
            if ($qty <= 0) {
                throw ValidationException::withMessages(['qty' => 'Produced quantity must be greater than zero.']);
            }
            if (! $workOrder->source_warehouse_id || ! $workOrder->target_warehouse_id) {
                throw ValidationException::withMessages([
                    'warehouse' => 'Set both Source Warehouse and Target Warehouse on the Work Order before completing.',
                ]);
            }

            $bom = $workOrder->bom()->with('items')->firstOrFail();
            $ratio = $qty / max(1.0, (float) $bom->quantity);

            $stockEntry = StockEntry::create([
                'name' => NamingSeries::next('stock_entries', 'MAT-STE'),
                'stock_entry_type' => 'Manufacture',
                'company_id' => $workOrder->company_id,
                'posting_date' => now()->toDateString(),
                'work_order_id' => $workOrder->id,
                'docstatus' => 0,
                'remarks' => "Manufacture for Work Order {$workOrder->name}",
            ]);

            $totalInputCost = 0.0;
            foreach ($bom->items as $bomItem) {
                $consumeQty = round((float) $bomItem->qty * $ratio, 4);
                $rate = (float) $bomItem->rate;
                $totalInputCost += $consumeQty * $rate;

                $stockEntry->items()->create([
                    'item_id' => $bomItem->item_id,
                    's_warehouse_id' => $workOrder->source_warehouse_id,
                    'qty' => $consumeQty,
                    'uom_id' => $bomItem->uom_id,
                    'conversion_factor' => 1,
                    'basic_rate' => $rate,
                    'allow_zero_valuation_rate' => true,
                    'is_finished_item' => false,
                ]);
            }

            $finishedRate = $qty > 0 ? ($totalInputCost / $qty) : 0;
            $stockEntry->items()->create([
                'item_id' => $workOrder->production_item_id,
                't_warehouse_id' => $workOrder->target_warehouse_id,
                'qty' => $qty,
                'conversion_factor' => 1,
                'basic_rate' => $finishedRate,
                'allow_zero_valuation_rate' => true,
                'is_finished_item' => true,
            ]);

            StockService::submit($stockEntry);

            $newProduced = (float) $workOrder->produced_qty + $qty;
            $workOrder->update([
                'produced_qty' => $newProduced,
                'status' => $newProduced >= (float) $workOrder->qty ? 'Completed' : 'In Process',
                'docstatus' => 1,
            ]);

            return $stockEntry->fresh('items');
        });
    }
}
