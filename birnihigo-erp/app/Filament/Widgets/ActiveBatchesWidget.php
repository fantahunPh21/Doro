<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\PoultryBatches\PoultryBatchResource;
use App\Models\PoultryBatch;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class ActiveBatchesWidget extends TableWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Active Flock Performance (Awash Sebat & Partners)';

    public function table(Table $table): Table
    {
        return $table
            ->query(PoultryBatch::query()->with(['shed', 'breed'])->where('status', 'Active')->latest())
            ->columns([
                TextColumn::make('name')
                    ->label('Batch')
                    ->weight('bold')
                    ->url(fn (PoultryBatch $record): string => PoultryBatchResource::getUrl('edit', ['record' => $record])),
                TextColumn::make('shed.shed_name')->label('Shed'),
                TextColumn::make('breed.breed_name')->label('Breed')->badge(),
                TextColumn::make('flock_source')->label('Source')->badge(),
                TextColumn::make('current_bird_count')->label('Live Birds')->numeric(),
                TextColumn::make('total_mortality')->label('Mortality')->numeric(),
                TextColumn::make('cumulative_feed_kg')->label('Feed (Kg)')->numeric(2),
                TextColumn::make('fcr')->label('FCR')->numeric(3),
                TextColumn::make('cfcr')->label('CFCR')->numeric(3),
            ])
            ->paginated([5, 10]);
    }
}
