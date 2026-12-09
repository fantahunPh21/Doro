<?php

namespace App\Reports;

use App\Models\PoultryFeedProduction;

class FeedProductionSummaryReport implements ReportInterface
{
    public static function key(): string
    {
        return 'feed_production';
    }

    public static function label(): string
    {
        return 'Poultry Feed Production Summary';
    }

    public function run(?int $batchId = null, ?string $fromDate = null, ?string $toDate = null): array
    {
        $rows = PoultryFeedProduction::with(['formula', 'workOrder'])
            ->orderByDesc('production_date')
            ->get()
            ->map(fn ($p) => [
                $p->name,
                $p->production_date?->toDateString(),
                $p->formula?->feed_name ?? '-',
                number_format($p->planned_qty_kg, 2),
                $p->actual_output_kg !== null ? number_format($p->actual_output_kg, 2) : '-',
                $p->yield_percent !== null ? number_format($p->yield_percent, 2) . '%' : '-',
                $p->workOrder?->name ?? '-',
            ])->all();

        return [
            'columns' => ['Production', 'Date', 'Formula', 'Planned (Kg)', 'Actual (Kg)', 'Yield %', 'Work Order'],
            'rows' => $rows,
        ];
    }
}
