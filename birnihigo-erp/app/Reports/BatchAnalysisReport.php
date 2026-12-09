<?php

namespace App\Reports;

use App\Models\PoultryBatch;

class BatchAnalysisReport implements ReportInterface
{
    public static function key(): string
    {
        return 'batch_analysis';
    }

    public static function label(): string
    {
        return 'Poultry Batch Analysis';
    }

    public function run(?int $batchId = null, ?string $fromDate = null, ?string $toDate = null): array
    {
        $rows = PoultryBatch::with(['shed', 'breed'])
            ->when($batchId, fn ($q) => $q->whereKey($batchId))
            ->orderByDesc('start_date')
            ->get()
            ->map(fn ($b) => [
                $b->name,
                $b->shed?->shed_name ?? '-',
                $b->breed?->breed_name ?? '-',
                $b->status,
                $b->flock_source,
                number_format($b->initial_bird_count),
                number_format($b->current_bird_count),
                number_format($b->total_mortality),
                number_format($b->cumulative_feed_kg, 2),
                number_format($b->fcr, 3),
                number_format($b->cfcr, 3),
            ])->all();

        return [
            'columns' => ['Batch', 'Shed', 'Breed', 'Status', 'Source', 'Initial Birds', 'Current Birds', 'Mortality', 'Feed (Kg)', 'FCR', 'CFCR'],
            'rows' => $rows,
        ];
    }
}
