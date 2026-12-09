<?php

namespace App\Filament\Resources\PoultryFeedProductions;

use App\Filament\Resources\PoultryFeedProductions\Pages\CreatePoultryFeedProduction;
use App\Filament\Resources\PoultryFeedProductions\Pages\EditPoultryFeedProduction;
use App\Filament\Resources\PoultryFeedProductions\Pages\ListPoultryFeedProductions;
use App\Filament\Resources\PoultryFeedProductions\Schemas\PoultryFeedProductionForm;
use App\Filament\Resources\PoultryFeedProductions\Tables\PoultryFeedProductionsTable;
use App\Models\PoultryFeedProduction;
use BackedEnum;
use App\Filament\Concerns\HasPoultryRoleAccess;
use Filament\Resources\Resource;
use UnitEnum;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PoultryFeedProductionResource extends Resource
{
    use HasPoultryRoleAccess;

    protected static string|UnitEnum|null $navigationGroup = 'Feed Mill';

    protected static function allowedRoles(): array
    {
        return ['System Manager', 'Poultry Manager', 'Feed Mill Operator'];
    }

    protected static ?string $model = PoultryFeedProduction::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return PoultryFeedProductionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PoultryFeedProductionsTable::configure($table);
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
            'index' => ListPoultryFeedProductions::route('/'),
            'create' => CreatePoultryFeedProduction::route('/create'),
            'edit' => EditPoultryFeedProduction::route('/{record}/edit'),
        ];
    }
}
