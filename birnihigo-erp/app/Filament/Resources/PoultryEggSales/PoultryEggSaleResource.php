<?php

namespace App\Filament\Resources\PoultryEggSales;

use App\Filament\Resources\PoultryEggSales\Pages\CreatePoultryEggSale;
use App\Filament\Resources\PoultryEggSales\Pages\EditPoultryEggSale;
use App\Filament\Resources\PoultryEggSales\Pages\ListPoultryEggSales;
use App\Filament\Resources\PoultryEggSales\Schemas\PoultryEggSaleForm;
use App\Filament\Resources\PoultryEggSales\Tables\PoultryEggSalesTable;
use App\Models\PoultryEggSale;
use BackedEnum;
use App\Filament\Concerns\HasPoultryRoleAccess;
use Filament\Resources\Resource;
use UnitEnum;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PoultryEggSaleResource extends Resource
{
    use HasPoultryRoleAccess;

    protected static string|UnitEnum|null $navigationGroup = 'Sales & Parties';

    protected static function allowedRoles(): array
    {
        return ['System Manager', 'Poultry Manager'];
    }

    protected static ?string $model = PoultryEggSale::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return PoultryEggSaleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PoultryEggSalesTable::configure($table);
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
            'index' => ListPoultryEggSales::route('/'),
            'create' => CreatePoultryEggSale::route('/create'),
            'edit' => EditPoultryEggSale::route('/{record}/edit'),
        ];
    }
}
