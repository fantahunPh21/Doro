<?php

namespace App\Reports;

use Illuminate\Support\Facades\DB;

class MortalityReport implements ReportInterface
{
    public static function key(): string
    {
        return 'mortality_report';
    }

    public static function label(): string
    {
        return 'Poultry Mortality Report';
    }

    public function run(?int $batchId = null, ?string $fromDate = null, ?string $toDate = null): array
    {
        $rows = DB::table('poultry_daily_log_mortality_entries as m')
            ->join('poultry_daily_logs as d', 'd.id', '=', 'm.daily_log_id')
            ->join('poultry_batches as b', 'b.id', '=', 'd.batch_id')
            ->where('d.docstatus', 1)
            ->when($batchId, fn ($q) => $q->where('d.batch_id', $batchId))
            ->when($fromDate, fn ($q) => $q->whereDate('d.log_date', '>=', $fromDate))
            ->when($toDate, fn ($q) => $q->whereDate('d.log_date', '<=', $toDate))
            ->orderByDesc('d.log_date')
            ->select('d.log_date', 'b.name as batch', 'm.cause', 'm.count', 'd.daily_mortality_pct')
            ->get()
            ->map(fn ($r) => [$r->log_date, $r->batch, $r->cause, $r->count, number_format((float) $r->daily_mortality_pct, 2) . '%'])
            ->all();

        return [
            'columns' => ['Date', 'Batch', 'Cause', 'Count', 'Daily Mortality %'],
            'rows' => $rows,
        ];
    }
}
