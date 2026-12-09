<?php

namespace App\Filament\Resources\PoultryBatches\Tables;

use App\Models\PoultryBatch;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PoultryBatchesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('shed.shed_name')->label('Shed')->searchable(),
                TextColumn::make('breed.breed_name')->label('Breed')->searchable(),
                TextColumn::make('status')->badge()->color(fn (string $state): string => $state === 'Active' ? 'success' : 'gray'),
                TextColumn::make('flock_source')->badge(),
                TextColumn::make('initial_bird_count')->numeric()->sortable(),
                TextColumn::make('current_bird_count')->numeric()->sortable(),
                TextColumn::make('total_mortality')->numeric()->sortable(),
                TextColumn::make('cumulative_feed_kg')->numeric(2)->sortable(),
                TextColumn::make('fcr')->numeric(3)->sortable(),
                TextColumn::make('cfcr')->numeric(3)->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('close')
                    ->label('Close Batch')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->visible(fn (PoultryBatch $record): bool => $record->status !== 'Closed')
                    ->action(function (PoultryBatch $record): void {
                        $record->closeBatch();
                        Notification::make()->title("Batch {$record->name} closed")->success()->send();
                    }),
                Action::make('growing_charge')
                    ->label('Calc Growing Charge')
                    ->color('info')
                    ->visible(fn (PoultryBatch $record): bool => $record->flock_source === 'Contract')
                    ->action(function (PoultryBatch $record): void {
                        $amt = $record->calculateGrowingCharge();
                        Notification::make()->title('Growing Charge: ' . number_format($amt, 2) . ' ETB')->success()->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
