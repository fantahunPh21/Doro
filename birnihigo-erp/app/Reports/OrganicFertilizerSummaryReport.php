<?php

namespace App\Reports;

use App\Models\PoultryOrganicFertilizer;

class OrganicFertilizerSummaryReport implements ReportInterface
{
    public static function key(): string
    {
        return 'organic_fertilizer';
    }

    public static function label(): string
    {
        return 'Poultry Organic Fertilizer Summary';
    }

    public function run(?int $batchId = null, ?string $fromDate = null, ?string $toDate = null): array
    {
        $rows = PoultryOrganicFertilizer::with(['batch', 'shed'])
            ->where('docstatus', 1)
            ->when($batchId, fn ($q) => $q->where('batch_id', $batchId))
            ->orderByDesc('collection_date')
            ->get()
            ->map(fn ($f) => [
                $f->name,
                $f->collection_date?->toDateString(),
                $f->batch?->name ?? '-',
                $f->shed?->shed_name ?? '-',
                number_format($f->raw_litter_kg, 2),
                number_format($f->processed_fertilizer_kg, 2),
                number_format($f->conversion_yield_pct, 1) . '%',
                $f->status,
            ])->all();

        return [
            'columns' => ['Fertilizer Batch', 'Date', 'Flock Batch', 'Shed', 'Raw Litter (Kg)', 'Processed (Kg)', 'Yield %', 'Status'],
            'rows' => $rows,
        ];
    }
}
