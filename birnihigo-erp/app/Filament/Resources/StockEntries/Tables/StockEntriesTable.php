<?php

namespace App\Filament\Resources\StockEntries\Tables;

use App\Models\StockEntry;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class StockEntriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('stock_entry_type')->badge()->searchable(),
                TextColumn::make('company.company_name')->label('Company')->searchable(),
                TextColumn::make('posting_date')->date()->sortable(),
                TextColumn::make('workOrder.name')->label('Work Order')->searchable(),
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
                EditAction::make()->visible(fn (StockEntry $record): bool => $record->docstatus === 0),
                Action::make('submit')
                    ->label('Submit')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (StockEntry $record): bool => $record->docstatus === 0)
                    ->action(function (StockEntry $record): void {
                        $record->submit();
                        Notification::make()->title("Stock Entry {$record->name} submitted")->success()->send();
                    }),
                Action::make('cancel')
                    ->label('Cancel')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (StockEntry $record): bool => $record->docstatus === 1)
                    ->action(function (StockEntry $record): void {
                        $record->cancel();
                        Notification::make()->title("Stock Entry {$record->name} cancelled")->warning()->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
