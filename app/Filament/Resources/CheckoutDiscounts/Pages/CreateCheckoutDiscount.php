<?php

namespace App\Filament\Resources\CheckoutDiscounts\Pages;

use App\Filament\Resources\CheckoutDiscounts\CheckoutDiscountResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Enums\Width;

class CreateCheckoutDiscount extends CreateRecord
{
    protected static string $resource = CheckoutDiscountResource::class;

    protected Width|string|null $maxContentWidth = Width::Full;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
