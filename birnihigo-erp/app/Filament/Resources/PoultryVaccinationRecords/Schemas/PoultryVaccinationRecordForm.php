<?php

namespace App\Filament\Resources\PoultryVaccinationRecords\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class PoultryVaccinationRecordForm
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
                Select::make('vaccination_due_id')
                    ->relationship('vaccinationDue', 'name'),
                DatePicker::make('vaccination_date')
                    ->required(),
                TextInput::make('vaccine_name')
                    ->required(),
                TextInput::make('route'),
                TextInput::make('dosage'),
                TextInput::make('administered_by'),
                TextInput::make('docstatus')
                    ->required()
                    ->numeric()
                    ->default(0),
                Textarea::make('notes')
                    ->columnSpanFull(),
            ]);
    }
}
