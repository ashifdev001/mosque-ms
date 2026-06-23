<?php

namespace App\Filament\Concerns;

use Illuminate\Database\Eloquent\Model;

/**
 * Gates a Filament resource behind a single spatie permission (its
 * $modulePermission, e.g. "manage donations"), resolved in the current mosque's
 * team context. Super-admins bypass everything via the Gate::before hook in
 * AppServiceProvider, so these checks only constrain ordinary tenant users.
 *
 * "manage <module>" grants full CRUD; lacking it hides the resource (nav +
 * routes) entirely.
 */
trait HasModulePermission
{
    public static function canViewAny(): bool
    {
        return static::userCanManage();
    }

    public static function canView(Model $record): bool
    {
        return static::userCanManage();
    }

    public static function canCreate(): bool
    {
        return static::userCanManage();
    }

    public static function canEdit(Model $record): bool
    {
        return static::userCanManage();
    }

    public static function canDelete(Model $record): bool
    {
        return static::userCanManage();
    }

    public static function canDeleteAny(): bool
    {
        return static::userCanManage();
    }

    protected static function userCanManage(): bool
    {
        return (bool) auth()->user()?->can(static::$modulePermission);
    }
}
