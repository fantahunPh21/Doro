<?php

namespace App\Reports;

use App\Models\PoultryDailyLog;

class FeedConsumptionReport implements ReportInterface
{
    public static function key(): string
    {
        return 'feed_consumption';
    }

    public static function label(): string
    {
        return 'Poultry Feed Consumption Report';
    }

    public function run(?int $batchId = null, ?string $fromDate = null, ?string $toDate = null): array
    {
        $rows = PoultryDailyLog::with(['batch', 'feedItem'])
            ->where('docstatus', 1)
            ->where('feed_consumed_kg', '>', 0)
            ->when($batchId, fn ($q) => $q->where('batch_id', $batchId))
            ->when($fromDate, fn ($q) => $q->whereDate('log_date', '>=', $fromDate))
            ->when($toDate, fn ($q) => $q->whereDate('log_date', '<=', $toDate))
            ->orderByDesc('log_date')
            ->get()
            ->map(fn ($d) => [
                $d->log_date?->toDateString(),
                $d->batch?->name ?? '-',
                $d->feedItem?->item_code ?? '-',
                number_format($d->feed_consumed_kg, 2),
                number_format($d->feed_per_bird_g, 2),
                $d->std_feed_per_bird_g !== null ? number_format($d->std_feed_per_bird_g, 2) : '-',
            ])->all();

        return [
            'columns' => ['Date', 'Batch', 'Feed Item', 'Consumed (Kg)', 'Feed/Bird (g)', 'Std Feed/Bird (g)'],
            'rows' => $rows,
        ];
    }
}
