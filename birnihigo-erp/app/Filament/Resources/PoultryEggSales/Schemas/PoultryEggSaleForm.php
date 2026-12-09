<?php

namespace App\Filament\Resources\PoultryEggSales\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PoultryEggSaleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->disabled()
                    ->dehydrated(false)
                    ->placeholder('Auto-generated (ES-YYYY-#####)'),
                Select::make('batch_id')->relationship('batch', 'name')->required(),
                Select::make('customer_id')->relationship('customer', 'customer_name')->required(),
                DatePicker::make('sale_date')->default(now())->required(),
                Textarea::make('notes')->columnSpanFull(),
                Repeater::make('items')
                    ->relationship('items')
                    ->schema([
                        Select::make('grade')
                            ->options([
                                'Table Egg' => 'Table Egg',
                                'Hatching Egg' => 'Hatching Egg',
                                'Cracked Egg' => 'Cracked Egg',
                                'Dirty Egg' => 'Dirty Egg',
                            ])
                            ->required(),
                        TextInput::make('quantity')->numeric()->required(),
                        TextInput::make('rate')->numeric()->required(),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),
            ]);
    }
}
