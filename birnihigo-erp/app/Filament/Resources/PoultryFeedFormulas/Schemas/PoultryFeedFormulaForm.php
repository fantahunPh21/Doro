<?php

namespace App\Filament\Resources\PoultryFeedFormulas\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PoultryFeedFormulaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('feed_name')->required(),
                Select::make('feed_item_id')->relationship('feedItem', 'item_code')->required(),
                TextInput::make('batch_size_kg')->numeric()->required(),
                Toggle::make('is_active')->default(true),
                Repeater::make('ingredients')
                    ->relationship('ingredients')
                    ->schema([
                        Select::make('raw_material_id')->relationship('rawMaterial', 'item_code')->required(),
                        Select::make('category')
                            ->options([
                                'Raw Material' => 'Raw Material',
                                'Medicine / Additive' => 'Medicine / Additive',
                            ])
                            ->default('Raw Material'),
                        TextInput::make('quantity_kg')->numeric()->required(),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),
                Repeater::make('nutrients')
                    ->relationship('nutrients')
                    ->schema([
                        TextInput::make('nutrient_name')->required(),
                        TextInput::make('value')->numeric()->required(),
                        TextInput::make('unit'),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),
            ]);
    }
}
