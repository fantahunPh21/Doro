<?php

namespace App\Filament\Resources\Items\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('item_code')
                    ->required(),
                TextInput::make('item_name')
                    ->required(),
                Select::make('item_group_id')
                    ->relationship('itemGroup', 'item_group_name')
                    ->required(),
                Select::make('stock_uom_id')
                    ->relationship('stockUom', 'uom_name')
                    ->required(),
                Toggle::make('is_stock_item')
                    ->required(),
                TextInput::make('valuation_rate')
                    ->required()
                    ->numeric()
                    ->default(0),
                Textarea::make('description')
                    ->columnSpanFull(),
            ]);
    }
}
