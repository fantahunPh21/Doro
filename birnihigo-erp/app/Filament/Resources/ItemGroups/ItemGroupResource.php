<?php

namespace App\Filament\Resources\ItemGroups;

use App\Filament\Resources\ItemGroups\Pages\CreateItemGroup;
use App\Filament\Resources\ItemGroups\Pages\EditItemGroup;
use App\Filament\Resources\ItemGroups\Pages\ListItemGroups;
use App\Filament\Resources\ItemGroups\Schemas\ItemGroupForm;
use App\Filament\Resources\ItemGroups\Tables\ItemGroupsTable;
use App\Models\ItemGroup;
use BackedEnum;
use App\Filament\Concerns\HasPoultryRoleAccess;
use Filament\Resources\Resource;
use UnitEnum;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ItemGroupResource extends Resource
{
    use HasPoultryRoleAccess;

    protected static string|UnitEnum|null $navigationGroup = 'Inventory & Manufacturing';

    protected static function allowedRoles(): array
    {
        return ['System Manager', 'Poultry Manager'];
    }

    protected static ?string $model = ItemGroup::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return ItemGroupForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ItemGroupsTable::configure($table);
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
            'index' => ListItemGroups::route('/'),
            'create' => CreateItemGroup::route('/create'),
            'edit' => EditItemGroup::route('/{record}/edit'),
        ];
    }
}
