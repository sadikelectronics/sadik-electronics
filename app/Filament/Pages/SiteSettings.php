<?php

namespace App\Filament\Pages;

use App\Filament\Concerns\HasPagePermission;
use App\Models\SiteSetting;
use Awcodes\Curator\Components\Forms\CuratorPicker;
use BackedEnum;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class SiteSettings extends Page
{
    use HasPagePermission;

    protected static function permission(): array
    {
        return ['site-settings', 'view'];
    }

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'Setting';

    protected static ?string $navigationLabel = 'Site Setting';

    protected static ?int $navigationSort = 1;

    protected static ?string $slug = 'site-setting';

    protected string $view = 'filament.pages.site-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(SiteSetting::current()->toArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Tabs::make('Site settings')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('General')->schema([
                            Section::make('Brand')->columns(2)->schema([
                                TextInput::make('site_name')->label('Site name')->required()->maxLength(120),
                                TextInput::make('tagline')->maxLength(160),
                                FileUpload::make('logo')
                                    ->label('Logo')
                                    ->image()
                                    ->disk('public')
                                    ->directory('site')
                                    ->visibility('public')
                                    ->maxSize(2048)
                                    ->helperText('Shown in the header. PNG or SVG with a transparent background works best.'),
                                FileUpload::make('footer_logo')
                                    ->label('Footer logo (optional)')
                                    ->image()
                                    ->disk('public')
                                    ->directory('site')
                                    ->visibility('public')
                                    ->maxSize(2048)
                                    ->helperText('Use a white version for the colored footer. Leave empty to reuse the header logo.'),
                                FileUpload::make('favicon')
                                    ->label('Favicon')
                                    ->disk('public')
                                    ->directory('site')
                                    ->visibility('public')
                                    ->acceptedFileTypes(['image/png', 'image/x-icon', 'image/vnd.microsoft.icon', 'image/svg+xml', 'image/webp'])
                                    ->maxSize(512)
                                    ->helperText('Small square icon shown in the browser tab.'),
                                TextInput::make('logo_height')
                                    ->label('Header logo height (px)')
                                    ->numeric()->minValue(20)->maxValue(120)->default(44),
                            ]),
                        ]),

                        Tab::make('Header')->schema([
                            Section::make('Announcement bar')->columns(2)->schema([
                                Toggle::make('announcement_enabled')->label('Show announcement bar')->columnSpanfull(),
                                TextInput::make('announcement_text')->label('Text')->maxLength(200),
                                TextInput::make('announcement_link')->label('Link (optional)')->maxLength(255),
                            ]),
                            Section::make('Search')->schema([
                                TextInput::make('search_placeholder')->label('Search box placeholder')->maxLength(120),
                            ]),
                            Section::make('Language')->schema([
                                Toggle::make('bangla_enabled')
                                    ->label('Enable Bangla language option')
                                    ->default(true)
                                    ->helperText('Shows an EN | বাং switch in the header. Bangla is translated automatically by Google, and product names stay in English. Turn off to hide the switch and show the site in English only.'),
                            ]),
                            Section::make('Header menu')
                                ->description('Three levels: menu → sub menu → sub-sub menu. Drag the handle to reorder items inside the same level. Leave the URL empty to make an item a dropdown title only.')
                                ->schema([
                                    Repeater::make('header_menu')
                                        ->label('Menu')
                                        ->schema([
                                            TextInput::make('label')->required()->maxLength(60),
                                            TextInput::make('url')
                                                ->label('URL')
                                                ->maxLength(255)
                                                ->helperText('Use /page-slug for your own pages.'),

                                            Repeater::make('children')
                                                ->label('Sub menu')
                                                ->schema([
                                                    TextInput::make('label')->required()->maxLength(60),
                                                    TextInput::make('url')->label('URL')->maxLength(255),

                                                    Repeater::make('children')
                                                        ->label('Sub-sub menu')
                                                        ->schema([
                                                            TextInput::make('label')->required()->maxLength(60),
                                                            TextInput::make('url')->label('URL')->maxLength(255),
                                                        ])
                                                        ->columns(2)
                                                        ->reorderable()
                                                        ->collapsible()
                                                        ->itemLabel(fn (array $state): ?string => $state['label'] ?? null)
                                                        ->addActionLabel('Add sub-sub item')
                                                        ->defaultItems(0)
                                                        ->columnSpanFull(),
                                                ])
                                                ->columns(2)
                                                ->reorderable()
                                                ->collapsible()
                                                ->collapsed()
                                                ->itemLabel(fn (array $state): ?string => $state['label'] ?? null)
                                                ->addActionLabel('Add sub item')
                                                ->defaultItems(0)
                                                ->columnSpanFull(),
                                        ])
                                        ->columns(2)
                                        ->reorderable()
                                        ->collapsible()
                                        ->itemLabel(fn (array $state): ?string => $state['label'] ?? null)
                                        ->addActionLabel('Add menu item')
                                        ->defaultItems(0),
                                ]),
                        ]),

                        Tab::make('Footer')->schema([
                            Section::make('Footer menus')
                                ->description('The footer shows these menus left to right in this order. Drag the handle to shuffle menus or the links inside a menu. Pages made in Custom Page are linked as /their-slug.')
                                ->schema([
                                    Repeater::make('footer_columns')
                                        ->label('Menus')
                                        ->schema([
                                            TextInput::make('title')->label('Menu title')->required()->maxLength(60),
                                            Repeater::make('links')
                                                ->label('Links (drag to reorder)')
                                                ->schema([
                                                    TextInput::make('label')->required()->maxLength(60),
                                                    TextInput::make('url')->label('URL')->required()->maxLength(255),
                                                ])
                                                ->columns(2)
                                                ->reorderable()
                                                ->addActionLabel('Add link')
                                                ->defaultItems(0),
                                        ])
                                        ->itemLabel(fn (array $state): ?string => $state['title'] ?? null)
                                        ->reorderable()
                                        ->collapsible()
                                        ->maxItems(4)
                                        ->addActionLabel('Add menu')
                                        ->defaultItems(0),
                                ]),
                            Section::make('Copyright')->schema([
                                TextInput::make('copyright')
                                    ->maxLength(200)
                                    ->helperText('Use {year} to insert the current year automatically.'),
                            ]),
                        ]),

                        Tab::make('Information & Social')->schema([
                            Section::make('Information (footer left side)')->columns(2)->schema([
                                Textarea::make('address')->rows(3)->maxLength(300),
                                Textarea::make('phone')
                                    ->label('Phone numbers')
                                    ->rows(3)
                                    ->maxLength(255)
                                    ->helperText('One number per line. The first one also shows in the header top bar.'),
                                TextInput::make('email')->email()->maxLength(120),
                                TextInput::make('working_hours')->maxLength(120)->placeholder('Sat – Thu, 10:00 AM – 8:00 PM'),
                                Textarea::make('footer_about')->label('About text (optional)')->rows(2)->maxLength(500)->columnSpanFull(),
                            ]),
                            Section::make('Social links')
                                ->description('Shown as round icons. Drag to change the order. WhatsApp can be just a number.')
                                ->schema([
                                    Repeater::make('social_links')
                                        ->label('Social icons')
                                        ->schema([
                                            Select::make('network')->options(SiteSetting::NETWORKS)->required(),
                                            TextInput::make('url')->label('Link')->required()->maxLength(255),
                                        ])
                                        ->columns(2)
                                        ->reorderable()
                                        ->itemLabel(fn (array $state): ?string => SiteSetting::NETWORKS[$state['network'] ?? ''] ?? null)
                                        ->addActionLabel('Add social icon')
                                        ->defaultItems(0),
                                ]),
                        ]),

                        Tab::make('Product Page')->schema([
                            Section::make('Product page banner')
                                ->description('Shown under the Add To Cart and Buy Now buttons on every product page. Leave empty to hide it.')
                                ->columns(2)
                                ->schema([
                                    CuratorPicker::make('product_banner')
                                        ->label('Banner image'),
                                    TextInput::make('product_banner_link')
                                        ->label('Banner link (optional)')
                                        ->maxLength(255),
                                ]),
                        ]),

                        Tab::make('Colors')->schema([
                            Section::make('Theme colors')
                                ->description('Leave empty to use the default teal theme. Changes apply to the whole storefront.')
                                ->columns(3)
                                ->schema([
                                    ColorPicker::make('primary_color')->label('Primary (default #0F766E)'),
                                    ColorPicker::make('secondary_color')->label('Secondary (default #134E4A)'),
                                    ColorPicker::make('accent_color')->label('Accent (default #FF5722)'),
                                ]),
                        ]),

                        Tab::make('SEO')->schema([
                            Section::make('Default meta')->schema([
                                TextInput::make('meta_title')->label('Default page title')->maxLength(160),
                                Textarea::make('meta_description')->label('Default meta description')->rows(3)->maxLength(320),
                            ]),
                            Section::make('Google Analytics')->schema([
                                TextInput::make('google_analytics_id')
                                    ->label('Measurement ID')
                                    ->placeholder('G-XXXXXXXXXX')
                                    ->maxLength(30)
                                    ->regex('/^G-[A-Za-z0-9]+$/')
                                    ->dehydrateStateUsing(fn ($state) => filled($state) ? strtoupper(trim($state)) : null)
                                    ->helperText('Paste the Measurement ID from Google Analytics. Leave empty to turn tracking off.'),
                            ]),
                            Section::make('Facebook Pixel')->schema([
                                TextInput::make('facebook_pixel_id')
                                    ->label('Pixel ID')
                                    ->placeholder('1117506105482777')
                                    ->maxLength(30)
                                    ->regex('/^[0-9]{10,20}$/')
                                    ->dehydrateStateUsing(fn ($state) => filled($state) ? trim($state) : null)
                                    ->helperText('Numbers only, from Meta Events Manager. Leave empty to turn it off.'),
                            ]),
                        ]),

                        Tab::make('Performance')->schema([
                            Section::make('Speed (cache)')
                                ->description('Rarely-changing parts of the site (menus, sliders, banners, chat widget) are remembered for a while so pages load faster.')
                                ->schema([
                                    TextInput::make('cache_minutes')
                                        ->label('Cache time (minutes)')
                                        ->numeric()
                                        ->integer()
                                        ->minValue(0)
                                        ->maxValue(1440)
                                        ->default(60)
                                        ->required()
                                        ->helperText('Default 60. Edits you save in the admin always show immediately, so this is only a safety limit. Use 0 to turn caching off.'),
                                ]),
                        ]),
                    ]),
            ]);
    }

    public function save(): void
    {
        $state = $this->form->getState();

        SiteSetting::current()->update($state);

        Notification::make()
            ->title('Site settings saved')
            ->success()
            ->send();
    }
}
