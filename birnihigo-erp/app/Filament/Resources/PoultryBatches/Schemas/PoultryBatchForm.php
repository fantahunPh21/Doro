<?php

namespace App\Filament\Resources\PoultryBatches\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class PoultryBatchForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                Select::make('shed_id')
                    ->relationship('shed', 'shed_name')
                    ->required(),
                Select::make('breed_id')
                    ->relationship('breed', 'breed_name')
                    ->required(),
                DatePicker::make('start_date')
                    ->required(),
                DatePicker::make('end_date'),
                TextInput::make('status')
                    ->required()
                    ->default('Active'),
                TextInput::make('flock_source')
                    ->required()
                    ->default('Owned'),
                Select::make('farmer_id')
                    ->relationship('farmer', 'farmer_name'),
                Select::make('growing_charge_scheme_id')
                    ->relationship('growingChargeScheme', 'scheme_name'),
                TextInput::make('growing_charge_amount')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('initial_bird_count')
                    ->required()
                    ->numeric(),
                TextInput::make('current_bird_count')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('total_mortality')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('cumulative_feed_kg')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('fcr')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('cfcr')
                    ->required()
                    ->numeric()
                    ->default(0),
                Select::make('feed_warehouse_id')
                    ->relationship('feedWarehouse', 'full_name'),
                Textarea::make('notes')
                    ->columnSpanFull(),
            ]);
    }
}
