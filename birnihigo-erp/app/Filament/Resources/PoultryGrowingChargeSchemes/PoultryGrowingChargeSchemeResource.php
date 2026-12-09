<?php

namespace App\Filament\Resources\PoultryGrowingChargeSchemes;

use App\Filament\Resources\PoultryGrowingChargeSchemes\Pages\CreatePoultryGrowingChargeScheme;
use App\Filament\Resources\PoultryGrowingChargeSchemes\Pages\EditPoultryGrowingChargeScheme;
use App\Filament\Resources\PoultryGrowingChargeSchemes\Pages\ListPoultryGrowingChargeSchemes;
use App\Filament\Resources\PoultryGrowingChargeSchemes\Schemas\PoultryGrowingChargeSchemeForm;
use App\Filament\Resources\PoultryGrowingChargeSchemes\Tables\PoultryGrowingChargeSchemesTable;
use App\Models\PoultryGrowingChargeScheme;
use BackedEnum;
use App\Filament\Concerns\HasPoultryRoleAccess;
use Filament\Resources\Resource;
use UnitEnum;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PoultryGrowingChargeSchemeResource extends Resource
{
    use HasPoultryRoleAccess;

    protected static string|UnitEnum|null $navigationGroup = 'Contract Farming';

    protected static function allowedRoles(): array
    {
        return ['System Manager', 'Poultry Manager'];
    }

    protected static ?string $model = PoultryGrowingChargeScheme::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return PoultryGrowingChargeSchemeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PoultryGrowingChargeSchemesTable::configure($table);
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
            'index' => ListPoultryGrowingChargeSchemes::route('/'),
            'create' => CreatePoultryGrowingChargeScheme::route('/create'),
            'edit' => EditPoultryGrowingChargeScheme::route('/{record}/edit'),
        ];
    }
}
