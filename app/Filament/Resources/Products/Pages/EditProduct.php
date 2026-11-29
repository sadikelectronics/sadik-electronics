<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use App\Models\ProductHistory;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected array $before = [];

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    /** Remember how the product looked before the save. */
    protected function beforeSave(): void
    {
        $this->before = ProductHistory::snapshot($this->record);
    }

    protected function afterSave(): void
    {
        $this->record->refresh();

        $changes = ProductHistory::diff($this->before, ProductHistory::snapshot($this->record));

        if ($changes !== []) {
            ProductHistory::log($this->record, 'Product edited', $changes);
        }
    }
}
