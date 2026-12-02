<?php

namespace App\Filament\Resources\CheckoutDiscounts;

use App\Filament\Concerns\HasRolePermissions;
use App\Filament\Resources\CheckoutDiscounts\Pages\CreateCheckoutDiscount;
use App\Filament\Resources\CheckoutDiscounts\Pages\EditCheckoutDiscount;
use App\Filament\Resources\CheckoutDiscounts\Pages\ListCheckoutDiscounts;
use App\Filament\Resources\CheckoutDiscounts\Schemas\CheckoutDiscountForm;
use App\Filament\Resources\CheckoutDiscounts\Tables\CheckoutDiscountsTable;
use App\Models\CheckoutDiscount;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class CheckoutDiscountResource extends Resource
{
    use HasRolePermissions;

    protected static ?string $model = CheckoutDiscount::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static string|UnitEnum|null $navigationGroup = 'Marketing';

    protected static ?string $navigationLabel = 'Checkout Discount';

    protected static ?string $modelLabel = 'Checkout Discount';

    protected static ?string $pluralModelLabel = 'Checkout Discounts';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return CheckoutDiscountForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CheckoutDiscountsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCheckoutDiscounts::route('/'),
            'create' => CreateCheckoutDiscount::route('/create'),
            'edit' => EditCheckoutDiscount::route('/{record}/edit'),
        ];
    }
}
