<?php

namespace App\Filament\Resources\UomConversionFactors\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UomConversionFactorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('item_id')
                    ->relationship('item', 'item_code'),
                Select::make('from_uom_id')
                    ->relationship('fromUom', 'uom_name')
                    ->required(),
                Select::make('to_uom_id')
                    ->relationship('toUom', 'uom_name')
                    ->required(),
                TextInput::make('value')
                    ->required()
                    ->numeric(),
            ]);
    }
}
