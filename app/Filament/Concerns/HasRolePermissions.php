<?php

namespace App\Filament\Concerns;

use Filament\Facades\Filament;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Gives a resource view/create/edit/delete rules from the staff member's role.
 * The section key comes from the class name: BrandResource -> "brands".
 */
trait HasRolePermissions
{
    public static function permissionKey(): string
    {
        return Str::of(class_basename(static::class))
            ->beforeLast('Resource')
            ->kebab()
            ->plural()
            ->toString();
    }

    protected static function allowed(string $ability): bool
    {
        return Filament::auth()->user()?->hasPermission(static::permissionKey(), $ability) ?? false;
    }

    public static function canViewAny(): bool
    {
        return static::allowed('view');
    }

    public static function canView(Model $record): bool
    {
        return static::allowed('view');
    }

    public static function canCreate(): bool
    {
        return static::allowed('create');
    }

    public static function canEdit(Model $record): bool
    {
        return static::allowed('edit');
    }

    public static function canDelete(Model $record): bool
    {
        return static::allowed('delete');
    }

    public static function canDeleteAny(): bool
    {
        return static::allowed('delete');
    }
}
