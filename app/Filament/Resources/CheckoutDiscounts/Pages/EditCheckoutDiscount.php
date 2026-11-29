<?php

namespace App\Filament\Resources\CheckoutDiscounts\Pages;

use App\Filament\Resources\CheckoutDiscounts\CheckoutDiscountResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Enums\Width;

class EditCheckoutDiscount extends EditRecord
{
    protected static string $resource = CheckoutDiscountResource::class;

    protected Width|string|null $maxContentWidth = Width::Full;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
