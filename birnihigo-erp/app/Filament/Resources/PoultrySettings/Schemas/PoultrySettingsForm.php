<?php

namespace App\Filament\Resources\PoultrySettings\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PoultrySettingsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('eggs_per_tray')
                    ->required()
                    ->numeric()
                    ->default(30),
                Select::make('company_id')
                    ->relationship('company', 'company_name'),
                TextInput::make('operations_site')
                    ->required()
                    ->default('Awash Sebat, Afar Region'),
                TextInput::make('liaison_office')
                    ->required()
                    ->default('Garad Building, Kazanchis, Addis Ababa'),
                TextInput::make('hatchery_capacity_eggs')
                    ->required()
                    ->numeric()
                    ->default(115000),
                TextInput::make('feed_mill_capacity_tph')
                    ->required()
                    ->numeric()
                    ->default(6),
                TextInput::make('processing_capacity_bph')
                    ->required()
                    ->numeric()
                    ->default(2000),
                TextInput::make('halal_certification_body'),
                TextInput::make('haccp_certification_ref'),
            ]);
    }
}
