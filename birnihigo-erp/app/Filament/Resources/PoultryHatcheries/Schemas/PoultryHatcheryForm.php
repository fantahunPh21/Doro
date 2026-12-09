<?php

namespace App\Filament\Resources\PoultryHatcheries\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PoultryHatcheryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('hatchery_name')
                    ->required(),
                TextInput::make('location'),
                TextInput::make('capacity_eggs')
                    ->required()
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
