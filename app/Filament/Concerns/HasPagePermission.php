<?php

namespace App\Filament\Concerns;

use Filament\Facades\Filament;

trait HasPagePermission
{
    /** @return array{0: string, 1: string} [section, ability] */
    abstract protected static function permission(): array;

    public static function canAccess(): bool
    {
        [$section, $ability] = static::permission();

        return Filament::auth()->user()?->hasPermission($section, $ability) ?? false;
    }
}
