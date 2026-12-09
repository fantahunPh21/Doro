<?php

namespace App\Filament\Resources\PoultryOrganicFertilizers\Tables;

use App\Models\PoultryOrganicFertilizer;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PoultryOrganicFertilizersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('batch.name')->label('Flock Batch')->searchable(),
                TextColumn::make('shed.shed_name')->label('Shed')->searchable(),
                TextColumn::make('collection_date')->date()->sortable(),
                TextColumn::make('raw_litter_kg')->numeric(2),
                TextColumn::make('processed_fertilizer_kg')->numeric(2),
                TextColumn::make('conversion_yield_pct')->numeric(1)->suffix('%'),
                TextColumn::make('status')->badge(),
                TextColumn::make('docstatus')
                    ->label('Doc Status')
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
                EditAction::make()->visible(fn (PoultryOrganicFertilizer $record): bool => $record->docstatus === 0),
                Action::make('submit')
                    ->label('Submit')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (PoultryOrganicFertilizer $record): bool => $record->docstatus === 0)
                    ->action(function (PoultryOrganicFertilizer $record): void {
                        $record->submit();
                        Notification::make()->title("Fertilizer Batch {$record->name} submitted")->success()->send();
                    }),
                Action::make('cancel')
                    ->label('Cancel')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (PoultryOrganicFertilizer $record): bool => $record->docstatus === 1)
                    ->action(function (PoultryOrganicFertilizer $record): void {
                        $record->cancel();
                        Notification::make()->title("Fertilizer Batch {$record->name} cancelled")->warning()->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
