<?php

namespace App\Reports;

use App\Models\PoultryColdChainCheckpoint;
use App\Models\PoultryProcessingBatch;

class ProcessingColdChainReport implements ReportInterface
{
    public static function key(): string
    {
        return 'processing_cold_chain';
    }

    public static function label(): string
    {
        return 'Poultry Processing & Cold Chain Traceability';
    }

    public function run(?int $batchId = null, ?string $fromDate = null, ?string $toDate = null): array
    {
        $rows = PoultryProcessingBatch::with(['batch.breed', 'batch.shed'])
            ->where('docstatus', 1)
            ->when($batchId, fn ($q) => $q->where('batch_id', $batchId))
            ->orderByDesc('processing_date')
            ->get()
            ->map(function ($p) {
                $cp = PoultryColdChainCheckpoint::where('processing_batch_id', $p->id)
                    ->orderByDesc('checkpoint_time')
                    ->first();

                return [
                    $p->name,
                    $p->processing_date?->toDateString(),
                    $p->batch?->name ?? '-',
                    $p->batch?->breed?->breed_name ?? '-',
                    number_format($p->birds_processed),
                    number_format($p->total_output_kg, 2),
                    number_format($p->dressing_yield_pct, 1) . '%',
                    $p->halal_certified ? 'Yes' : 'No',
                    $p->haccp_cleared ? 'Yes' : 'No',
                    $cp?->stage ?? '-',
                    $cp?->location ?? '-',
                    $cp !== null ? number_format($cp->temperature_c, 1) . ' °C' : '-',
                    $cp?->haccp_status ?? '-',
                ];
            })->all();

        return [
            'columns' => ['Processing Batch', 'Date', 'Flock Batch', 'Breed', 'Birds', 'Dressed (Kg)', 'Yield %', 'Halal', 'HACCP', 'Cold Stage', 'Location', 'Temp', 'Cold Status'],
            'rows' => $rows,
        ];
    }
}
