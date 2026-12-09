<?php

namespace App\Reports;

use Illuminate\Support\Facades\DB;

class VaccinationReport implements ReportInterface
{
    public static function key(): string
    {
        return 'vaccination_report';
    }

    public static function label(): string
    {
        return 'Poultry Vaccination Report';
    }

    public function run(?int $batchId = null, ?string $fromDate = null, ?string $toDate = null): array
    {
        $rows = DB::table('poultry_vaccination_dues as d')
            ->join('poultry_batches as b', 'b.id', '=', 'd.batch_id')
            ->leftJoin('poultry_sheds as s', 's.id', '=', 'b.shed_id')
            ->leftJoin('poultry_vaccination_records as r', function ($join): void {
                $join->on('r.vaccination_due_id', '=', 'd.id')->where('r.docstatus', '=', 1);
            })
            ->when($batchId, fn ($q) => $q->where('d.batch_id', $batchId))
            ->when($fromDate, fn ($q) => $q->whereDate('d.due_date', '>=', $fromDate))
            ->when($toDate, fn ($q) => $q->whereDate('d.due_date', '<=', $toDate))
            ->orderBy('d.due_date')
            ->select(
                'd.due_date',
                'b.name as batch',
                's.shed_name',
                'd.vaccine_name',
                'd.route',
                'd.dosage',
                'd.status',
                'r.vaccination_date',
                'r.administered_by'
            )
            ->get()
            ->map(fn ($r) => [
                $r->due_date,
                $r->batch,
                $r->shed_name ?? '-',
                $r->vaccine_name,
                $r->route ?? '-',
                $r->dosage ?? '-',
                $r->status,
                $r->vaccination_date ?? '-',
                $r->administered_by ?? '-',
            ])->all();

        return [
            'columns' => ['Due Date', 'Batch', 'Shed', 'Vaccine', 'Route', 'Dosage', 'Status', 'Administered Date', 'Administered By'],
            'rows' => $rows,
        ];
    }
}
