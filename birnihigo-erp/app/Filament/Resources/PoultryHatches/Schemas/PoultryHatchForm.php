<?php

namespace App\Filament\Resources\PoultryHatches\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class PoultryHatchForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                Select::make('hatchery_id')
                    ->relationship('hatchery', 'hatchery_name')
                    ->required(),
                TextInput::make('status')
                    ->required()
                    ->default('Scheduled'),
                DatePicker::make('schedule_date')
                    ->required(),
                DatePicker::make('setting_date'),
                DatePicker::make('candling_date'),
                DatePicker::make('transfer_date'),
                DatePicker::make('hatch_date'),
                TextInput::make('eggs_set')
                    ->required()
                    ->numeric(),
                TextInput::make('standard_hatchability_pct')
                    ->numeric(),
                TextInput::make('estimated_chicks')
                    ->numeric(),
                TextInput::make('actual_chicks')
                    ->numeric(),
                Textarea::make('notes')
                    ->columnSpanFull(),
            ]);
    }
}
