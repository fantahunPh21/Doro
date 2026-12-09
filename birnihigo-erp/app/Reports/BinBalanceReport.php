<?php

namespace App\Reports;

use App\Models\Bin;

class BinBalanceReport implements ReportInterface
{
    public static function key(): string
    {
        return 'bin_balance';
    }

    public static function label(): string
    {
        return 'Inventory Bin Balance (ERP)';
    }

    public function run(?int $batchId = null, ?string $fromDate = null, ?string $toDate = null): array
    {
        $rows = Bin::with(['item.stockUom', 'warehouse'])
            ->where('actual_qty', '!=', 0)
            ->get()
            ->map(fn ($b) => [
                $b->item?->item_code ?? '-',
                $b->item?->item_name ?? '-',
                $b->warehouse?->full_name ?? '-',
                number_format($b->actual_qty, 2),
                $b->item?->stockUom?->uom_name ?? '-',
                number_format($b->valuation_rate, 2),
                number_format($b->stock_value, 2),
            ])->all();

        return [
            'columns' => ['Item Code', 'Item Name', 'Warehouse', 'Actual Qty', 'UOM', 'Valuation Rate', 'Stock Value (ETB)'],
            'rows' => $rows,
        ];
    }
}
