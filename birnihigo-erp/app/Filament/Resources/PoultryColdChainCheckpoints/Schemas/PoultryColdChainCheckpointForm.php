<?php

namespace App\Filament\Resources\PoultryColdChainCheckpoints\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class PoultryColdChainCheckpointForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                Select::make('processing_batch_id')
                    ->relationship('processingBatch', 'name')
                    ->required(),
                Select::make('flock_batch_id')
                    ->relationship('flockBatch', 'name'),
                DateTimePicker::make('checkpoint_time')
                    ->required(),
                TextInput::make('stage')
                    ->required()
                    ->default('Cold Storage'),
                TextInput::make('location')
                    ->required()
                    ->default('Awash Sebat Blast Freezer'),
                TextInput::make('vehicle_or_chamber'),
                TextInput::make('temperature_c')
                    ->required()
                    ->numeric(),
                TextInput::make('target_max_temp_c')
                    ->required()
                    ->numeric()
                    ->default(-18),
                TextInput::make('haccp_status')
                    ->required()
                    ->default('Compliant'),
                TextInput::make('seal_number'),
                Select::make('inspected_by_id')
                    ->relationship('inspectedBy', 'name'),
                Textarea::make('notes')
                    ->columnSpanFull(),
            ]);
    }
}
