<?php

namespace App\Filament\Resources\PoultryBenchmarks\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PoultryBenchmarkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('breed_id')
                    ->relationship('breed', 'breed_name')
                    ->required(),
                TextInput::make('age_in_days')
                    ->required()
                    ->numeric(),
                TextInput::make('standard_mortality_pct')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('standard_feed_per_bird_g')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('standard_body_weight_g')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
