<?php

namespace App\Filament\Pages;

use App\Filament\Concerns\HasPagePermission;
use BackedEnum;
use Filament\Pages\Page;
use UnitEnum;

class CityArea extends Page
{
    use HasPagePermission;

    protected static function permission(): array
    {
        return ['delivery-areas', 'view'];
    }

    protected string $view = 'filament.pages.city-area';

    protected static string|BackedEnum|null $navigationIcon = null;

    protected static string|UnitEnum|null $navigationGroup = 'Delivery Manage';

    protected static ?string $navigationLabel = 'City / Area';

    protected static ?string $title = 'City / Area';

    protected static ?string $slug = 'city-area';

    protected static ?int $navigationSort = 3;
}
