<?php

namespace App\Reports;

use App\Models\PoultryDailyLog;

class BodyweightReport implements ReportInterface
{
    public static function key(): string
    {
        return 'bodyweight_report';
    }

    public static function label(): string
    {
        return 'Poultry Bodyweight Report';
    }

    public function run(?int $batchId = null, ?string $fromDate = null, ?string $toDate = null): array
    {
        $rows = PoultryDailyLog::with('batch')
            ->where('docstatus', 1)
            ->where('average_body_weight_g', '>', 0)
            ->when($batchId, fn ($q) => $q->where('batch_id', $batchId))
            ->orderByDesc('log_date')
            ->get()
            ->map(fn ($d) => [
                $d->log_date?->toDateString(),
                $d->batch?->name ?? '-',
                number_format($d->average_body_weight_g, 1),
                $d->std_body_weight_g !== null ? number_format($d->std_body_weight_g, 1) : '-',
            ])->all();

        return [
            'columns' => ['Date', 'Batch', 'Avg Body Weight (g)', 'Std Body Weight (g)'],
            'rows' => $rows,
        ];
    }
}
