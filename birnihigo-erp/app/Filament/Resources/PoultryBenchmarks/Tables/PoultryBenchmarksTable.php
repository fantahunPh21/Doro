<?php

namespace App\Filament\Resources\PoultryBenchmarks\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PoultryBenchmarksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('breed.breed_name')->label('Breed')
                    ->searchable(),
                TextColumn::make('age_in_days')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('standard_mortality_pct')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('standard_feed_per_bird_g')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('standard_body_weight_g')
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
