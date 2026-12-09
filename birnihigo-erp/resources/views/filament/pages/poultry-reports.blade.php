<x-filament-panels::page>
    <style>
        .birnihigo-report-table { width: 100%; border-collapse: collapse; font-size: 0.875rem; }
        .birnihigo-report-table thead th { background: rgba(5, 150, 105, 0.08); padding: 0.75rem 1rem; text-align: left; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; border-bottom: 1px solid rgba(128, 128, 128, 0.2); white-space: nowrap; }
        .birnihigo-report-table tbody td { padding: 0.65rem 1rem; border-bottom: 1px solid rgba(128, 128, 128, 0.12); white-space: nowrap; }
        .birnihigo-report-table tbody tr:hover { background: rgba(5, 150, 105, 0.04); }
    </style>
    <div style="display: flex; flex-direction: column; gap: 1.5rem;">
        <x-filament::section
            heading="Report Filters"
            description="Select any Birnihigo Poultry, Cold-Chain, or ERP Inventory report and export to CSV."
        >
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 1rem; align-items: end;">
                <div>
                    <label class="fi-fo-field-wrp-label inline-flex items-center gap-x-3 mb-1.5 text-sm font-medium">
                        Report
                    </label>
                    <x-filament::input.wrapper>
                        <x-filament::input.select wire:model.live="selectedReport">
                            @foreach($this->getReportOptions() as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </x-filament::input.select>
                    </x-filament::input.wrapper>
                </div>

                <div>
                    <label class="fi-fo-field-wrp-label inline-flex items-center gap-x-3 mb-1.5 text-sm font-medium">
                        Flock Batch
                    </label>
                    <x-filament::input.wrapper>
                        <x-filament::input.select wire:model.live="batchId">
                            <option value="">All Batches</option>
                            @foreach($this->batches as $id => $name)
                                <option value="{{ $id }}">{{ $name }}</option>
                            @endforeach
                        </x-filament::input.select>
                    </x-filament::input.wrapper>
                </div>

                <div>
                    <label class="fi-fo-field-wrp-label inline-flex items-center gap-x-3 mb-1.5 text-sm font-medium">
                        From Date
                    </label>
                    <x-filament::input.wrapper>
                        <x-filament::input type="date" wire:model.live="fromDate" />
                    </x-filament::input.wrapper>
                </div>

                <div>
                    <label class="fi-fo-field-wrp-label inline-flex items-center gap-x-3 mb-1.5 text-sm font-medium">
                        To Date
                    </label>
                    <x-filament::input.wrapper>
                        <x-filament::input type="date" wire:model.live="toDate" />
                    </x-filament::input.wrapper>
                </div>

                <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                    <x-filament::button wire:click="downloadExcel" icon="heroicon-o-table-cells" color="success">
                        Excel
                    </x-filament::button>
                    <x-filament::button wire:click="downloadPdf" icon="heroicon-o-document-arrow-down" color="danger">
                        PDF
                    </x-filament::button>
                    <x-filament::button wire:click="downloadCsv" icon="heroicon-o-arrow-down-tray" color="gray">
                        CSV
                    </x-filament::button>
                </div>
            </div>
        </x-filament::section>

        @php($report = $this->reportData)
        <x-filament::section :heading="$this->getReportOptions()[$this->selectedReport] ?? 'Report Results'">
            <div style="overflow-x: auto;">
                <table class="birnihigo-report-table">
                    <thead>
                        <tr>
                            @foreach($report['columns'] as $col)
                                <th>{{ $col }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($report['rows'] as $row)
                            <tr>
                                @foreach($row as $cell)
                                    <td>{{ $cell }}</td>
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ count($report['columns']) }}" style="text-align: center; padding: 2rem; opacity: 0.65;">
                                    No records found for the selected filters.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-filament::section>
    </div>
</x-filament-panels::page>
