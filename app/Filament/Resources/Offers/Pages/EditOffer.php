<?php

namespace App\Filament\Resources\Offers\Pages;

use App\Filament\Resources\Offers\OfferResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Enums\Width;

class EditOffer extends EditRecord
{
    protected static string $resource = OfferResource::class;

    protected array $productIds = [];

    public function getMaxContentWidth(): Width|string|null
    {
        return Width::Full;
    }

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['product_ids'] = $this->record->products()->pluck('products.id')->map(fn ($i) => (int) $i)->all();

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $this->productIds = $data['product_ids'] ?? [];
        unset($data['product_ids']);

        return $data;
    }

    protected function afterSave(): void
    {
        $this->record->syncProducts($this->productIds);
    }
}
