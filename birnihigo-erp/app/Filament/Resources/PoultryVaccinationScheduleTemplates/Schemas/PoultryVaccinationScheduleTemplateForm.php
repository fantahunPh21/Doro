<?php

namespace App\Filament\Resources\PoultryVaccinationScheduleTemplates\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PoultryVaccinationScheduleTemplateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('template_name')
                    ->required(),
                Select::make('breed_id')
                    ->relationship('breed', 'breed_name')
                    ->required(),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
