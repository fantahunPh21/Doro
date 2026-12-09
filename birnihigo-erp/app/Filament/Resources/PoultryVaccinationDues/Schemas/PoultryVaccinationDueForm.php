<?php

namespace App\Filament\Resources\PoultryVaccinationDues\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PoultryVaccinationDueForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                Select::make('batch_id')
                    ->relationship('batch', 'name')
                    ->required(),
                DatePicker::make('due_date')
                    ->required(),
                TextInput::make('vaccine_name')
                    ->required(),
                TextInput::make('route'),
                TextInput::make('dosage'),
                TextInput::make('status')
                    ->required()
                    ->default('Pending'),
            ]);
    }
}
