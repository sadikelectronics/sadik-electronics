<?php

namespace App\Filament\Resources\HomeSections;

use App\Filament\Concerns\HasRolePermissions;
use App\Filament\Resources\HomeSections\Pages\CreateHomeSection;
use App\Filament\Resources\HomeSections\Pages\EditHomeSection;
use App\Filament\Resources\HomeSections\Pages\ListHomeSections;
use App\Models\Category;
use App\Models\HomeSection;
use App\Models\Product;
use Awcodes\Curator\Components\Forms\CuratorPicker;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

class HomeSectionResource extends Resource
{
    use HasRolePermissions;

    protected static ?string $model = HomeSection::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected static string|UnitEnum|null $navigationGroup = 'Web Manage';

    protected static ?string $navigationLabel = 'Layout Manage';

    protected static ?string $modelLabel = 'Home Content';

    protected static ?string $pluralModelLabel = 'Home Content Layout';

    protected static ?int $navigationSort = 1;

    public const TYPES = [
        'image' => 'Image',
        'products' => 'Simple Product',
        'categories' => 'Category List',
    ];

    public const TYPE_LABELS = [
        'image' => 'Image',
        'products' => 'Simple Products',
        'categories' => 'Category List',
    ];

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Select content type')->schema([
                Radio::make('type')
                    ->hiddenLabel()
                    ->options(self::TYPES)
                    ->default('image')
                    ->inline()
                    ->live()
                    ->required(),
            ]),

            Grid::make(['default' => 1, 'lg' => 3])->schema([
                Group::make([
                    Section::make('Details')->schema([
                        TextInput::make('name')
                            ->label(fn (Get $get) => $get('type') === 'image' ? 'Name (admin only, optional)' : 'Section Title')
                            ->required(fn (Get $get) => $get('type') !== 'image')
                            ->maxLength(255),

                        TextInput::make('url')
                            ->label('URL (View all link)')
                            ->placeholder('/category/television')
                            ->maxLength(500)
                            ->visible(fn (Get $get) => $get('type') === 'products'),

                        Textarea::make('description')
                            ->label('Section Description')
                            ->rows(2)
                            ->visible(fn (Get $get) => $get('type') === 'categories'),
                    ]),

                    // IMAGE
                    Section::make('Image List')
                        ->description('1 image = full width banner. 2 images = side by side. On mobile every image is full width.')
                        ->visible(fn (Get $get) => $get('type') === 'image')
                        ->schema([
                            Repeater::make('images')
                                ->label('Selected Media')
                                ->schema([
                                    CuratorPicker::make('image_id')->label('Image')->required(),
                                    TextInput::make('url')->label('Link URL')->maxLength(500),
                                ])
                                ->addActionLabel('Add Image')
                                ->reorderable()
                                ->minItems(1)
                                ->maxItems(2)
                                ->defaultItems(1),
                        ]),

                    // PRODUCTS
                    Section::make('Product list')
                        ->visible(fn (Get $get) => $get('type') === 'products')
                        ->schema([
                            Repeater::make('product_ids')
                                ->hiddenLabel()
                                ->simple(
                                    Select::make('product_id')
                                        ->placeholder('Search product')
                                        ->searchable()
                                        ->required()
                                        ->distinct()
                                        ->getSearchResultsUsing(fn (string $search): array => Product::query()
                                            ->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('id', $search))
                                            ->limit(30)->pluck('name', 'id')->all())
                                        ->getOptionLabelUsing(fn ($value): ?string => Product::find($value)?->name)
                                )
                                ->addActionLabel('Add product')
                                ->reorderable()
                                ->defaultItems(0),
                        ]),

                    // CATEGORIES
                    Section::make('Category list')
                        ->visible(fn (Get $get) => $get('type') === 'categories')
                        ->schema([
                            Repeater::make('category_ids')
                                ->hiddenLabel()
                                ->simple(
                                    Select::make('category_id')
                                        ->placeholder('Search category')
                                        ->searchable()
                                        ->required()
                                        ->distinct()
                                        ->getSearchResultsUsing(fn (string $search): array => Category::query()
                                            ->where('name', 'like', "%{$search}%")
                                            ->limit(30)->pluck('name', 'id')->all())
                                        ->getOptionLabelUsing(fn ($value): ?string => Category::find($value)?->name)
                                )
                                ->addActionLabel('Add category')
                                ->reorderable()
                                ->defaultItems(0),
                        ]),
                ])->columnSpan(['lg' => 2]),

                Section::make('Publish')->schema([
                    Toggle::make('is_active')->label('Active')->default(true),
                    TextInput::make('priority')->label('Priority')->numeric()->default(0)->required()
                        ->helperText('Lower number shows first, below the slider.'),
                ])->columnSpan(['lg' => 1]),
            ])->columnSpanFull(),
        ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('priority')
            ->paginated([20, 50])
            ->columns([
                TextColumn::make('id')->label('ID')->sortable(),
                TextColumn::make('name')->label('Name')->placeholder('—')->searchable(),
                TextColumn::make('type')->label('Type')->formatStateUsing(fn (string $state) => self::TYPE_LABELS[$state] ?? $state),
                TextColumn::make('priority')->label('Priority')->sortable(),
                ToggleColumn::make('is_active')->label('Active'),
            ])
            ->recordActions([
                EditAction::make()->label('')->color('success')->tooltip('Edit'),
                DeleteAction::make()->label('')->tooltip('Delete'),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListHomeSections::route('/'),
            'create' => CreateHomeSection::route('/create'),
            'edit' => EditHomeSection::route('/{record}/edit'),
        ];
    }
}
