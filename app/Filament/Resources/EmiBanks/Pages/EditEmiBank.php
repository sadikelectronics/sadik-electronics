<?php

namespace App\Filament\Resources\EmiBanks\Pages;

use App\Filament\Resources\EmiBanks\EmiBankResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Enums\Width;

class EditEmiBank extends EditRecord
{
    protected static string $resource = EmiBankResource::class;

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
