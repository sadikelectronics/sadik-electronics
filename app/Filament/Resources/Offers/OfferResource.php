<?php

namespace App\Filament\Resources\Offers;

use App\Filament\Concerns\HasRolePermissions;
use App\Filament\Resources\Offers\Pages\CreateOffer;
use App\Filament\Resources\Offers\Pages\EditOffer;
use App\Filament\Resources\Offers\Pages\ListOffers;
use App\Models\Offer;
use App\Models\Product;
use Awcodes\Curator\Components\Forms\CuratorPicker;
use Awcodes\Curator\Components\Tables\CuratorColumn;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ViewField;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class OfferResource extends Resource
{
    use HasRolePermissions;

    protected static ?string $model = Offer::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedGift;

    protected static string|UnitEnum|null $navigationGroup = 'Marketing';

    protected static ?string $navigationLabel = 'Offer';

    protected static ?string $modelLabel = 'Offer';

    protected static ?string $pluralModelLabel = 'Offers';

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(['default' => 1, 'lg' => 3])->schema([

                Section::make('Create Offer')
                    ->columnSpan(['lg' => 2])
                    ->schema([
                        TextInput::make('name')
                            ->label('Offer name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (?string $state, Get $get, Set $set) {
                                if (blank($get('slug')) && filled($state)) {
                                    $set('slug', Str::slug($state));
                                }
                            }),

                        TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),

                        TextInput::make('sort')
                            ->label('Sorting Order')
                            ->numeric()
                            ->default(0),

                        TextInput::make('seo_title')
                            ->label('SEO Title')
                            ->placeholder('SEO Title')
                            ->maxLength(255),

                        Textarea::make('seo_description')
                            ->label('SEO Description')
                            ->placeholder('SEO Description')
                            ->rows(4),

                        Textarea::make('description')
                            ->label('Description')
                            ->rows(3),

                        Select::make('product_picker')
                            ->label('Search Product')
                            ->placeholder('Search product')
                            ->searchable()
                            ->dehydrated(false)
                            ->live()
                            ->getSearchResultsUsing(fn (string $search): array => Product::query()
                                ->where('name', 'like', "%{$search}%")
                                ->limit(20)
                                ->pluck('name', 'id')
                                ->all())
                            ->getOptionLabelUsing(fn ($value) => Product::find($value)?->name)
                            ->afterStateUpdated(function ($state, Get $get, Set $set) {
                                if (! $state) {
                                    return;
                                }

                                $ids = array_map('intval', $get('product_ids') ?? []);

                                if (! in_array((int) $state, $ids, true)) {
                                    $ids[] = (int) $state;
                                }

                                $set('product_ids', $ids);
                                $set('product_picker', null);
                            }),

                        ViewField::make('product_ids')
                            ->hiddenLabel()
                            ->default([])
                            ->view('filament.offers.product-list'),
                    ]),

                Group::make([
                    Section::make('Publish')->schema([
                        Radio::make('status')
                            ->label('Status')
                            ->options(['inactive' => 'Inactive', 'active' => 'Active'])
                            ->default('active')
                            ->inline()
                            ->required(),

                        Radio::make('show_timer')
                            ->label('Show timer')
                            ->boolean(trueLabel: 'Yes', falseLabel: 'No')
                            ->default(false)
                            ->inline()
                            ->required(),

                        DateTimePicker::make('starts_at')
                            ->label('Start date')
                            ->native(false)
                            ->seconds(false)
                            ->displayFormat('d/m/Y h:i A')
                            ->required(),

                        DateTimePicker::make('ends_at')
                            ->label('End date')
                            ->native(false)
                            ->seconds(false)
                            ->displayFormat('d/m/Y h:i A')
                            ->after('starts_at')
                            ->required(),
                    ]),

                    Section::make('Offer Image')->schema([
                        CuratorPicker::make('image_id')->hiddenLabel()->label('Offer Image'),
                    ]),

                    Section::make('Offer Banner')->schema([
                        CuratorPicker::make('banner_id')->hiddenLabel()->label('Offer Banner'),
                    ]),
                ])->columnSpan(['lg' => 1]),
            ])->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->heading('Offer List')
            ->defaultSort('id', 'desc')
            ->paginated([20, 50, 100])
            ->defaultPaginationPageOption(20)
            ->columns([
                CuratorColumn::make('image')->label('Thumbnail')->size(70),
                TextColumn::make('name')->label('Offer Name')->wrap()->searchable(),
                TextColumn::make('sort')->label('Sort'),
                TextColumn::make('status')->label('Status')->formatStateUsing(fn (string $state) => ucfirst($state)),
                TextColumn::make('starts_at')->label('Start Date')->dateTime('d/m/Y h:i A'),
                TextColumn::make('ends_at')->label('End Date')->dateTime('d/m/Y h:i A'),
                TextColumn::make('description')->label('About')->limit(30),
            ])
            ->recordActions([
                EditAction::make()->label('')->color('success')->tooltip('Edit'),
                DeleteAction::make()->label('')->tooltip('Delete'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOffers::route('/'),
            'create' => CreateOffer::route('/create'),
            'edit' => EditOffer::route('/{record}/edit'),
        ];
    }
}
