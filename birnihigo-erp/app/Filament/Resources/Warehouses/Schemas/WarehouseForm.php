<?php

namespace App\Filament\Resources\Warehouses\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class WarehouseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('warehouse_name')
                    ->required(),
                TextInput::make('full_name')
                    ->required(),
                Select::make('company_id')
                    ->relationship('company', 'company_name')
                    ->required(),
                TextInput::make('parent_warehouse_id')
                    ->numeric(),
                TextInput::make('warehouse_type'),
                Toggle::make('is_group')
                    ->required(),
            ]);
    }
}
