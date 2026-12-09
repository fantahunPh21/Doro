<?php

namespace App\Reports;

use Illuminate\Support\Facades\DB;

class CompareFormulaReport implements ReportInterface
{
    public static function key(): string
    {
        return 'compare_formula';
    }

    public static function label(): string
    {
        return 'Poultry Compare Formula Report';
    }

    public function run(?int $batchId = null, ?string $fromDate = null, ?string $toDate = null): array
    {
        $rows = DB::table('poultry_feed_formula_ingredients as fi')
            ->join('poultry_feed_formulas as f', 'f.id', '=', 'fi.formula_id')
            ->join('items as i', 'i.id', '=', 'fi.raw_material_id')
            ->orderBy('f.feed_name')
            ->orderByDesc('fi.quantity_kg')
            ->select('f.feed_name', 'f.batch_size_kg', 'i.item_code', 'i.item_name', 'fi.category', 'fi.quantity_kg', 'fi.percentage')
            ->get()
            ->map(fn ($r) => [
                $r->feed_name,
                number_format((float) $r->batch_size_kg, 1),
                $r->item_code . ' - ' . $r->item_name,
                $r->category,
                number_format((float) $r->quantity_kg, 2),
                number_format((float) $r->percentage, 2) . '%',
            ])->all();

        return [
            'columns' => ['Formula', 'Batch Size (Kg)', 'Ingredient', 'Category', 'Qty (Kg)', 'Inclusion %'],
            'rows' => $rows,
        ];
    }
}
