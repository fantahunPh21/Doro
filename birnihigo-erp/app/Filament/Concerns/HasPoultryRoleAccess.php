<?php

namespace App\Filament\Concerns;

trait HasPoultryRoleAccess
{
    protected static function allowedRoles(): array
    {
        return ['System Manager', 'Poultry Manager'];
    }

    public static function canViewAny(): bool
    {
        $user = auth()->user();

        return $user ? $user->hasAnyRole(static::allowedRoles()) : false;
    }

    public static function canCreate(): bool
    {
        return static::canViewAny();
    }

    public static function canEdit($record): bool
    {
        return static::canViewAny();
    }

    public static function canDelete($record): bool
    {
        $user = auth()->user();

        return $user ? $user->hasAnyRole(['System Manager', 'Poultry Manager']) : false;
    }
}
