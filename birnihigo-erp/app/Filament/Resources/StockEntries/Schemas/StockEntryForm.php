<?php

namespace App\Filament\Resources\StockEntries\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class StockEntryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->disabled()
                    ->dehydrated(false)
                    ->placeholder('Auto-generated (MAT-STE-YYYY-#####)'),
                Select::make('stock_entry_type')
                    ->options([
                        'Material Receipt' => 'Material Receipt',
                        'Material Issue' => 'Material Issue',
                        'Material Transfer' => 'Material Transfer',
                        'Manufacture' => 'Manufacture',
                    ])
                    ->default('Material Receipt')
                    ->required(),
                Select::make('company_id')
                    ->relationship('company', 'company_name')
                    ->required(),
                DatePicker::make('posting_date')
                    ->default(now())
                    ->required(),
                Select::make('work_order_id')
                    ->relationship('workOrder', 'name'),
                Textarea::make('remarks')
                    ->columnSpanFull(),
                Repeater::make('items')
                    ->relationship('items')
                    ->schema([
                        Select::make('item_id')
                            ->relationship('item', 'item_code')
                            ->required(),
                        Select::make('s_warehouse_id')
                            ->label('Source Warehouse')
                            ->relationship('sourceWarehouse', 'full_name'),
                        Select::make('t_warehouse_id')
                            ->label('Target Warehouse')
                            ->relationship('targetWarehouse', 'full_name'),
                        TextInput::make('qty')
                            ->numeric()
                            ->required(),
                        TextInput::make('basic_rate')
                            ->numeric()
                            ->default(0),
                        Toggle::make('allow_zero_valuation_rate')
                            ->default(true),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),
            ]);
    }
}
