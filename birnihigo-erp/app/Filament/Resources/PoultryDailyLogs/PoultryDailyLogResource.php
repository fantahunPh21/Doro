<?php

namespace App\Filament\Resources\PoultryDailyLogs;

use App\Filament\Resources\PoultryDailyLogs\Pages\CreatePoultryDailyLog;
use App\Filament\Resources\PoultryDailyLogs\Pages\EditPoultryDailyLog;
use App\Filament\Resources\PoultryDailyLogs\Pages\ListPoultryDailyLogs;
use App\Filament\Resources\PoultryDailyLogs\Schemas\PoultryDailyLogForm;
use App\Filament\Resources\PoultryDailyLogs\Tables\PoultryDailyLogsTable;
use App\Models\PoultryDailyLog;
use BackedEnum;
use App\Filament\Concerns\HasPoultryRoleAccess;
use Filament\Resources\Resource;
use UnitEnum;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PoultryDailyLogResource extends Resource
{
    use HasPoultryRoleAccess;

    protected static string|UnitEnum|null $navigationGroup = 'Flock Management';

    protected static function allowedRoles(): array
    {
        return ['System Manager', 'Poultry Manager', 'Poultry Attendant'];
    }

    protected static ?string $model = PoultryDailyLog::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return PoultryDailyLogForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PoultryDailyLogsTable::configure($table);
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
            'index' => ListPoultryDailyLogs::route('/'),
            'create' => CreatePoultryDailyLog::route('/create'),
            'edit' => EditPoultryDailyLog::route('/{record}/edit'),
        ];
    }
}
