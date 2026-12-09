<?php

namespace App\Filament\Resources\Boms\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class BomForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->disabled()
                    ->dehydrated(false)
                    ->placeholder('Auto-generated (BOM-YYYY-#####)'),
                Select::make('item_id')->relationship('item', 'item_code')->required(),
                Select::make('company_id')->relationship('company', 'company_name')->required(),
                TextInput::make('quantity')->numeric()->default(1)->required(),
                Toggle::make('is_active')->default(true),
                Toggle::make('is_default')->default(true),
                Repeater::make('items')
                    ->relationship('items')
                    ->schema([
                        Select::make('item_id')->relationship('item', 'item_code')->required(),
                        TextInput::make('qty')->numeric()->required(),
                        TextInput::make('rate')->numeric()->default(0),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),
            ]);
    }
}
