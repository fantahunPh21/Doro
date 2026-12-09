<?php

namespace App\Reports;

use App\Models\PoultryHatch;

class ChickStockReport implements ReportInterface
{
    public static function key(): string
    {
        return 'chick_stock';
    }

    public static function label(): string
    {
        return 'Poultry Chick Stock';
    }

    public function run(?int $batchId = null, ?string $fromDate = null, ?string $toDate = null): array
    {
        $rows = PoultryHatch::with('hatchery')
            ->whereNotNull('actual_chicks')
            ->get()
            ->map(function ($h) {
                $transferred = (int) $h->transfers()->where('docstatus', 1)->sum('quantity');

                return [
                    $h->name,
                    $h->hatchery?->hatchery_name ?? '-',
                    number_format((int) $h->actual_chicks),
                    number_format($transferred),
                    number_format(((int) $h->actual_chicks) - $transferred),
                ];
            })->all();

        return [
            'columns' => ['Hatch', 'Hatchery', 'Actual Chicks', 'Transferred', 'Balance'],
            'rows' => $rows,
        ];
    }
}
