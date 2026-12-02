<?php

namespace App\Filament\Resources\Sliders\Pages;

use App\Filament\Resources\Sliders\SliderResource;
use App\Models\HomeBanner;
use Awcodes\Curator\Components\Forms\CuratorPicker;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRecords;
use Filament\Schemas\Components\Section;
use Filament\Support\Enums\Width;

class ManageSliders extends ManageRecords
{
    protected static string $resource = SliderResource::class;

    public function getMaxContentWidth(): Width|string|null
    {
        return Width::Full;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('besideImages')
                ->label('Beside slider images')
                ->color('gray')
                ->modalHeading('Beside slider images')
                ->modalSubmitActionLabel('Update')
                ->modalWidth(Width::ThreeExtraLarge)
                ->fillForm(fn (): array => [
                    'top_image_id' => HomeBanner::where('position', 'top')->value('image_id'),
                    'top_url' => HomeBanner::where('position', 'top')->value('url'),
                    'bottom_image_id' => HomeBanner::where('position', 'bottom')->value('image_id'),
                    'bottom_url' => HomeBanner::where('position', 'bottom')->value('url'),
                ])
                ->schema([
                    Section::make('Top Image')->schema([
                        CuratorPicker::make('top_image_id')->label('Top Image'),
                        TextInput::make('top_url')->label('Link')->maxLength(500),
                    ]),
                    Section::make('Bottom Image')->schema([
                        CuratorPicker::make('bottom_image_id')->label('Bottom Image'),
                        TextInput::make('bottom_url')->label('Link')->maxLength(500),
                    ]),
                ])
                ->action(function (array $data): void {
                    foreach (['top', 'bottom'] as $position) {
                        HomeBanner::updateOrCreate(
                            ['position' => $position],
                            ['image_id' => $data["{$position}_image_id"] ?? null, 'url' => $data["{$position}_url"] ?? null]
                        );
                    }

                    Notification::make()->title('Beside images updated')->success()->send();
                }),

            CreateAction::make()
                ->label('Add New')
                ->color('success')
                ->createAnother(false)
                ->modalHeading('Slider Form')
                ->modalSubmitActionLabel('Submit')
                ->modalCancelActionLabel('Close'),
        ];
    }
}
