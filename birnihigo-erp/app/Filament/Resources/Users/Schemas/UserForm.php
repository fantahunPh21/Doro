<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Domains\ErpCore\Services\ModulePermissionRegistry;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true),
                TextInput::make('password')
                    ->password()
                    ->revealable()
                    ->dehydrateStateUsing(fn (?string $state): ?string => filled($state) ? Hash::make($state) : null)
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->helperText('Leave blank on edit to keep existing password.'),
                Select::make('roles')
                    ->label('Assigned Roles')
                    ->relationship('roles', 'name')
                    ->multiple()
                    ->preload()
                    ->searchable(),
                CheckboxList::make('permissions')
                    ->label('Direct Module & Page Permissions (Optional)')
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
