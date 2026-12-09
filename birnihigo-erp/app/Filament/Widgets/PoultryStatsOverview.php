<?php

namespace App\Filament\Widgets;

use App\Models\PoultryBatch;
use App\Models\PoultryDailyLog;
use App\Models\PoultryFeedFormula;
use App\Models\PoultryVaccinationDue;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PoultryStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $today = now()->toDateString();

        $batchStats = PoultryBatch::where('status', 'Active')
            ->selectRaw('COUNT(*) as cnt, COALESCE(SUM(current_bird_count), 0) as birds')
            ->first();

        $logStats = PoultryDailyLog::where('docstatus', 1)
            ->whereDate('log_date', $today)
            ->selectRaw('COALESCE(SUM(total_eggs_produced), 0) as eggs, COALESCE(SUM(feed_consumed_kg), 0) as feed, COALESCE(SUM(mortality_count), 0) as mort, COALESCE(SUM(cull_count), 0) as cull')
            ->first();

        $activeBatches = (int) ($batchStats->cnt ?? 0);
        $activeBirds = (int) ($batchStats->birds ?? 0);
        $pendingVax = PoultryVaccinationDue::where('status', 'Pending')->count();
        $activeFormulas = PoultryFeedFormula::where('is_active', true)->count();
        $eggsToday = (int) ($logStats->eggs ?? 0);
        $feedToday = (float) ($logStats->feed ?? 0);
        $mortalityToday = (int) ($logStats->mort ?? 0);
        $culledToday = (int) ($logStats->cull ?? 0);

        return [
            Stat::make('Active Batches', $activeBatches)
                ->description('Awash Sebat & Contract flocks')
                ->descriptionIcon(Heroicon::OutlinedHomeModern)
                ->color('success'),
            Stat::make('Total Active Birds', number_format($activeBirds))
                ->description('Live flock inventory')
                ->descriptionIcon(Heroicon::OutlinedSparkles)
                ->color('primary'),
            Stat::make('Pending Vaccinations', $pendingVax)
                ->description('Scheduled dues awaiting closure')
                ->descriptionIcon(Heroicon::OutlinedShieldCheck)
                ->color($pendingVax > 0 ? 'warning' : 'success'),
            Stat::make('Active Feed Formulas', $activeFormulas)
                ->description('6 t/hr Awash Feed Mill')
                ->descriptionIcon(Heroicon::OutlinedBeaker)
                ->color('info'),
            Stat::make('Eggs Produced Today', number_format($eggsToday))
                ->description('Submitted daily logs')
                ->descriptionIcon(Heroicon::OutlinedSun),
            Stat::make('Feed Consumed Today (Kg)', number_format($feedToday, 1))
                ->description('Posted to ERP stock')
                ->descriptionIcon(Heroicon::OutlinedScale)
                ->color('info'),
            Stat::make('Mortality Today', number_format($mortalityToday))
                ->description('Cause-coded flock loss')
                ->descriptionIcon(Heroicon::OutlinedExclamationTriangle)
                ->color($mortalityToday > 0 ? 'danger' : 'success'),
            Stat::make('Culled Today', number_format($culledToday))
                ->description('Removed from active sheds')
                ->descriptionIcon(Heroicon::OutlinedMinusCircle),
        ];
    }
}
