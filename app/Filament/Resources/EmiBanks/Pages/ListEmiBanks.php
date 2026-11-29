<?php

namespace App\Filament\Resources\EmiBanks\Pages;

use App\Filament\Resources\EmiBanks\EmiBankResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListEmiBanks extends ListRecords
{
    protected static string $resource = EmiBankResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->label('Add New')];
    }
}
