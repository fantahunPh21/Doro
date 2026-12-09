<?php

namespace App\Filament\Resources\PoultryFarmers;

use App\Filament\Resources\PoultryFarmers\Pages\CreatePoultryFarmer;
use App\Filament\Resources\PoultryFarmers\Pages\EditPoultryFarmer;
use App\Filament\Resources\PoultryFarmers\Pages\ListPoultryFarmers;
use App\Filament\Resources\PoultryFarmers\Schemas\PoultryFarmerForm;
use App\Filament\Resources\PoultryFarmers\Tables\PoultryFarmersTable;
use App\Models\PoultryFarmer;
use BackedEnum;
use App\Filament\Concerns\HasPoultryRoleAccess;
use Filament\Resources\Resource;
use UnitEnum;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PoultryFarmerResource extends Resource
{
    use HasPoultryRoleAccess;

    protected static string|UnitEnum|null $navigationGroup = 'Contract Farming';

    protected static function allowedRoles(): array
    {
        return ['System Manager', 'Poultry Manager'];
    }

    protected static ?string $model = PoultryFarmer::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return PoultryFarmerForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PoultryFarmersTable::configure($table);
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
            'index' => ListPoultryFarmers::route('/'),
            'create' => CreatePoultryFarmer::route('/create'),
            'edit' => EditPoultryFarmer::route('/{record}/edit'),
        ];
    }
}
