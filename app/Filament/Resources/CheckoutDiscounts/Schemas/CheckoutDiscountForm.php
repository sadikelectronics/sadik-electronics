<?php

namespace App\Filament\Resources\CheckoutDiscounts\Schemas;

use App\Filament\Resources\Coupons\Schemas\CouponForm;
use App\Models\Category;
use App\Models\Product;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;

class CheckoutDiscountForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Checkout Discount Information')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->label('Title')
                            ->placeholder('e.g. Samsung TV Eid offer')
                            ->required()
                            ->maxLength(120)
                            ->columnSpanFull(),

                        TextInput::make('amount')
                            ->label('Amount')
                            ->placeholder('Amount')
                            ->required()
                            ->numeric()
                            ->minValue(0.01)
                            ->maxValue(fn (Get $get) => $get('type') === 'percentage' ? 100 : null),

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

                        Select::make('product_search')
                            ->label('Search Product')
                            ->placeholder('Search product')
                            ->searchable()
                            ->allowHtml()
                            ->live()
                            ->dehydrated(false)
                            ->getSearchResultsUsing(fn (string $search): array => Product::query()
                                ->where('name', 'like', '%'.$search.'%')
                                ->orderBy('name')
                                ->limit(30)
                                ->get()
                                ->mapWithKeys(fn (Product $p) => [$p->id => CouponForm::productLabel($p)])
                                ->all())
                            ->getOptionLabelUsing(fn ($value): ?string => ($p = Product::find($value)) ? CouponForm::productLabel($p) : null)
                            ->afterStateUpdated(function ($state, Set $set, Get $get) {
                                if (! $state) {
                                    return;
                                }

                                $ids = array_map('intval', (array) ($get('product_ids') ?? []));

                                if (! in_array((int) $state, $ids, true)) {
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
                            ->options(fn () => Category::query()->orderBy('name')->pluck('name', 'id')->all()),

                        Hidden::make('product_ids')->default([]),
                    ]),

                View::make('filament.coupons.product-list')
                    ->columnSpanFull()
                    ->viewData(fn (Get $get): array => [
                        'rows' => Product::query()
                            ->whereIn('id', (array) ($get('product_ids') ?? []))
                            ->get()
                            ->map(fn (Product $p) => [
                                'id' => $p->id,
                                'name' => $p->name,
                                'thumb' => CouponForm::thumb($p),
                            ])
                            ->values()
                            ->all(),
                    ]),
            ]);
    }
}
