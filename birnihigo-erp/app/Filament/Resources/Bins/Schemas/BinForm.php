<?php

namespace App\Filament\Resources\Bins\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BinForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('item_id')
                    ->relationship('item', 'item_code')
                    ->required(),
                Select::make('warehouse_id')
                    ->relationship('warehouse', 'full_name')
                    ->required(),
                TextInput::make('actual_qty')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('valuation_rate')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('stock_value')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
