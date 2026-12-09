<?php

namespace App\Filament\Resources\PoultryVaccinationScheduleTemplates\Schemas;

use Filament\Forms\Components\Repeater;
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
                    ->default(true)
                    ->required(),
                Repeater::make('items')
                    ->relationship('items')
                    ->schema([
                        TextInput::make('age_in_days')->numeric()->required(),
                        TextInput::make('vaccine_name')->required(),
                        TextInput::make('route'),
                        TextInput::make('dosage'),
                    ])
                    ->columns(4)
                    ->columnSpanFull(),
            ]);
    }
}
