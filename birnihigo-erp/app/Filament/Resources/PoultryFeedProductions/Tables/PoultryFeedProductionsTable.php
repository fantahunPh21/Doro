<?php

namespace App\Filament\Resources\PoultryFeedProductions\Tables;

use App\Models\PoultryFeedProduction;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PoultryFeedProductionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('formula.feed_name')->label('Formula')->searchable(),
                TextColumn::make('production_date')->date()->sortable(),
                TextColumn::make('planned_qty_kg')->numeric(2),
                TextColumn::make('actual_output_kg')->numeric(2),
                TextColumn::make('yield_percent')->numeric(1)->suffix('%'),
                TextColumn::make('workOrder.name')->label('Work Order'),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('create_wo')
                    ->label('Create Work Order')
                    ->color('success')
                    ->visible(fn (PoultryFeedProduction $record): bool => ! $record->work_order_id)
                    ->action(function (PoultryFeedProduction $record): void {
                        $wo = $record->createWorkOrder();
                        Notification::make()->title("Work Order {$wo->name} created")->success()->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
