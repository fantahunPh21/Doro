<?php

namespace App\Filament\Resources\Uoms\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class UomForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('uom_name')
                    ->required(),
                Toggle::make('must_be_whole_number')
                    ->required(),
            ]);
    }
}
