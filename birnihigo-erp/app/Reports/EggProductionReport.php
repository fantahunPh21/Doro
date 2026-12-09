<?php

namespace App\Reports;

use App\Models\PoultryDailyLog;

class EggProductionReport implements ReportInterface
{
    public static function key(): string
    {
        return 'egg_production';
    }

    public static function label(): string
    {
        return 'Poultry Egg Production Report';
    }

    public function run(?int $batchId = null, ?string $fromDate = null, ?string $toDate = null): array
    {
        $rows = PoultryDailyLog::with('batch')
            ->where('docstatus', 1)
            ->where('total_eggs_produced', '>', 0)
            ->when($batchId, fn ($q) => $q->where('batch_id', $batchId))
            ->orderByDesc('log_date')
            ->get()
            ->map(fn ($d) => [
                $d->log_date?->toDateString(),
                $d->batch?->name ?? '-',
                number_format($d->total_eggs_produced),
                number_format($d->hdep_percent, 2) . '%',
                number_format($d->damage_pct, 2) . '%',
            ])->all();

        return [
            'columns' => ['Date', 'Batch', 'Total Eggs', 'HDEP %', 'Damage %'],
            'rows' => $rows,
        ];
    }
}
