<?php

namespace App\Filament\Resources\PoultryFeedFormulas\Tables;

use App\Models\PoultryFeedFormula;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PoultryFeedFormulasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('feed_name')->searchable()->sortable(),
                TextColumn::make('feedItem.item_code')->label('Feed Item')->searchable(),
                TextColumn::make('batch_size_kg')->numeric(2),
                IconColumn::make('is_active')->boolean(),
                TextColumn::make('bom.name')->label('BOM')->searchable(),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('sync_bom')
                    ->label('Create / Update BOM')
                    ->color('success')
                    ->action(function (PoultryFeedFormula $record): void {
                        $bom = $record->createOrUpdateBom();
                        Notification::make()->title("BOM {$bom->name} synced")->success()->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
