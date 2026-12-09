<?php

namespace App\Filament\Widgets;

use App\Models\PoultryBatch;
use Filament\Widgets\ChartWidget;

class FlockByShedChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected ?string $heading = 'Live Birds by Shed (Awash Sebat)';

    protected ?string $maxHeight = '260px';

    protected function getData(): array
    {
        $rows = PoultryBatch::query()
            ->join('poultry_sheds as s', 's.id', '=', 'poultry_batches.shed_id')
            ->where('poultry_batches.status', 'Active')
            ->groupBy('s.shed_name')
            ->selectRaw('s.shed_name, COALESCE(SUM(poultry_batches.current_bird_count), 0) as birds')
            ->orderBy('s.shed_name')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Live Birds',
                    'data' => $rows->pluck('birds')->map(fn ($v) => (int) $v)->all(),
                    'backgroundColor' => [
                        '#059669',
                        '#d97706',
                        '#0284c7',
                        '#7c3aed',
                        '#e11d48',
                    ],
                ],
            ],
            'labels' => $rows->pluck('shed_name')->all(),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
