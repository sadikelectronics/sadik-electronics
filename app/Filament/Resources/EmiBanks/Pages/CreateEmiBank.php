<?php

namespace App\Filament\Resources\EmiBanks\Pages;

use App\Filament\Resources\EmiBanks\EmiBankResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Enums\Width;

class CreateEmiBank extends CreateRecord
{
    protected static string $resource = EmiBankResource::class;

    protected Width|string|null $maxContentWidth = Width::Full;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
