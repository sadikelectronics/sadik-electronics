<?php

namespace App\Filament\Resources\StockAlerts;

use App\Filament\Concerns\HasRolePermissions;
use App\Filament\Resources\StockAlerts\Pages\ListStockAlerts;
use App\Filament\Resources\StockAlerts\Tables\StockAlertsTable;
use App\Models\StockAlert;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use UnitEnum;

class StockAlertResource extends Resource
{
    use HasRolePermissions;

    protected static ?string $model = StockAlert::class;

    // "Product Manage" already has a group icon, so no item icon.
    protected static string|BackedEnum|null $navigationIcon = null;

    protected static string|UnitEnum|null $navigationGroup = 'Product Manage';

    protected static ?string $navigationLabel = 'Stock Alerts';

    protected static ?string $modelLabel = 'Stock Alert';

    protected static ?string $pluralModelLabel = 'Stock Alerts';

    protected static ?int $navigationSort = 9;

    public static function table(Table $table): Table
    {
        return StockAlertsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStockAlerts::route('/'),
        ];
    }

    /** Number of people still waiting. */
    public static function getNavigationBadge(): ?string
    {
        $waiting = StockAlert::whereNull('notified_at')->count();

        return $waiting > 0 ? (string) $waiting : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }
}
