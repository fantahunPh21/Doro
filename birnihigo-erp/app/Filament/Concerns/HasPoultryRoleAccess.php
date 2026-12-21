<?php

namespace App\Filament\Concerns;

use App\Domains\ErpCore\Services\ModulePermissionRegistry;

trait HasPoultryRoleAccess
{
    private static ?int $memoUserId = null;

    private static bool $memoIsSystemManager = false;

    /** @var array<string, bool> */
    private static array $memoPermissions = [];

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

        if (self::$memoUserId !== $user->id) {
            self::$memoUserId = $user->id;
            $user->loadMissing('roles', 'permissions');
            self::$memoIsSystemManager = $user->hasRole('System Manager');
            self::$memoPermissions = [];
        }

        if (self::$memoIsSystemManager) {
            return true;
        }

        $perm = static::permissionName();

        return self::$memoPermissions[$perm] ??= $user->can($perm);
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
