<?php

namespace App\Filament\Resources\PoultryVaccinationDues;

use App\Filament\Resources\PoultryVaccinationDues\Pages\CreatePoultryVaccinationDue;
use App\Filament\Resources\PoultryVaccinationDues\Pages\EditPoultryVaccinationDue;
use App\Filament\Resources\PoultryVaccinationDues\Pages\ListPoultryVaccinationDues;
use App\Filament\Resources\PoultryVaccinationDues\Schemas\PoultryVaccinationDueForm;
use App\Filament\Resources\PoultryVaccinationDues\Tables\PoultryVaccinationDuesTable;
use App\Models\PoultryVaccinationDue;
use BackedEnum;
use App\Filament\Concerns\HasPoultryRoleAccess;
use Filament\Resources\Resource;
use UnitEnum;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PoultryVaccinationDueResource extends Resource
{
    use HasPoultryRoleAccess;

    protected static string|UnitEnum|null $navigationGroup = 'Vaccination';

    protected static ?string $navigationLabel = 'Vaccination Due List';

    protected static ?int $navigationSort = 2;

    protected static function allowedRoles(): array
    {
        return ['System Manager', 'Poultry Manager', 'Vaccination In-charge'];
    }

    protected static ?string $model = PoultryVaccinationDue::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return PoultryVaccinationDueForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PoultryVaccinationDuesTable::configure($table);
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
            'index' => ListPoultryVaccinationDues::route('/'),
            'create' => CreatePoultryVaccinationDue::route('/create'),
            'edit' => EditPoultryVaccinationDue::route('/{record}/edit'),
        ];
    }
}
