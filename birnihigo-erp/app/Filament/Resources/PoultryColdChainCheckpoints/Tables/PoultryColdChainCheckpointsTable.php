<?php

namespace App\Filament\Resources\PoultryColdChainCheckpoints\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PoultryColdChainCheckpointsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('processingBatch.name')
                    ->searchable(),
                TextColumn::make('flockBatch.name')
                    ->searchable(),
                TextColumn::make('checkpoint_time')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('stage')
                    ->searchable(),
                TextColumn::make('location')
                    ->searchable(),
                TextColumn::make('vehicle_or_chamber')
                    ->searchable(),
                TextColumn::make('temperature_c')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('target_max_temp_c')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('haccp_status')
                    ->searchable(),
                TextColumn::make('seal_number')
                    ->searchable(),
                TextColumn::make('inspectedBy.name')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
