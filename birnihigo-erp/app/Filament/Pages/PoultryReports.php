<?php

namespace App\Filament\Pages;

use App\Models\PoultryBatch;
use App\Models\PoultrySettings;
use App\Reports\BatchAnalysisReport;
use App\Reports\BinBalanceReport;
use App\Reports\BodyweightReport;
use App\Reports\ChickStockReport;
use App\Reports\CompareFormulaReport;
use App\Reports\EggProductionReport;
use App\Reports\FeedConsumptionReport;
use App\Reports\FeedProductionSummaryReport;
use App\Reports\GrowingChargesReport;
use App\Reports\MortalityReport;
use App\Reports\NetEggStockReport;
use App\Reports\OrganicFertilizerSummaryReport;
use App\Reports\ProcessingColdChainReport;
use App\Reports\ReportInterface;
use App\Reports\VaccinationReport;
use BackedEnum;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Writer;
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

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user ? ($user->hasRole('System Manager') || $user->can('access:poultry_reports')) : false;
    }

    /** @var array<int, class-string<ReportInterface>> */
    protected static array $reports = [
        BatchAnalysisReport::class,
        MortalityReport::class,
        FeedConsumptionReport::class,
        BodyweightReport::class,
        EggProductionReport::class,
        NetEggStockReport::class,
        GrowingChargesReport::class,
        ChickStockReport::class,
        FeedProductionSummaryReport::class,
        CompareFormulaReport::class,
        VaccinationReport::class,
        ProcessingColdChainReport::class,
        OrganicFertilizerSummaryReport::class,
        BinBalanceReport::class,
    ];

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

    public function downloadExcel()
    {
        $report = $this->reportData;
        $filename = $this->selectedReport . '-' . now()->format('Y-m-d') . '.xlsx';
        $tempPath = tempnam(sys_get_temp_dir(), 'birnihigo_xlsx_') . '.xlsx';

        $writer = new Writer();
        $writer->openToFile($tempPath);
        $writer->addRow(Row::fromValues($report['columns']));
        foreach ($report['rows'] as $row) {
            $writer->addRow(Row::fromValues(array_map(fn ($v) => is_bool($v) ? ($v ? 'Yes' : 'No') : (string) ($v ?? ''), $row)));
        }
        $writer->close();

        return response()->download($tempPath, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    public function downloadPdf()
    {
        $report = $this->reportData;
        $title = $this->getReportOptions()[$this->selectedReport] ?? 'Birnihigo Report';
        $companyName = PoultrySettings::query()->with('company')->first()?->company?->company_name
            ?? 'Birnihigo Integrated Farms PLC';
        $filename = $this->selectedReport . '-' . now()->format('Y-m-d') . '.pdf';

        $pdf = Pdf::loadView('reports.pdf', [
            'title' => $title,
            'companyName' => $companyName,
            'generatedAt' => now()->format('Y-m-d H:i'),
            'columns' => $report['columns'],
            'rows' => $report['rows'],
        ])->setPaper('a4', 'landscape');

        return response()->streamDownload(
            fn () => print ($pdf->output()),
            $filename,
            ['Content-Type' => 'application/pdf']
        );
    }

    public function getReportOptions(): array
    {
        $options = [];
        foreach (self::$reports as $reportClass) {
            $options[$reportClass::key()] = $reportClass::label();
        }

        return $options;
    }

    public function getBatchesProperty(): array
    {
        return PoultryBatch::query()->orderByDesc('id')->pluck('name', 'id')->all();
    }

    public function getReportDataProperty(): array
    {
        foreach (self::$reports as $reportClass) {
            if ($reportClass::key() === $this->selectedReport) {
                return app($reportClass)->run($this->batchId, $this->fromDate, $this->toDate);
            }
        }

        return app(BatchAnalysisReport::class)->run($this->batchId, $this->fromDate, $this->toDate);
    }
}
