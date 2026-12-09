<?php

namespace App\Filament\Resources\PoultryDailyLogs\Tables;

use App\Models\PoultryDailyLog;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PoultryDailyLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('batch.name')->label('Batch')->searchable(),
                TextColumn::make('log_date')->date()->sortable(),
                TextColumn::make('mortality_count')->numeric(),
                TextColumn::make('cull_count')->numeric(),
                TextColumn::make('feed_consumed_kg')->numeric(2),
                TextColumn::make('total_eggs_produced')->numeric(),
                TextColumn::make('docstatus')
                    ->label('Status')
                    ->formatStateUsing(fn (int $state): string => match ($state) {
                        1 => 'Submitted',
                        2 => 'Cancelled',
                        default => 'Draft',
                    })
                    ->badge()
                    ->color(fn (int $state): string => match ($state) {
                        1 => 'success',
                        2 => 'danger',
                        default => 'warning',
                    }),
            ])
            ->recordActions([
                EditAction::make()->visible(fn (PoultryDailyLog $record): bool => $record->docstatus === 0),
                Action::make('submit')
                    ->label('Submit')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (PoultryDailyLog $record): bool => $record->docstatus === 0)
                    ->action(function (PoultryDailyLog $record): void {
                        $record->submit();
                        Notification::make()->title("Daily Log {$record->name} submitted")->success()->send();
                    }),
                Action::make('cancel')
                    ->label('Cancel')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (PoultryDailyLog $record): bool => $record->docstatus === 1)
                    ->action(function (PoultryDailyLog $record): void {
                        $record->cancel();
                        Notification::make()->title("Daily Log {$record->name} cancelled")->warning()->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
