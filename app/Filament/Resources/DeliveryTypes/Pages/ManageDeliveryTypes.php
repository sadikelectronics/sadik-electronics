<?php

namespace App\Filament\Resources\DeliveryTypes\Pages;

use App\Filament\Resources\DeliveryTypes\DeliveryTypeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageDeliveryTypes extends ManageRecords
{
    protected static string $resource = DeliveryTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Add New')
                ->modalHeading('Add New Delivery Type'),
        ];
    }
}
