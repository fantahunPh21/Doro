<?php

namespace App\Filament\Widgets;

use App\Models\PoultryDailyLog;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class FeedAndMortalityChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected ?string $heading = '7-Day Feed Consumed (Kg) & Mortality';

    protected ?string $maxHeight = '260px';

    protected function getData(): array
    {
        $start = now()->subDays(6)->startOfDay();
        $rows = PoultryDailyLog::query()
            ->where('docstatus', 1)
            ->whereDate('log_date', '>=', $start->toDateString())
            ->groupBy('log_date')
            ->selectRaw('DATE(log_date) as d, COALESCE(SUM(feed_consumed_kg), 0) as feed, COALESCE(SUM(mortality_count), 0) as mort')
            ->get()
            ->keyBy('d');

        $labels = [];
        $feedData = [];
        $mortData = [];

        for ($i = 6; $i >= 0; $i--) {
            $day = Carbon::today()->subDays($i);
            $key = $day->toDateString();
            $labels[] = $day->format('M d');
            $feedData[] = round((float) ($rows->get($key)->feed ?? 0), 1);
            $mortData[] = (int) ($rows->get($key)->mort ?? 0);
        }

        return [
            'datasets' => [
                [
                    'label' => 'Feed Consumed (Kg)',
                    'data' => $feedData,
                    'backgroundColor' => 'rgba(5, 150, 105, 0.75)',
                    'borderColor' => '#059669',
                    'borderWidth' => 1,
                ],
                [
                    'label' => 'Mortality (Birds)',
                    'data' => $mortData,
                    'backgroundColor' => 'rgba(220, 38, 38, 0.75)',
                    'borderColor' => '#dc2626',
                    'borderWidth' => 1,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
