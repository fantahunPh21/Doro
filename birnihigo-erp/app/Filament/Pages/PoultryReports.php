<?php

namespace App\Filament\Pages;

use App\Models\Bin;
use App\Models\PoultryBatch;
use App\Models\PoultryColdChainCheckpoint;
use App\Models\PoultryDailyLog;
use App\Models\PoultryFeedProduction;
use App\Models\PoultryHatch;
use App\Models\PoultryOrganicFertilizer;
use App\Models\PoultryProcessingBatch;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\DB;
use UnitEnum;

class PoultryReports extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static string|UnitEnum|null $navigationGroup = 'Reports';

    protected static ?string $navigationLabel = 'Poultry & ERP Reports';

    protected static ?string $title = 'Birnihigo Poultry & ERP Reports';

    protected string $view = 'filament.pages.poultry-reports';

    public string $selectedReport = 'batch_analysis';

    public ?int $batchId = null;

    public ?string $fromDate = null;

    public ?string $toDate = null;

    public function downloadCsv()
    {
        $report = $this->reportData;
        $filename = $this->selectedReport . '-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($report): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $report['columns']);
            foreach ($report['rows'] as $row) {
                fputcsv($handle, $row);
            }
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    public function getReportOptions(): array
    {
        return [
            'batch_analysis' => 'Poultry Batch Analysis',
            'mortality_report' => 'Poultry Mortality Report',
            'feed_consumption' => 'Poultry Feed Consumption Report',
            'bodyweight_report' => 'Poultry Bodyweight Report',
            'egg_production' => 'Poultry Egg Production Report',
            'net_egg_stock' => 'Poultry Net Egg Stock Report',
            'growing_charges' => 'Poultry Growing Charges',
            'chick_stock' => 'Poultry Chick Stock',
            'feed_production' => 'Poultry Feed Production Summary',
            'compare_formula' => 'Poultry Compare Formula Report',
            'processing_cold_chain' => 'Poultry Processing & Cold Chain Traceability',
            'organic_fertilizer' => 'Poultry Organic Fertilizer Summary',
            'bin_balance' => 'Inventory Bin Balance (ERP)',
        ];
    }

    public function getBatchesProperty(): array
    {
        return PoultryBatch::query()->orderByDesc('id')->pluck('name', 'id')->all();
    }

    public function getReportDataProperty(): array
    {
        return match ($this->selectedReport) {
            'mortality_report' => $this->mortalityReport(),
            'feed_consumption' => $this->feedConsumptionReport(),
            'bodyweight_report' => $this->bodyweightReport(),
            'egg_production' => $this->eggProductionReport(),
            'net_egg_stock' => $this->netEggStockReport(),
            'growing_charges' => $this->growingChargesReport(),
            'chick_stock' => $this->chickStockReport(),
            'feed_production' => $this->feedProductionReport(),
            'compare_formula' => $this->compareFormulaReport(),
            'processing_cold_chain' => $this->processingColdChainReport(),
            'organic_fertilizer' => $this->organicFertilizerReport(),
            'bin_balance' => $this->binBalanceReport(),
            default => $this->batchAnalysisReport(),
        };
    }

    protected function batchAnalysisReport(): array
    {
        $rows = PoultryBatch::with(['shed', 'breed'])
            ->when($this->batchId, fn ($q) => $q->whereKey($this->batchId))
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

    protected function mortalityReport(): array
    {
        $rows = DB::table('poultry_daily_log_mortality_entries as m')
            ->join('poultry_daily_logs as d', 'd.id', '=', 'm.daily_log_id')
            ->join('poultry_batches as b', 'b.id', '=', 'd.batch_id')
            ->where('d.docstatus', 1)
            ->when($this->batchId, fn ($q) => $q->where('d.batch_id', $this->batchId))
            ->when($this->fromDate, fn ($q) => $q->whereDate('d.log_date', '>=', $this->fromDate))
            ->when($this->toDate, fn ($q) => $q->whereDate('d.log_date', '<=', $this->toDate))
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

    protected function feedConsumptionReport(): array
    {
        $rows = PoultryDailyLog::with(['batch', 'feedItem'])
            ->where('docstatus', 1)
            ->where('feed_consumed_kg', '>', 0)
            ->when($this->batchId, fn ($q) => $q->where('batch_id', $this->batchId))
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

    protected function bodyweightReport(): array
    {
        $rows = PoultryDailyLog::with('batch')
            ->where('docstatus', 1)
            ->where('average_body_weight_g', '>', 0)
            ->when($this->batchId, fn ($q) => $q->where('batch_id', $this->batchId))
            ->orderByDesc('log_date')
            ->get()
            ->map(fn ($d) => [
                $d->log_date?->toDateString(),
                $d->batch?->name ?? '-',
                number_format($d->average_body_weight_g, 1),
                $d->std_body_weight_g !== null ? number_format($d->std_body_weight_g, 1) : '-',
            ])->all();

        return [
            'columns' => ['Date', 'Batch', 'Avg Body Weight (g)', 'Std Body Weight (g)'],
            'rows' => $rows,
        ];
    }

    protected function eggProductionReport(): array
    {
        $rows = PoultryDailyLog::with('batch')
            ->where('docstatus', 1)
            ->where('total_eggs_produced', '>', 0)
            ->when($this->batchId, fn ($q) => $q->where('batch_id', $this->batchId))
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

    protected function netEggStockReport(): array
    {
        $produced = DB::table('poultry_daily_log_egg_entries as e')
            ->join('poultry_daily_logs as d', 'd.id', '=', 'e.daily_log_id')
            ->join('poultry_batches as b', 'b.id', '=', 'd.batch_id')
            ->where('d.docstatus', 1)
            ->when($this->batchId, fn ($q) => $q->where('d.batch_id', $this->batchId))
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

    protected function compareFormulaReport(): array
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

    protected function growingChargesReport(): array
    {
        $rows = PoultryBatch::with(['farmer', 'growingChargeScheme'])
            ->where('flock_source', 'Contract')
            ->when($this->batchId, fn ($q) => $q->whereKey($this->batchId))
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

    protected function chickStockReport(): array
    {
        $rows = PoultryHatch::with('hatchery')
            ->whereNotNull('actual_chicks')
            ->get()
            ->map(function ($h) {
                $transferred = (int) $h->transfers()->where('docstatus', 1)->sum('quantity');

                return [
                    $h->name,
                    $h->hatchery?->hatchery_name ?? '-',
                    number_format((int) $h->actual_chicks),
                    number_format($transferred),
                    number_format(((int) $h->actual_chicks) - $transferred),
                ];
            })->all();

        return [
            'columns' => ['Hatch', 'Hatchery', 'Actual Chicks', 'Transferred', 'Balance'],
            'rows' => $rows,
        ];
    }

    protected function feedProductionReport(): array
    {
        $rows = PoultryFeedProduction::with(['formula', 'workOrder'])
            ->orderByDesc('production_date')
            ->get()
            ->map(fn ($p) => [
                $p->name,
                $p->production_date?->toDateString(),
                $p->formula?->feed_name ?? '-',
                number_format($p->planned_qty_kg, 2),
                $p->actual_output_kg !== null ? number_format($p->actual_output_kg, 2) : '-',
                $p->yield_percent !== null ? number_format($p->yield_percent, 2) . '%' : '-',
                $p->workOrder?->name ?? '-',
            ])->all();

        return [
            'columns' => ['Production', 'Date', 'Formula', 'Planned (Kg)', 'Actual (Kg)', 'Yield %', 'Work Order'],
            'rows' => $rows,
        ];
    }

    protected function processingColdChainReport(): array
    {
        $rows = PoultryProcessingBatch::with(['batch.breed', 'batch.shed'])
            ->where('docstatus', 1)
            ->when($this->batchId, fn ($q) => $q->where('batch_id', $this->batchId))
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

    protected function organicFertilizerReport(): array
    {
        $rows = PoultryOrganicFertilizer::with(['batch', 'shed'])
            ->where('docstatus', 1)
            ->when($this->batchId, fn ($q) => $q->where('batch_id', $this->batchId))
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

    protected function binBalanceReport(): array
    {
        $rows = Bin::with(['item.stockUom', 'warehouse'])
            ->where('actual_qty', '!=', 0)
            ->get()
            ->map(fn ($b) => [
                $b->item?->item_code ?? '-',
                $b->item?->item_name ?? '-',
                $b->warehouse?->full_name ?? '-',
                number_format($b->actual_qty, 2),
                $b->item?->stockUom?->uom_name ?? '-',
                number_format($b->valuation_rate, 2),
                number_format($b->stock_value, 2),
            ])->all();

        return [
            'columns' => ['Item Code', 'Item Name', 'Warehouse', 'Actual Qty', 'UOM', 'Valuation Rate', 'Stock Value (ETB)'],
            'rows' => $rows,
        ];
    }
}
