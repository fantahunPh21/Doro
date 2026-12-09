<?php

namespace App\Reports;

use App\Models\PoultryBatch;

class GrowingChargesReport implements ReportInterface
{
    public static function key(): string
    {
        return 'growing_charges';
    }

    public static function label(): string
    {
        return 'Poultry Growing Charges';
    }

    public function run(?int $batchId = null, ?string $fromDate = null, ?string $toDate = null): array
    {
        $rows = PoultryBatch::with(['farmer', 'growingChargeScheme'])
            ->where('flock_source', 'Contract')
            ->when($batchId, fn ($q) => $q->whereKey($batchId))
            ->get()
            ->map(fn ($b) => [
                $b->name,
                $b->farmer?->farmer_name ?? '-',
                $b->growingChargeScheme?->scheme_name ?? '-',
                number_format($b->current_bird_count),
                number_format($b->growing_charge_amount, 2),
            ])->all();

        return [
            'columns' => ['Batch', 'Farmer', 'Scheme', 'Current Birds', 'Growing Charge (ETB)'],
            'rows' => $rows,
        ];
    }
}
