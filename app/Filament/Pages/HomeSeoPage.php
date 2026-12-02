<?php

namespace App\Filament\Pages;

use App\Filament\Concerns\HasPagePermission;
use App\Models\HomeSeo;
use BackedEnum;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class HomeSeoPage extends Page implements HasSchemas
{
    use HasPagePermission;
    use InteractsWithSchemas;

    protected static function permission(): array
    {
        return ['home-seo', 'view'];
    }

    protected string $view = 'filament.pages.home-seo';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMagnifyingGlass;

    protected static string|UnitEnum|null $navigationGroup = 'Web Manage';

    protected static ?string $navigationLabel = 'Home SEO';

    protected static ?string $title = 'SEO Content';

    protected static ?string $slug = 'home-seo';

    protected static ?int $navigationSort = 3;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(HomeSeo::current()->only(['meta_title', 'meta_description', 'marquee_text', 'content']));
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Section::make('Meta')->schema([
                    TextInput::make('meta_title')->label('Meta Title')->maxLength(255),
                    Textarea::make('meta_description')->label('Meta Description')->rows(3)->maxLength(500),
                ]),

                Section::make('Marquee line')->schema([
                    TextInput::make('marquee_text')
                        ->label('Scrolling text')
                        ->placeholder('Official Warranty | 4 Hours Delivery | 36 Months Emi Facility')
                        ->helperText('Shown as a moving line above the content. Separate items with  |  Leave empty to hide.')
                        ->maxLength(500),
                ]),

                Section::make('Content Editor')->schema([
                    RichEditor::make('content')
                        ->hiddenLabel()
                        ->toolbarButtons([
                            'bold',
                            'italic',
                            'underline',
                            'strike',
                            'h1',
                            'h2',
                            'h3',
                            'bulletList',
                            'orderedList',
                            'blockquote',
                            'link',
                            'undo',
                            'redo',
                        ])
                        ->columnSpanFull(),
                ]),
            ]);
    }

    public function save(): void
    {
        HomeSeo::current()->update($this->form->getState());

        Notification::make()->title('Home SEO updated')->success()->send();
    }
}
