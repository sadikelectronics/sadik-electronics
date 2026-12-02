<?php

namespace App\Filament\Concerns;

use Filament\Facades\Filament;
use Illuminate\Database\Eloquent\Model;

/** Resources that only Super Admins may open or change (Roles, Staff). */
trait SuperAdminOnly
{
    protected static function isSuper(): bool
    {
        return Filament::auth()->user()?->isSuperAdmin() ?? false;
    }

    public static function canViewAny(): bool
    {
        return static::isSuper();
    }

    public static function canView(Model $record): bool
    {
        return static::isSuper();
    }

    public static function canCreate(): bool
    {
        return static::isSuper();
    }

    public static function canEdit(Model $record): bool
    {
        return static::isSuper();
    }

    public static function canDelete(Model $record): bool
    {
        return static::isSuper();
    }

    public static function canDeleteAny(): bool
    {
        return static::isSuper();
    }
}
