<?php

namespace App\Filament\Resources\PoultryVaccinationRecords\Tables;

use App\Models\PoultryVaccinationRecord;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PoultryVaccinationRecordsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('batch.name')->label('Batch')->searchable(),
                TextColumn::make('vaccination_date')->date()->sortable(),
                TextColumn::make('vaccine_name')->searchable(),
                TextColumn::make('route'),
                TextColumn::make('dosage'),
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
                EditAction::make()->visible(fn (PoultryVaccinationRecord $record): bool => $record->docstatus === 0),
                Action::make('submit')
                    ->label('Submit')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (PoultryVaccinationRecord $record): bool => $record->docstatus === 0)
                    ->action(function (PoultryVaccinationRecord $record): void {
                        $record->submit();
                        Notification::make()->title("Vaccination {$record->name} submitted")->success()->send();
                    }),
                Action::make('cancel')
                    ->label('Cancel')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (PoultryVaccinationRecord $record): bool => $record->docstatus === 1)
                    ->action(function (PoultryVaccinationRecord $record): void {
                        $record->cancel();
                        Notification::make()->title("Vaccination {$record->name} cancelled")->warning()->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
