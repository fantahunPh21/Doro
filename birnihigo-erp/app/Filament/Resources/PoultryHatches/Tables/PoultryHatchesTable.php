<?php

namespace App\Filament\Resources\PoultryHatches\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PoultryHatchesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('hatchery.hatchery_name')->label('Hatchery')
                    ->searchable(),
                TextColumn::make('status')
                    ->searchable(),
                TextColumn::make('schedule_date')
                    ->date()
                    ->sortable(),
                TextColumn::make('setting_date')
                    ->date()
                    ->sortable(),
                TextColumn::make('candling_date')
                    ->date()
                    ->sortable(),
                TextColumn::make('transfer_date')
                    ->date()
                    ->sortable(),
                TextColumn::make('hatch_date')
                    ->date()
                    ->sortable(),
                TextColumn::make('eggs_set')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('standard_hatchability_pct')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('estimated_chicks')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('actual_chicks')
                    ->numeric()
                    ->sortable(),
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
