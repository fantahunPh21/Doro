<?php

namespace App\Reports;

use Illuminate\Support\Facades\DB;

class NetEggStockReport implements ReportInterface
{
    public static function key(): string
    {
        return 'net_egg_stock';
    }

    public static function label(): string
    {
        return 'Poultry Net Egg Stock Report';
    }

    public function run(?int $batchId = null, ?string $fromDate = null, ?string $toDate = null): array
    {
        $produced = DB::table('poultry_daily_log_egg_entries as e')
            ->join('poultry_daily_logs as d', 'd.id', '=', 'e.daily_log_id')
            ->join('poultry_batches as b', 'b.id', '=', 'd.batch_id')
            ->where('d.docstatus', 1)
            ->when($batchId, fn ($q) => $q->where('d.batch_id', $batchId))
            ->groupBy('d.batch_id', 'b.name', 'e.grade')
            ->selectRaw('d.batch_id, b.name as batch, e.grade, COALESCE(SUM(e.production_count), 0) as produced')
            ->get();

        $soldMap = DB::table('poultry_egg_sale_items as i')
            ->join('poultry_egg_sales as s', 's.id', '=', 'i.egg_sale_id')
            ->where('s.docstatus', 1)
            ->groupBy('s.batch_id', 'i.grade')
            ->selectRaw('s.batch_id, i.grade, COALESCE(SUM(i.quantity), 0) as sold')
            ->get()
            ->keyBy(fn ($r) => "{$r->batch_id}|{$r->grade}");

        $rows = $produced->map(function ($r) use ($soldMap) {
            $sold = (int) ($soldMap->get("{$r->batch_id}|{$r->grade}")->sold ?? 0);
            $prod = (int) $r->produced;

            return [$r->batch, $r->grade, number_format($prod), number_format($sold), number_format($prod - $sold)];
        })->all();

        return [
            'columns' => ['Batch', 'Egg Grade', 'Produced', 'Sold', 'Net Stock'],
            'rows' => $rows,
        ];
    }
}
