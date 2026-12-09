<?php

namespace App\Filament\Resources\Roles\Schemas;

use App\Domains\ErpCore\Services\ModulePermissionRegistry;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Spatie\Permission\Models\Permission;

class RoleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Role Name')
                    ->required()
                    ->unique(ignoreRecord: true),
                Hidden::make('guard_name')
                    ->default('web'),
                CheckboxList::make('permissions')
                    ->label('Allowed Modules & Pages')
                    ->relationship('permissions', 'name')
                    ->getOptionLabelFromRecordUsing(
                        fn (Permission $record): string => ModulePermissionRegistry::modules()[$record->name] ?? $record->name
                    )
                    ->columns(2)
                    ->searchable()
                    ->bulkToggleable()
                    ->columnSpanFull(),
            ]);
    }
}
