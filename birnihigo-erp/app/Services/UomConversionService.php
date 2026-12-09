<?php

namespace App\Services;

use App\Models\Item;
use App\Models\Uom;
use App\Models\UomConversionFactor;
use Illuminate\Validation\ValidationException;

class UomConversionService
{
    public static function getConversionFactor(int $itemId, int $fromUomId): float
    {
        $item = Item::findOrFail($itemId);

        if ($item->stock_uom_id === $fromUomId) {
            return 1.0;
        }

        $specific = UomConversionFactor::query()
            ->where('item_id', $itemId)
            ->where('from_uom_id', $fromUomId)
            ->where('to_uom_id', $item->stock_uom_id)
            ->value('value');

        if ($specific !== null) {
            return (float) $specific;
        }

        $global = UomConversionFactor::query()
            ->whereNull('item_id')
            ->where('from_uom_id', $fromUomId)
            ->where('to_uom_id', $item->stock_uom_id)
            ->value('value');

        if ($global !== null) {
            return (float) $global;
        }

        $uomName = Uom::find($fromUomId)?->uom_name ?? (string) $fromUomId;

        throw ValidationException::withMessages([
            'feed_uom_id' => "No UOM Conversion Factor found for {$item->item_code} in {$uomName}.",
        ]);
    }
}
