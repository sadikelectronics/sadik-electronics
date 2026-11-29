<?php

namespace App\Filament\Resources\Coupons\Schemas;

use App\Models\Category;
use App\Models\Product;
use Awcodes\Curator\Models\Media;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;

class CouponForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Coupon Information')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextInput::make('code')
                            ->label('Coupon Code')
                            ->placeholder('Coupon Code')
                            ->required()
                            ->maxLength(40)
                            ->unique(ignoreRecord: true)
                            ->dehydrateStateUsing(fn($state) => strtoupper(trim((string) $state)))
                            ->columnSpanFull(),

                        TextInput::make('amount')
                            ->label('Amount')
                            ->placeholder('Amount')
                            ->required()
                            ->numeric()
                            ->minValue(0.01)
                            ->maxValue(fn(Get $get) => $get('type') === 'percentage' ? 100 : null),

                        Select::make('type')
                            ->label('Discount Type')
                            ->options(['flat' => 'Flat', 'percentage' => 'Percentage'])
                            ->placeholder('Select')
                            ->required()
                            ->live(),

                        DateTimePicker::make('starts_at')
                            ->label('Start date')
                            ->placeholder('Select date')
                            ->native(false)
                            ->seconds(false)
                            ->displayFormat('d/m/Y h:i A')
                            ->required(),

                        DateTimePicker::make('ends_at')
                            ->label('End date')
                            ->placeholder('Select date')
                            ->native(false)
                            ->seconds(false)
                            ->displayFormat('d/m/Y h:i A')
                            ->after('starts_at')
                            ->required(),

                        // Search box: picking a product adds it to the table below, then clears itself.
                        Select::make('product_search')
                            ->label('Search Product')
                            ->placeholder('Search product')
                            ->searchable()
                            ->allowHtml()
                            ->live()
                            ->dehydrated(false)
                            ->getSearchResultsUsing(fn(string $search): array => Product::query()
                                ->where('name', 'like', '%' . $search . '%')
                                ->orderBy('name')
                                ->limit(30)
                                ->get()
                                ->mapWithKeys(fn(Product $p) => [$p->id => self::productLabel($p)])
                                ->all())
                            ->getOptionLabelUsing(fn($value): ?string => ($p = Product::find($value)) ? self::productLabel($p) : null)
                            ->afterStateUpdated(function ($state, Set $set, Get $get) {
                                if (!$state) {
                                    return;
                                }

                                $ids = array_map('intval', (array) ($get('product_ids') ?? []));

                                if (!in_array((int) $state, $ids, true)) {
                                    $ids[] = (int) $state;
                                }

                                $set('product_ids', array_values($ids));
                                $set('product_search', null);
                            }),

                        Select::make('category_ids')
                            ->label('Search Category')
                            ->placeholder('Search category')
                            ->multiple()
                            ->searchable()
                            ->options(fn() => Category::query()->orderBy('name')->pluck('name', 'id')->all()),

                        Hidden::make('product_ids')->default([]),
                    ]),

                View::make('filament.coupons.product-list')
                    ->columnSpanFull()
                    ->viewData(fn(Get $get): array => [
                        'rows' => Product::query()
                            ->whereIn('id', (array) ($get('product_ids') ?? []))
                            ->get()
                            ->map(fn(Product $p) => [
                                'id' => $p->id,
                                'name' => $p->name,
                                'thumb' => self::thumb($p),
                            ])
                            ->values()
                            ->all(),
                    ]),
            ]);
    }

    public static function thumb(Product $product): ?string
    {
        $id = collect($product->gallery ?? [])->first();
        $media = $id ? Media::find($id) : null;

        return $media?->url ?: ($product->image ?? null);
    }

    public static function productLabel(Product $product): string
    {
        $img = self::thumb($product);

        return '<div style="display:flex;align-items:center;gap:10px">'
            . ($img ? '<img src="' . e($img) . '" style="width:40px;height:40px;object-fit:contain;background:#fff;border-radius:4px">' : '')
            . '<span>' . e($product->name) . '</span></div>';
    }
}
