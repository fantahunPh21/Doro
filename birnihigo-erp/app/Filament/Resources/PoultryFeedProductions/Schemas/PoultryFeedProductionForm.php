<?php

namespace App\Filament\Resources\PoultryFeedProductions\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PoultryFeedProductionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                Select::make('formula_id')
                    ->relationship('formula', 'feed_name')
                    ->required(),
                DatePicker::make('production_date')
                    ->required(),
                TextInput::make('planned_batches')
                    ->required()
                    ->numeric()
                    ->default(1),
                TextInput::make('planned_qty_kg')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('actual_output_kg')
                    ->numeric(),
                TextInput::make('yield_percent')
                    ->numeric(),
                Select::make('work_order_id')
                    ->relationship('workOrder', 'name'),
            ]);
    }
}
