<?php

namespace App\Filament\Resources\PoultryBreeds\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class PoultryBreedForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('breed_name')
                    ->required(),
                TextInput::make('breed_type')
                    ->required()
                    ->default('Broiler'),
                Textarea::make('description')
                    ->columnSpanFull(),
            ]);
    }
}
