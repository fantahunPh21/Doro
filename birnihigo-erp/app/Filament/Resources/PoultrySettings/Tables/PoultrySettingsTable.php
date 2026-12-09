<?php

namespace App\Filament\Resources\PoultrySettings\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PoultrySettingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('eggs_per_tray')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('company.company_name')->label('Company')
                    ->searchable(),
                TextColumn::make('operations_site')
                    ->searchable(),
                TextColumn::make('liaison_office')
                    ->searchable(),
                TextColumn::make('hatchery_capacity_eggs')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('feed_mill_capacity_tph')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('processing_capacity_bph')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('halal_certification_body')
                    ->searchable(),
                TextColumn::make('haccp_certification_ref')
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
