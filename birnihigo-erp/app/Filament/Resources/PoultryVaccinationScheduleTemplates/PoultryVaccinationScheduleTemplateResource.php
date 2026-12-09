<?php

namespace App\Filament\Resources\PoultryVaccinationScheduleTemplates;

use App\Filament\Resources\PoultryVaccinationScheduleTemplates\Pages\CreatePoultryVaccinationScheduleTemplate;
use App\Filament\Resources\PoultryVaccinationScheduleTemplates\Pages\EditPoultryVaccinationScheduleTemplate;
use App\Filament\Resources\PoultryVaccinationScheduleTemplates\Pages\ListPoultryVaccinationScheduleTemplates;
use App\Filament\Resources\PoultryVaccinationScheduleTemplates\Schemas\PoultryVaccinationScheduleTemplateForm;
use App\Filament\Resources\PoultryVaccinationScheduleTemplates\Tables\PoultryVaccinationScheduleTemplatesTable;
use App\Models\PoultryVaccinationScheduleTemplate;
use BackedEnum;
use App\Filament\Concerns\HasPoultryRoleAccess;
use Filament\Resources\Resource;
use UnitEnum;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PoultryVaccinationScheduleTemplateResource extends Resource
{
    use HasPoultryRoleAccess;

    protected static string|UnitEnum|null $navigationGroup = 'Vaccination';

    protected static ?string $navigationLabel = 'Vaccination Schedule Template';

    protected static ?int $navigationSort = 1;

    protected static function allowedRoles(): array
    {
        return ['System Manager', 'Poultry Manager'];
    }

    protected static ?string $model = PoultryVaccinationScheduleTemplate::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return PoultryVaccinationScheduleTemplateForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PoultryVaccinationScheduleTemplatesTable::configure($table);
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
            'index' => ListPoultryVaccinationScheduleTemplates::route('/'),
            'create' => CreatePoultryVaccinationScheduleTemplate::route('/create'),
            'edit' => EditPoultryVaccinationScheduleTemplate::route('/{record}/edit'),
        ];
    }
}
