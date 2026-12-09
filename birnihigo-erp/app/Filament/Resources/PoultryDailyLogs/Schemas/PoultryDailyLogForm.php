<?php

namespace App\Filament\Resources\PoultryDailyLogs\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PoultryDailyLogForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->disabled()
                    ->dehydrated(false)
                    ->placeholder('Auto-generated (DL-YYYY-#####)'),
                Select::make('batch_id')
                    ->relationship('batch', 'name')
                    ->required(),
                DatePicker::make('log_date')
                    ->default(now())
                    ->required(),
                TextInput::make('cull_count')
                    ->numeric()
                    ->default(0),
                Select::make('feed_item_id')
                    ->relationship('feedItem', 'item_code'),
                Select::make('feed_uom_id')
                    ->relationship('feedUom', 'uom_name'),
                TextInput::make('feed_qty')
                    ->numeric(),
                TextInput::make('feed_consumed_kg')
                    ->numeric()
                    ->default(0),
                TextInput::make('average_body_weight_g')
                    ->numeric(),
                Textarea::make('notes')
                    ->columnSpanFull(),
                Repeater::make('mortalityEntries')
                    ->relationship('mortalityEntries')
                    ->schema([
                        Select::make('cause')
                            ->options([
                                'Disease' => 'Disease',
                                'Heat Stress' => 'Heat Stress',
                                'Predator' => 'Predator',
                                'Crushing' => 'Crushing',
                                'Other' => 'Other',
                            ])
                            ->required(),
                        TextInput::make('count')->numeric()->required(),
                        TextInput::make('notes'),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),
                Repeater::make('eggEntries')
                    ->relationship('eggEntries')
                    ->schema([
                        Select::make('grade')
                            ->options([
                                'Table Egg' => 'Table Egg',
                                'Hatching Egg' => 'Hatching Egg',
                                'Cracked Egg' => 'Cracked Egg',
                                'Dirty Egg' => 'Dirty Egg',
                                'Waste Egg' => 'Waste Egg',
                            ])
                            ->required(),
                        TextInput::make('production_count')->numeric()->required(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Repeater::make('expenses')
                    ->relationship('expenses')
                    ->schema([
                        TextInput::make('description')->required(),
                        TextInput::make('amount')->numeric()->required(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
