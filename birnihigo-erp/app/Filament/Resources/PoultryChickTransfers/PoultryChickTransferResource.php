<?php

namespace App\Filament\Resources\PoultryChickTransfers;

use App\Filament\Resources\PoultryChickTransfers\Pages\CreatePoultryChickTransfer;
use App\Filament\Resources\PoultryChickTransfers\Pages\EditPoultryChickTransfer;
use App\Filament\Resources\PoultryChickTransfers\Pages\ListPoultryChickTransfers;
use App\Filament\Resources\PoultryChickTransfers\Schemas\PoultryChickTransferForm;
use App\Filament\Resources\PoultryChickTransfers\Tables\PoultryChickTransfersTable;
use App\Models\PoultryChickTransfer;
use BackedEnum;
use App\Filament\Concerns\HasPoultryRoleAccess;
use Filament\Resources\Resource;
use UnitEnum;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PoultryChickTransferResource extends Resource
{
    use HasPoultryRoleAccess;

    protected static string|UnitEnum|null $navigationGroup = 'Hatchery';

    protected static function allowedRoles(): array
    {
        return ['System Manager', 'Poultry Manager'];
    }

    protected static ?string $model = PoultryChickTransfer::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return PoultryChickTransferForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PoultryChickTransfersTable::configure($table);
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
            'index' => ListPoultryChickTransfers::route('/'),
            'create' => CreatePoultryChickTransfer::route('/create'),
            'edit' => EditPoultryChickTransfer::route('/{record}/edit'),
        ];
    }
}
