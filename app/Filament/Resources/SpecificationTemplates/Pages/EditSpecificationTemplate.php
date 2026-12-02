<?php

namespace App\Filament\Resources\SpecificationTemplates\Pages;

use App\Filament\Resources\SpecificationTemplates\SpecificationTemplateResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSpecificationTemplate extends EditRecord
{
    protected static string $resource = SpecificationTemplateResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}
