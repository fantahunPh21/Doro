<?php

namespace App\Filament\Concerns;

use App\Domains\ErpCore\Services\ModulePermissionRegistry;

trait HasPoultryRoleAccess
{
    public static function permissionName(): string
    {
        return ModulePermissionRegistry::permissionForModel(static::getModel());
    }

    public static function canViewAny(): bool
    {
        $user = auth()->user();
        if (! $user) {
            return false;
        }

        if ($user->hasRole('System Manager')) {
            return true;
        }

        return $user->can(static::permissionName());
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
        return static::canViewAny();
    }
}
