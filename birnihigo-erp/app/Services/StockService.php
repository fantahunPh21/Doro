<?php

namespace App\Services;

use App\Domains\ErpCore\Services\NotificationService;
use App\Models\Bin;
use App\Models\Item;
use App\Models\StockEntry;
use App\Models\StockLedgerEntry;
use App\Models\Warehouse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockService
{
    public static function submit(StockEntry $entry): StockEntry
    {
        return DB::transaction(function () use ($entry): StockEntry {
            if ($entry->docstatus === 1) {
                return $entry;
            }
            if ($entry->docstatus === 2) {
                throw ValidationException::withMessages([
                    'stock_entry' => "Cancelled Stock Entry {$entry->name} cannot be submitted.",
                ]);
            }

            $entry->load('items.item');

            foreach ($entry->items as $row) {
                $factor = (float) ($row->conversion_factor ?: 1);
                $stockQty = (float) $row->qty * $factor;
                $row->stock_qty = $stockQty;

                if ($row->s_warehouse_id) {
                    $bin = self::getOrCreateBin($row->item_id, $row->s_warehouse_id);
                    if ((float) $bin->actual_qty < $stockQty) {
                        $itemCode = $row->item?->item_code ?? $row->item_id;
                        throw ValidationException::withMessages([
                            'items' => "Insufficient stock for {$itemCode}: available {$bin->actual_qty}, required {$stockQty}.",
                        ]);
                    }
                    $rate = (float) ($bin->valuation_rate ?: ($row->basic_rate ?: ($row->item?->valuation_rate ?? 0)));
                    $row->basic_rate = $rate;
                    $row->amount = $stockQty * $rate;
                    $newQty = (float) $bin->actual_qty - $stockQty;
                    $newValue = max(0, $newQty * $rate);

                    $bin->update([
                        'actual_qty' => $newQty,
                        'valuation_rate' => $newQty > 0 ? $rate : 0,
                        'stock_value' => $newValue,
                    ]);

                    if ($newQty <= 100 && $row->item && ($wh = Warehouse::find($row->s_warehouse_id))) {
                        NotificationService::notifyLowStock($row->item, $wh, $newQty);
                    }

                    StockLedgerEntry::create([
                        'item_id' => $row->item_id,
                        'warehouse_id' => $row->s_warehouse_id,
                        'stock_entry_id' => $entry->id,
                        'posting_date' => $entry->posting_date,
                        'actual_qty' => -$stockQty,
                        'qty_after_transaction' => $newQty,
                        'incoming_rate' => 0,
                        'valuation_rate' => $rate,
                        'stock_value' => $newValue,
                        'is_cancelled' => false,
                    ]);
                }

                if ($row->t_warehouse_id) {
                    $bin = self::getOrCreateBin($row->item_id, $row->t_warehouse_id);
                    $incomingRate = (float) $row->basic_rate;
                    if ($incomingRate <= 0 && ! $row->allow_zero_valuation_rate) {
                        $incomingRate = (float) ($row->item?->valuation_rate ?? 0);
                    }
                    $row->basic_rate = $incomingRate;
                    $row->amount = $stockQty * $incomingRate;

                    $oldQty = (float) $bin->actual_qty;
                    $oldValue = (float) $bin->stock_value;
                    $newQty = $oldQty + $stockQty;
                    $newValue = $oldValue + ($stockQty * $incomingRate);
                    $newValRate = $newQty > 0 ? $newValue / $newQty : 0;

                    $bin->update([
                        'actual_qty' => $newQty,
                        'valuation_rate' => $newValRate,
                        'stock_value' => $newValue,
                    ]);

                    if ($incomingRate > 0) {
                        Item::whereKey($row->item_id)->update(['valuation_rate' => $newValRate]);
                    }

                    StockLedgerEntry::create([
                        'item_id' => $row->item_id,
                        'warehouse_id' => $row->t_warehouse_id,
                        'stock_entry_id' => $entry->id,
                        'posting_date' => $entry->posting_date,
                        'actual_qty' => $stockQty,
                        'qty_after_transaction' => $newQty,
                        'incoming_rate' => $incomingRate,
                        'valuation_rate' => $newValRate,
                        'stock_value' => $newValue,
                        'is_cancelled' => false,
                    ]);
                }

                $row->save();
            }

            $entry->update(['docstatus' => 1]);

            return $entry->fresh('items');
        });
    }

    public static function cancel(StockEntry $entry): StockEntry
    {
        return DB::transaction(function () use ($entry): StockEntry {
            if ($entry->docstatus !== 1) {
                return $entry;
            }

            $entry->load('items');

            foreach ($entry->items as $row) {
                $stockQty = (float) ($row->stock_qty ?: $row->qty);

                if ($row->t_warehouse_id) {
                    $bin = self::getOrCreateBin($row->item_id, $row->t_warehouse_id);
                    $newQty = (float) $bin->actual_qty - $stockQty;
                    $rate = (float) $bin->valuation_rate;
                    $newValue = max(0, (float) $bin->stock_value - (float) $row->amount);
                    $bin->update([
                        'actual_qty' => $newQty,
                        'valuation_rate' => $newQty > 0 ? ($newValue / $newQty) : 0,
                        'stock_value' => $newValue,
                    ]);
                }

                if ($row->s_warehouse_id) {
                    $bin = self::getOrCreateBin($row->item_id, $row->s_warehouse_id);
                    $oldQty = (float) $bin->actual_qty;
                    $newQty = $oldQty + $stockQty;
                    $newValue = (float) $bin->stock_value + (float) $row->amount;
                    $bin->update([
                        'actual_qty' => $newQty,
                        'valuation_rate' => $newQty > 0 ? ($newValue / $newQty) : (float) $row->basic_rate,
                        'stock_value' => $newValue,
                    ]);
                }
            }

            StockLedgerEntry::where('stock_entry_id', $entry->id)->update(['is_cancelled' => true]);
            $entry->update(['docstatus' => 2]);

            return $entry->fresh('items');
        });
    }

    public static function getOrCreateBin(int $itemId, int $warehouseId): Bin
    {
        return Bin::firstOrCreate(
            ['item_id' => $itemId, 'warehouse_id' => $warehouseId],
            ['actual_qty' => 0, 'valuation_rate' => 0, 'stock_value' => 0]
        );
    }
}
