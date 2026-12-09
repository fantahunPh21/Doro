<?php

namespace App\Filament\Resources\PoultryOrganicFertilizers\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class PoultryOrganicFertilizerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                Select::make('batch_id')
                    ->relationship('batch', 'name')
                    ->required(),
                Select::make('shed_id')
                    ->relationship('shed', 'shed_name'),
                DatePicker::make('collection_date')
                    ->required(),
                TextInput::make('status')
                    ->required()
                    ->default('Collected'),
                TextInput::make('raw_litter_kg')
                    ->required()
                    ->numeric(),
                TextInput::make('processed_fertilizer_kg')
                    ->required()
                    ->numeric(),
                TextInput::make('conversion_yield_pct')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('moisture_pct')
                    ->numeric(),
                Select::make('fertilizer_item_id')
                    ->relationship('fertilizerItem', 'item_code'),
                Select::make('target_warehouse_id')
                    ->relationship('targetWarehouse', 'full_name'),
                Select::make('stock_entry_id')
                    ->relationship('stockEntry', 'name'),
                TextInput::make('docstatus')
                    ->required()
                    ->numeric()
                    ->default(0),
                Textarea::make('notes')
                    ->columnSpanFull(),
            ]);
    }
}
