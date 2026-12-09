<?php

namespace App\Filament\Resources\PoultrySheds\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PoultryShedForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('shed_name')
                    ->required(),
                TextInput::make('capacity')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('location'),
                Toggle::make('is_active')
                    ->required(),
                Select::make('default_feed_warehouse_id')
                    ->relationship('defaultFeedWarehouse', 'full_name'),
            ]);
    }
}
