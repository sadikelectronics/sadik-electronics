<?php

namespace App\Filament\Resources\SpecificationTemplates\Pages;

use App\Filament\Resources\SpecificationTemplates\SpecificationTemplateResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSpecificationTemplates extends ListRecords
{
    protected static string $resource = SpecificationTemplateResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
