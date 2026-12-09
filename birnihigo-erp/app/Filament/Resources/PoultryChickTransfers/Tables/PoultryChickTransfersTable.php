<?php

namespace App\Filament\Resources\PoultryChickTransfers\Tables;

use App\Models\PoultryChickTransfer;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PoultryChickTransfersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('hatch.name')->label('Hatch')->searchable(),
                TextColumn::make('batch.name')->label('Batch')->searchable(),
                TextColumn::make('transfer_date')->date()->sortable(),
                TextColumn::make('quantity')->numeric(),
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
                EditAction::make()->visible(fn (PoultryChickTransfer $record): bool => $record->docstatus === 0),
                Action::make('submit')
                    ->label('Submit')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (PoultryChickTransfer $record): bool => $record->docstatus === 0)
                    ->action(function (PoultryChickTransfer $record): void {
                        $record->submit();
                        Notification::make()->title("Chick Transfer {$record->name} submitted")->success()->send();
                    }),
                Action::make('cancel')
                    ->label('Cancel')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (PoultryChickTransfer $record): bool => $record->docstatus === 1)
                    ->action(function (PoultryChickTransfer $record): void {
                        $record->cancel();
                        Notification::make()->title("Chick Transfer {$record->name} cancelled")->warning()->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
