<?php

namespace App\Filament\Resources\Redirections\Pages;

use App\Filament\Resources\Redirections\RedirectionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageRedirections extends ManageRecords
{
    protected static string $resource = RedirectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Add New')
                ->color('success')
                ->createAnother(false)
                ->modalHeading('Redirection Form')
                ->modalSubmitActionLabel('Submit')
                ->modalCancelActionLabel('Close'),
        ];
    }
}
