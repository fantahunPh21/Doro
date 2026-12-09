<?php

namespace App\Filament\Resources\WorkOrders\Tables;

use App\Models\WorkOrder;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class WorkOrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('productionItem.item_code')->label('Item')->searchable(),
                TextColumn::make('bom.name')->label('BOM')->searchable(),
                TextColumn::make('qty')->numeric()->sortable(),
                TextColumn::make('produced_qty')->numeric()->sortable(),
                TextColumn::make('status')->badge(),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('complete')
                    ->label('Complete')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (WorkOrder $record): bool => $record->status !== 'Completed')
                    ->action(function (WorkOrder $record): void {
                        $record->complete();
                        Notification::make()->title("Work Order {$record->name} completed")->success()->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
