<?php

namespace App\Filament\Resources\Companies\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CompanyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('company_name')
                    ->required(),
                TextInput::make('abbr')
                    ->required(),
                TextInput::make('default_currency')
                    ->required()
                    ->default('ETB'),
                TextInput::make('country')
                    ->required()
                    ->default('Ethiopia'),
                FileUpload::make('logo')
                    ->label('Company Logo')
                    ->image()
                    ->disk('public')
                    ->directory('company-logos')
                    ->imagePreviewHeight('80')
                    ->columnSpanFull(),
            ]);
    }
}
