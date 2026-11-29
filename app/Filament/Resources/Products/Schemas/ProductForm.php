<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\Category;
use App\Models\DeliveryType;
use App\Models\InstallationOption;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\SpecificationTemplate;
use App\Models\ProductAttributeValue;
use App\Models\ProductVariation;
use Awcodes\Curator\Components\Forms\CuratorPicker;
use Filament\Actions\Action;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Repeater\TableColumn;
use Filament\Support\Icons\Heroicon;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use App\Models\ProductHistory;
use Filament\Schemas\Components\View;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(['default' => 1, 'lg' => 3])
                    ->columnSpanFull()
                    ->schema([

                        // Left: main form
                        Group::make()
                            ->columnSpan(['lg' => 2])
                            ->schema([
                                Section::make('Basic')
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('name')
                                            ->label('Product name')
                                            ->required()
                                            ->maxLength(255)
                                            ->columnSpanFull()
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(function (Set $set, ?string $state, string $operation) {
                                                // Make the slug from the name only when adding a new product.
                                                // When editing, the slug stays as it is (the address of the product page must not change by accident).
                                                if ($operation === 'create') {
                                                    $set('slug', Str::slug($state ?? ''));
                                                }
                                            }),

                                        TextInput::make('slug')
                                            ->required()
                                            ->maxLength(255)
                                            ->unique(ignoreRecord: true)
                                            ->columnSpanFull(),

                                        Select::make('brand_id')
                                            ->label('Brand name')
                                            ->relationship('brand', 'name')
                                            ->searchable()
                                            ->preload()
                                            ->required(),

                                        TextInput::make('youtube_url')
                                            ->label('Youtube video URL')
                                            ->url()
                                            ->maxLength(255),
                                    ]),

                                Section::make('Add breadcrumb')
                                    ->schema([
                                        Select::make('breadcrumb_category')
                                            ->hiddenLabel()
                                            ->placeholder('Select Category')
                                            ->searchable()
                                            ->options(function () {
                                                $all = Category::orderBy('name')->get(['id', 'name', 'parent_id']);
                                                $byId = $all->keyBy('id');

                                                return $all->mapWithKeys(fn($c) => [
                                                    $c->id => ($c->parent_id && $byId->has($c->parent_id)
                                                        ? $byId[$c->parent_id]->name . ' › '
                                                        : '') . $c->name,
                                                ])->all();
                                            })
                                            ->dehydrated(false)
                                            ->live()
                                            ->afterStateUpdated(function ($state, Get $get, Set $set) {
                                                if (blank($state)) {
                                                    return;
                                                }

                                                $category = Category::find($state);

                                                if ($category) {
                                                    $rows = $get('breadcrumbs') ?? [];
                                                    $url = '/category/' . $category->slug;

                                                    $exists = collect($rows)->contains(fn($row) => ($row['url'] ?? null) === $url);

                                                    if (!$exists) {
                                                        $rows[(string) Str::uuid()] = [
                                                            'label' => $category->name,
                                                            'url' => $url,
                                                        ];
                                                        $set('breadcrumbs', $rows);
                                                    }
                                                }

                                                $set('breadcrumb_category', null);
                                            }),

                                        Repeater::make('breadcrumbs')
                                            ->hiddenLabel()
                                            ->table([
                                                TableColumn::make('Label')->hiddenHeaderLabel(),
                                                TableColumn::make('Url')->hiddenHeaderLabel(),
                                            ])
                                            ->compact()
                                            ->reorderable(false)
                                            ->defaultItems(0)
                                            ->addActionLabel('Add custom breadcrumb')
                                            ->deleteAction(fn(Action $action) => $action
                                                ->icon(Heroicon::OutlinedMinus)
                                                ->color('danger'))
                                            ->schema([
                                                TextInput::make('label')->required()->placeholder('Name'),
                                                TextInput::make('url')->placeholder('/category/...'),
                                            ]),
                                    ]),

                                Section::make('Product data')
                                    ->schema([
                                        Select::make('product_type')
                                            ->label('Product type')
                                            ->options([
                                                'simple' => 'Simple Product',
                                                'variable' => 'Variable Product',
                                            ])
                                            ->default('simple')
                                            ->required()
                                            ->live()
                                            ->selectablePlaceholder(false),

                                        // Simple product
                                        Tabs::make('Product data tabs')
                                            ->vertical()
                                            ->visible(fn(Get $get) => $get('product_type') === 'simple')
                                            ->tabs([
                                                Tab::make('General')
                                                    ->schema([
                                                        TextInput::make('regular_price')
                                                            ->required()
                                                            ->numeric()
                                                            ->minValue(0)
                                                            ->prefix('Tk'),

                                                        TextInput::make('sale_price')
                                                            ->numeric()
                                                            ->minValue(0)
                                                            ->lt('regular_price')
                                                            ->prefix('Tk')
                                                            ->helperText('Leave empty if there is no offer. It must be lower than the regular price.'),
                                                    ]),

                                                Tab::make('Inventory')
                                                    ->schema([
                                                        TextInput::make('sku')
                                                            ->label('SKU')
                                                            ->maxLength(255)
                                                            ->unique(ignoreRecord: true),

                                                        Select::make('stock_status')
                                                            ->options([
                                                                'in_stock' => 'In Stock',
                                                                'out_of_stock' => 'Out of Stock',
                                                            ])
                                                            ->default('in_stock')
                                                            ->required()
                                                            ->selectablePlaceholder(false),

                                                        TextInput::make('stock_count')
                                                            ->numeric()
                                                            ->integer()
                                                            ->minValue(0)
                                                            ->default(0)
                                                            ->required(),
                                                    ]),
                                            ]),

                                        // Variable product
                                        Tabs::make('Variable product tabs')
                                            ->visible(fn(Get $get) => $get('product_type') === 'variable')
                                            ->tabs([
                                                Tab::make('Attributes')
                                                    ->schema([
                                                        Repeater::make('attribute_terms')
                                                            ->hiddenLabel()
                                                            ->addActionLabel('Add attribute')
                                                            ->defaultItems(0)
                                                            ->reorderable(false)
                                                            ->itemLabel(fn(array $state): ?string => filled($state['attribute_id'] ?? null)
                                                                ? ProductAttribute::find($state['attribute_id'])?->name
                                                                : 'New attribute')
                                                            ->schema([
                                                                Select::make('attribute_id')
                                                                    ->label('Attribute')
                                                                    ->required()
                                                                    ->live()
                                                                    ->afterStateUpdated(fn(Set $set) => $set('term_ids', []))
                                                                    ->options(function (Get $get) {
                                                                        $current = $get('attribute_id');
                                                                        $used = collect($get('attribute_terms', isAbsolute: true) ?? [])
                                                                            ->pluck('attribute_id')
                                                                            ->filter()
                                                                            ->reject(fn($id) => (string) $id === (string) $current);

                                                                        return ProductAttribute::whereNotIn('id', $used)->orderBy('name')->pluck('name', 'id');
                                                                    }),

                                                                Select::make('term_ids')
                                                                    ->label('Values')
                                                                    ->multiple()
                                                                    ->searchable()
                                                                    ->required()
                                                                    ->live()
                                                                    ->options(fn(Get $get) => ProductAttributeValue::where('product_attribute_id', $get('attribute_id'))
                                                                        ->orderBy('id')
                                                                        ->pluck('name', 'id'))
                                                                    ->hintActions([
                                                                        Action::make('selectAll')
                                                                            ->label('Select All')
                                                                            ->action(function (Get $get, Set $set) {
                                                                                $set('term_ids', ProductAttributeValue::where('product_attribute_id', $get('attribute_id'))
                                                                                    ->orderBy('id')->pluck('id')->map(fn($id) => (string) $id)->all());
                                                                            }),
                                                                        Action::make('clearAll')
                                                                            ->label('Clear')
                                                                            ->color('gray')
                                                                            ->action(fn(Set $set) => $set('term_ids', [])),
                                                                    ]),
                                                            ]),
                                                    ]),

                                                Tab::make('Variations')
                                                    ->schema([
                                                        Actions::make([
                                                            Action::make('generateVariations')
                                                                ->label('Generate variations')
                                                                ->action(function (Get $get, Set $set, \Livewire\Component $livewire) {
                                                                    $rows = $get('attribute_terms', isAbsolute: true) ?: data_get($livewire, 'data.attribute_terms', []);

                                                                    $groups = collect($rows ?? [])
                                                                        ->map(fn($row) => collect($row['term_ids'] ?? [])->map(fn($id) => (int) $id)->all())
                                                                        ->filter()
                                                                        ->values()
                                                                        ->all();

                                                                    if (empty($groups)) {
                                                                        Notification::make()->title('Add attributes and values first')->warning()->send();

                                                                        return;
                                                                    }

                                                                    $combos = [[]];
                                                                    foreach ($groups as $terms) {
                                                                        $next = [];
                                                                        foreach ($combos as $combo) {
                                                                            foreach ($terms as $term) {
                                                                                $next[] = [...$combo, $term];
                                                                            }
                                                                        }
                                                                        $combos = $next;
                                                                    }

                                                                    $names = ProductAttributeValue::whereIn('id', collect($combos)->flatten()->unique())->pluck('name', 'id');
                                                                    $variations = data_get($livewire, 'data.variations') ?? [];

                                                                    $existing = collect($variations)
                                                                        ->map(fn($v) => collect($v['term_ids'] ?? [])->map(fn($i) => (int) $i)->sort()->values()->implode('-'))
                                                                        ->all();

                                                                    $added = 0;
                                                                    foreach ($combos as $combo) {
                                                                        $key = collect($combo)->sort()->values()->implode('-');
                                                                        if (in_array($key, $existing, true)) {
                                                                            continue;
                                                                        }

                                                                        $variations[(string) Str::uuid()] = [
                                                                            'label' => collect($combo)->map(fn($id) => $names[$id] ?? '')->implode(' / '),
                                                                            'term_ids' => $combo,
                                                                            'stock_status' => 'in_stock',
                                                                            'stock_count' => 0,
                                                                            'is_default' => false,
                                                                        ];
                                                                        $added++;
                                                                    }

                                                                    $formData = $livewire->data;
                                                                    $formData['variations'] = $variations;
                                                                    $livewire->data = $formData;

                                                                    Notification::make()->title($added . ' variation(s) added. Save the product to keep them.')->success()->send();
                                                                }),
                                                        ]),

                                                        Repeater::make('variations')
                                                            ->relationship('variations')
                                                            ->hiddenLabel()
                                                            ->addActionLabel('Add new variant')
                                                            ->defaultItems(0)
                                                            ->reorderable(false)
                                                            ->itemLabel(fn(array $state): string => (filled($state['id'] ?? null) ? '#' . $state['id'] . '  |  ' : '')
                                                                . ($state['label'] ?? 'New variant'))
                                                            ->schema([
                                                                Hidden::make('term_ids'),

                                                                Grid::make(['default' => 1, 'md' => 4])
                                                                    ->schema([
                                                                        TextInput::make('regular_price')
                                                                            ->required()
                                                                            ->numeric()
                                                                            ->minValue(0)
                                                                            ->prefix('Tk'),

                                                                        TextInput::make('sale_price')
                                                                            ->numeric()
                                                                            ->minValue(0)
                                                                            ->maxValue(fn(Get $get) => filled($get('regular_price')) ? (float) $get('regular_price') - 0.01 : null)
                                                                            ->prefix('Tk'),

                                                                        Select::make('stock_status')
                                                                            ->label('Stock status')
                                                                            ->options([
                                                                                'in_stock' => 'In Stock',
                                                                                'out_of_stock' => 'Out of Stock',
                                                                            ])
                                                                            ->default('in_stock')
                                                                            ->required()
                                                                            ->selectablePlaceholder(false),

                                                                        Toggle::make('is_default')
                                                                            ->label('Default variation')
                                                                            ->inline(false),
                                                                    ]),

                                                                Section::make('More details')
                                                                    ->collapsible()
                                                                    ->collapsed()
                                                                    ->compact()
                                                                    ->columns(2)
                                                                    ->schema([
                                                                        TextInput::make('label')
                                                                            ->label('Variation name')
                                                                            ->required()
                                                                            ->maxLength(255),

                                                                        TextInput::make('sku')
                                                                            ->label('SKU')
                                                                            ->maxLength(255)
                                                                            ->unique(ProductVariation::class, 'sku', ignoreRecord: true),

                                                                        TextInput::make('stock_count')
                                                                            ->label('Stock')
                                                                            ->numeric()
                                                                            ->integer()
                                                                            ->minValue(0)
                                                                            ->default(0)
                                                                            ->required(),

                                                                        CuratorPicker::make('image_id')
                                                                            ->label('Variation image')
                                                                            ->extraAttributes(['class' => 'variation-image-picker'])
                                                                            ->columnSpanFull(),

                                                                        TextInput::make('color_name')
                                                                            ->label('Color name'),

                                                                        ColorPicker::make('color_code')
                                                                            ->label('Color code'),
                                                                    ]),
                                                            ]),
                                                    ]),
                                            ]),
                                    ]),

                                Section::make('Specification')
                                    ->description('Pick a template, then fill in the values. Empty rows are hidden on the product page.')
                                    ->schema([
                                        Select::make('specification_template_id')
                                            ->label('Specification template')
                                            ->options(fn() => SpecificationTemplate::orderBy('name')->pluck('name', 'id'))
                                            ->placeholder('No specification')
                                            ->searchable()
                                            ->live()
                                            ->afterStateUpdated(function ($state, Get $get, Set $set) {
                                                // Keep values already typed when the same group + field exists in the new template.
                                                $old = [];
                                                $oldExtras = [];
                                                foreach (($get('specifications') ?? []) as $g) {
                                                    $oldExtras[$g['group'] ?? ''] = $g['extras'] ?? [];
                                                    foreach (($g['rows'] ?? []) as $r) {
                                                        $old[($g['group'] ?? '') . '|' . ($r['label'] ?? '')] = $r['value'] ?? null;
                                                    }
                                                }

                                                $template = filled($state) ? SpecificationTemplate::find($state) : null;
                                                $new = [];

                                                foreach (($template?->groups ?? []) as $group) {
                                                    $rows = [];
                                                    foreach (($group['fields'] ?? []) as $field) {
                                                        $rows[(string) Str::uuid()] = [
                                                            'label' => $field['label'],
                                                            'value' => $old[$group['name'] . '|' . $field['label']] ?? null,
                                                        ];
                                                    }
                                                    $new[(string) Str::uuid()] = [
                                                        'group' => $group['name'],
                                                        'rows' => $rows,
                                                        'extras' => $oldExtras[$group['name']] ?? [],
                                                    ];
                                                }

                                                $set('specifications', $new);
                                            }),

                                        Repeater::make('specifications')
                                            ->hiddenLabel()
                                            ->visible(fn(Get $get) => filled($get('specification_template_id')))
                                            ->addable(false)
                                            ->deletable()
                                            ->reorderable(false)
                                            ->collapsible()
                                            ->itemLabel(fn(array $state): ?string => $state['group'] ?? null)
                                            ->schema([
                                                Hidden::make('group'),

                                                Repeater::make('rows')
                                                    ->hiddenLabel()
                                                    ->addable(false)
                                                    ->deletable()
                                                    ->reorderable(false)
                                                    ->schema([
                                                        Hidden::make('label'),

                                                        Textarea::make('value')
                                                            ->label(fn(Get $get) => $get('label'))
                                                            ->rows(2)
                                                            ->autosize(),
                                                    ]),

                                                // Extra rows for this product only (not in the template)
                                                Repeater::make('extras')
                                                    ->label('Extra rows')
                                                    ->addActionLabel('Add extra row')
                                                    ->defaultItems(0)
                                                    ->reorderable(false)
                                                    ->deletable()
                                                    ->schema([
                                                        Grid::make(['default' => 1, 'md' => 3])
                                                            ->schema([
                                                                TextInput::make('label')
                                                                    ->label('Field name')
                                                                    ->required()
                                                                    ->maxLength(255),

                                                                Textarea::make('value')
                                                                    ->label('Value')
                                                                    ->rows(2)
                                                                    ->autosize()
                                                                    ->columnSpan(['md' => 2]),
                                                            ]),
                                                    ]),
                                            ]),
                                    ]),

                                // Delivery and installation charges (simple and variable products)
                                Section::make('Delivery & installation charges')
                                    ->description('Tick the options that apply to this product and set the charge. Unticked options are not available for this product.')
                                    ->schema([
                                        Tabs::make('Charge tabs')
                                            ->tabs([
                                                Tab::make('Delivery Charge')
                                                    ->schema(self::chargeFields(
                                                        'delivery_charges',
                                                        DeliveryType::orderBy('id')->get(),
                                                        'Delivery Charge',
                                                    )),

                                                Tab::make('Installation Charge')
                                                    ->schema(self::chargeFields(
                                                        'installation_charges',
                                                        InstallationOption::orderBy('id')->get(),
                                                        'Installation Charge',
                                                    )),
                                            ]),
                                    ]),


                                    
                                Section::make('Description')
                                    ->schema([
                                        RichEditor::make('description')
                                            ->hiddenLabel(),
                                    ]),

                                Section::make('Product description for SEO')
                                    ->schema([
                                        TextInput::make('seo_title')
                                            ->label('SEO title')
                                            ->maxLength(255),

                                        Textarea::make('seo_description')
                                            ->label('SEO description')
                                            ->rows(4),
                                    ]),

                                Section::make('Warranty description')
                                    ->schema([
                                        RichEditor::make('warranty_description')
                                            ->hiddenLabel(),
                                    ]),
                            ]),

                        // Right: publish, categories, gallery, frequently bought together
                        Group::make()
                            ->columnSpan(['lg' => 1])
                            ->schema([
                                Section::make('Publish')
                                    ->schema([
                                        Radio::make('status')
                                            ->label('Product status')
                                            ->options([
                                                'draft' => 'Draft',
                                                'published' => 'Publish',
                                            ])
                                            ->default('draft')
                                            ->inline()
                                            ->required(),
                                    ]),

                                Section::make('Product history')
                                    ->description('Last 3 changes')
                                    ->hidden(fn(string $operation) => $operation === 'create')
                                    ->schema([
                                        View::make('filament.products.history')
                                            ->viewData(fn(?Product $record) => ['rows' => ProductHistory::timeline($record)]),
                                    ]),

                                Section::make('Product categories')
                                    ->schema([
                                        CheckboxList::make('categories')
                                            ->hiddenLabel()
                                            ->relationship(
                                                'categories',
                                                'name',
                                                fn(Builder $query) => $query->orderByRaw('COALESCE(parent_id, id), parent_id IS NOT NULL, name'),
                                            )
                                            ->getOptionLabelFromRecordUsing(fn(Category $record) => ($record->parent_id ? '— ' : '') . $record->name)
                                            ->columns(1)
                                            ->required(),
                                    ]),

                                Section::make('Product gallery')
                                    ->description('First photo is the main image. Drag to reorder.')
                                    ->schema([
                                        CuratorPicker::make('gallery')
                                            ->hiddenLabel()
                                            ->multiple(),
                                    ]),

                                Section::make('Frequently bought together')
                                    ->description('Pick up to 5 products. If you pick fewer, the rest are filled automatically.')
                                    ->schema([
                                        Select::make('frequent_product_ids')
                                            ->hiddenLabel()
                                            ->multiple()
                                            ->searchable()
                                            ->maxItems(5)
                                            ->getSearchResultsUsing(fn(string $search): array => Product::query()
                                                ->where('name', 'like', "%{$search}%")
                                                ->limit(30)
                                                ->pluck('name', 'id')
                                                ->all())
                                            ->getOptionLabelsUsing(fn(array $values): array => Product::query()
                                                ->whereIn('id', $values)
                                                ->pluck('name', 'id')
                                                ->all()),
                                    ]),
                            ]),
                    ]),
            ]);
    }

    /**
     * One checkbox + charge input per delivery type / installation option.
     * Saved as JSON like {"3": {"enabled": true, "charge": "250"}}.
     */
    protected static function chargeFields(string $field, $items, string $placeholder): array
    {
        $fields = [];

        foreach ($items as $item) {
            $fields[] = Checkbox::make("{$field}.{$item->id}.enabled")
                ->label($item->name)
                ->default(false)
                ->live();

            $fields[] = TextInput::make("{$field}.{$item->id}.charge")
                ->hiddenLabel()
                ->placeholder($placeholder)
                ->numeric()
                ->minValue(0)
                ->prefix('Tk')
                ->required(fn(Get $get) => (bool) $get("{$field}.{$item->id}.enabled"));
        }

        return $fields;
    }
}
