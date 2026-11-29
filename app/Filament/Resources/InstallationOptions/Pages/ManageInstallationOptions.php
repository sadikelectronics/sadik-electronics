<?php

namespace App\Filament\Resources\InstallationOptions\Pages;

use App\Filament\Resources\InstallationOptions\InstallationOptionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageInstallationOptions extends ManageRecords
{
    protected static string $resource = InstallationOptionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Add New')
                ->modalHeading('Installation Option'),
        ];
    }
}
