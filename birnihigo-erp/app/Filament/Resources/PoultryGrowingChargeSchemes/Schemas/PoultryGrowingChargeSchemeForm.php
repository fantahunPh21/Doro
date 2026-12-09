<?php

namespace App\Filament\Resources\PoultryGrowingChargeSchemes\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PoultryGrowingChargeSchemeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('scheme_name')
                    ->required(),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
