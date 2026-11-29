<?php

namespace App\Filament\Resources\CheckoutDiscounts\Pages;

use App\Filament\Resources\CheckoutDiscounts\CheckoutDiscountResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCheckoutDiscounts extends ListRecords
{
    protected static string $resource = CheckoutDiscountResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->label('Add New')];
    }
}
