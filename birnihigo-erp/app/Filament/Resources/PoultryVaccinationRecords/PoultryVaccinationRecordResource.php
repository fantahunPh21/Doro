<?php

namespace App\Filament\Resources\PoultryVaccinationRecords;

use App\Filament\Resources\PoultryVaccinationRecords\Pages\CreatePoultryVaccinationRecord;
use App\Filament\Resources\PoultryVaccinationRecords\Pages\EditPoultryVaccinationRecord;
use App\Filament\Resources\PoultryVaccinationRecords\Pages\ListPoultryVaccinationRecords;
use App\Filament\Resources\PoultryVaccinationRecords\Schemas\PoultryVaccinationRecordForm;
use App\Filament\Resources\PoultryVaccinationRecords\Tables\PoultryVaccinationRecordsTable;
use App\Models\PoultryVaccinationRecord;
use BackedEnum;
use App\Filament\Concerns\HasPoultryRoleAccess;
use Filament\Resources\Resource;
use UnitEnum;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PoultryVaccinationRecordResource extends Resource
{
    use HasPoultryRoleAccess;

    protected static string|UnitEnum|null $navigationGroup = 'Vaccination';

    protected static ?string $navigationLabel = 'Vaccination Records';

    protected static ?int $navigationSort = 3;

    protected static function allowedRoles(): array
    {
        return ['System Manager', 'Poultry Manager', 'Vaccination In-charge'];
    }

    protected static ?string $model = PoultryVaccinationRecord::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return PoultryVaccinationRecordForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PoultryVaccinationRecordsTable::configure($table);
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
            'index' => ListPoultryVaccinationRecords::route('/'),
            'create' => CreatePoultryVaccinationRecord::route('/create'),
            'edit' => EditPoultryVaccinationRecord::route('/{record}/edit'),
        ];
    }
}
