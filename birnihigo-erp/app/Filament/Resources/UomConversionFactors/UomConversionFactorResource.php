<?php

namespace App\Filament\Resources\UomConversionFactors;

use App\Filament\Resources\UomConversionFactors\Pages\CreateUomConversionFactor;
use App\Filament\Resources\UomConversionFactors\Pages\EditUomConversionFactor;
use App\Filament\Resources\UomConversionFactors\Pages\ListUomConversionFactors;
use App\Filament\Resources\UomConversionFactors\Schemas\UomConversionFactorForm;
use App\Filament\Resources\UomConversionFactors\Tables\UomConversionFactorsTable;
use App\Models\UomConversionFactor;
use BackedEnum;
use App\Filament\Concerns\HasPoultryRoleAccess;
use Filament\Resources\Resource;
use UnitEnum;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class UomConversionFactorResource extends Resource
{
    use HasPoultryRoleAccess;

    protected static string|UnitEnum|null $navigationGroup = 'Inventory & Manufacturing';

    protected static function allowedRoles(): array
    {
        return ['System Manager', 'Poultry Manager'];
    }

    protected static ?string $model = UomConversionFactor::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return UomConversionFactorForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UomConversionFactorsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUomConversionFactors::route('/'),
            'create' => CreateUomConversionFactor::route('/create'),
            'edit' => EditUomConversionFactor::route('/{record}/edit'),
        ];
    }
}
