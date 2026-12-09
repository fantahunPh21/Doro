<?php

namespace App\Filament\Resources\PoultryProcessingBatches\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PoultryProcessingBatchForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->disabled()
                    ->dehydrated(false)
                    ->placeholder('Auto-generated (PROC-YYYY-#####)'),
                Select::make('batch_id')->relationship('batch', 'name')->required(),
                DatePicker::make('processing_date')->default(now())->required(),
                TextInput::make('facility_location')->default('Awash Sebat Processing Line'),
                TextInput::make('birds_processed')->numeric()->required(),
                TextInput::make('live_weight_kg')->numeric(),
                Toggle::make('halal_certified')->default(true),
                TextInput::make('halal_certificate_no'),
                Toggle::make('haccp_cleared')->default(true),
                TextInput::make('chill_temperature_c')->numeric()->default(-18),
                Textarea::make('notes')->columnSpanFull(),
                Repeater::make('outputs')
                    ->relationship('outputs')
                    ->schema([
                        Select::make('item_id')->relationship('item', 'item_code')->required(),
                        Select::make('product_form')
                            ->options([
                                'Whole Bird' => 'Whole Bird',
                                'Cut-Up' => 'Cut-Up',
                                'Fillet' => 'Fillet',
                                'Byproduct' => 'Byproduct',
                            ])
                            ->default('Whole Bird'),
                        Select::make('packaging_type')
                            ->options([
                                'Vacuum-Sealed' => 'Vacuum-Sealed',
                                'Blast-Frozen Carton' => 'Blast-Frozen Carton',
                                'Chilled Tray' => 'Chilled Tray',
                                'Bulk' => 'Bulk',
                            ])
                            ->default('Vacuum-Sealed'),
                        TextInput::make('weight_kg')->numeric()->required(),
                        TextInput::make('package_count')->numeric(),
                        Select::make('target_warehouse_id')->relationship('targetWarehouse', 'full_name'),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),
            ]);
    }
}
