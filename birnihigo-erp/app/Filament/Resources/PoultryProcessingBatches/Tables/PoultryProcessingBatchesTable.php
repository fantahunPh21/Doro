<?php

namespace App\Filament\Resources\PoultryProcessingBatches\Tables;

use App\Models\PoultryProcessingBatch;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PoultryProcessingBatchesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('batch.name')->label('Flock Batch')->searchable(),
                TextColumn::make('processing_date')->date()->sortable(),
                TextColumn::make('birds_processed')->numeric(),
                TextColumn::make('total_output_kg')->numeric(2),
                TextColumn::make('dressing_yield_pct')->numeric(1)->suffix('%'),
                IconColumn::make('halal_certified')->boolean(),
                IconColumn::make('haccp_cleared')->boolean(),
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
                EditAction::make()->visible(fn (PoultryProcessingBatch $record): bool => $record->docstatus === 0),
                Action::make('submit')
                    ->label('Submit')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (PoultryProcessingBatch $record): bool => $record->docstatus === 0)
                    ->action(function (PoultryProcessingBatch $record): void {
                        $record->submit();
                        Notification::make()->title("Processing Batch {$record->name} submitted")->success()->send();
                    }),
                Action::make('cancel')
                    ->label('Cancel')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (PoultryProcessingBatch $record): bool => $record->docstatus === 1)
                    ->action(function (PoultryProcessingBatch $record): void {
                        $record->cancel();
                        Notification::make()->title("Processing Batch {$record->name} cancelled")->warning()->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
