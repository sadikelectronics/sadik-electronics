<?php

namespace App\Filament\Resources\CustomPages;

use App\Filament\Concerns\HasRolePermissions;
use App\Filament\Resources\CustomPages\Pages\CreateCustomPage;
use App\Filament\Resources\CustomPages\Pages\EditCustomPage;
use App\Filament\Resources\CustomPages\Pages\ListCustomPages;
use App\Models\CustomPage;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class CustomPageResource extends Resource
{
    use HasRolePermissions;

    protected static ?string $model = CustomPage::class;

    protected static string|UnitEnum|null $navigationGroup = 'Customer Manage';

    protected static ?string $navigationLabel = 'Custom Page';

    protected static ?string $modelLabel = 'page';

    protected static ?string $pluralModelLabel = 'Custom Pages';

    protected static ?string $recordTitleAttribute = 'title';

    protected static ?int $navigationSort = 20;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->label('Title')
                ->placeholder('Page title')
                ->required()
                ->maxLength(255)
                ->live(onBlur: true)
                ->afterStateUpdated(function (Set $set, ?string $state, string $operation) {
                    if ($operation === 'create' && filled($state)) {
                        $set('slug', Str::slug($state));
                    }
                }),

            TextInput::make('slug')
                ->label('Slug')
                ->placeholder('Page slug')
                ->required()
                ->maxLength(120)
                ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')
                ->notIn(['login', 'register', 'logout', 'account', 'locations', 'cart', 'checkout', 'admin'])
                ->unique(ignoreRecord: true)
                ->helperText('Lowercase letters, numbers and dashes only. The page opens at /your-slug')
                ->disabled(fn (?CustomPage $record) => $record?->isProtected() ?? false)
                ->dehydrated(),

            TextInput::make('seo_title')
                ->label('SEO Title')
                ->placeholder('SEO Title')
                ->maxLength(255),

            Textarea::make('seo_description')
                ->label('SEO Description')
                ->placeholder('SEO Description')
                ->rows(4),

            RichEditor::make('content')
                ->label('Page Content')
                ->fileAttachmentsDisk('public')
                ->fileAttachmentsDirectory('pages')
                ->extraInputAttributes(['style' => 'min-height: 22rem'])
                ->columnSpanFull(),
        ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('Id'),
                TextColumn::make('title')->label('Title'),
                TextColumn::make('slug')->label('Page Url'),
            ])
            ->defaultSort('id')
            ->recordUrl(null)
            ->recordAction(null)
            ->recordActions([
                EditAction::make()->iconButton()->tooltip('Edit page'),
                DeleteAction::make()
                    ->iconButton()
                    ->tooltip('Delete page')
                    ->hidden(fn (CustomPage $record) => $record->isProtected()),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCustomPages::route('/'),
            'create' => CreateCustomPage::route('/create'),
            'edit' => EditCustomPage::route('/{record}/edit'),
        ];
    }
}
