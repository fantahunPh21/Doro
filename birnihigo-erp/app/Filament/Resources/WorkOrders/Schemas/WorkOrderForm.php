<?php

namespace App\Filament\Resources\WorkOrders\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class WorkOrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                Select::make('production_item_id')
                    ->relationship('productionItem', 'item_code')
                    ->required(),
                Select::make('bom_id')
                    ->relationship('bom', 'name')
                    ->required(),
                Select::make('company_id')
                    ->relationship('company', 'company_name')
                    ->required(),
                TextInput::make('qty')
                    ->required()
                    ->numeric(),
                TextInput::make('produced_qty')
                    ->required()
                    ->numeric()
                    ->default(0),
                Select::make('source_warehouse_id')
                    ->relationship('sourceWarehouse', 'full_name'),
                Select::make('target_warehouse_id')
                    ->relationship('targetWarehouse', 'full_name'),
                DateTimePicker::make('planned_start_date'),
                TextInput::make('status')
                    ->required()
                    ->default('Draft'),
                TextInput::make('docstatus')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
