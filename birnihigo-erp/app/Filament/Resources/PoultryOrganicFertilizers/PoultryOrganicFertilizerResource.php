<?php

namespace App\Filament\Resources\PoultryOrganicFertilizers;

use App\Filament\Resources\PoultryOrganicFertilizers\Pages\CreatePoultryOrganicFertilizer;
use App\Filament\Resources\PoultryOrganicFertilizers\Pages\EditPoultryOrganicFertilizer;
use App\Filament\Resources\PoultryOrganicFertilizers\Pages\ListPoultryOrganicFertilizers;
use App\Filament\Resources\PoultryOrganicFertilizers\Schemas\PoultryOrganicFertilizerForm;
use App\Filament\Resources\PoultryOrganicFertilizers\Tables\PoultryOrganicFertilizersTable;
use App\Models\PoultryOrganicFertilizer;
use BackedEnum;
use App\Filament\Concerns\HasPoultryRoleAccess;
use Filament\Resources\Resource;
use UnitEnum;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PoultryOrganicFertilizerResource extends Resource
{
    use HasPoultryRoleAccess;

    protected static string|UnitEnum|null $navigationGroup = 'Processing & Cold Chain';

    protected static function allowedRoles(): array
    {
        return ['System Manager', 'Poultry Manager'];
    }

    protected static ?string $model = PoultryOrganicFertilizer::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return PoultryOrganicFertilizerForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PoultryOrganicFertilizersTable::configure($table);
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
            'index' => ListPoultryOrganicFertilizers::route('/'),
            'create' => CreatePoultryOrganicFertilizer::route('/create'),
            'edit' => EditPoultryOrganicFertilizer::route('/{record}/edit'),
        ];
    }
}
