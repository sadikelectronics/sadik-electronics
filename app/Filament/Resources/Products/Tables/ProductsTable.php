<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image.url')
                    ->label('Image')
                    ->getStateUsing(fn($record) => filled($record->mainImage()?->url) ? url($record->mainImage()->url) : null)
                    ->square()
                    ->imageSize(48),

                TextColumn::make('name')
                    ->label('Title')
                    ->wrap()
                    ->limit(40),

                TextColumn::make('product_type')
                    ->label('Product type')
                    ->badge()
                    ->color('gray')
                    ->formatStateUsing(fn($state) => $state === 'variable' ? 'Variable Product' : 'Simple Product'),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn($state) => $state === 'published' ? 'success' : 'gray')
                    ->formatStateUsing(fn($state) => $state === 'published' ? 'Published' : 'Draft'),

                TextColumn::make('created_at')
                    ->label('Created at')
                    ->dateTime('Y/m/d'),
            ])
            ->filters([
                Filter::make('title')
                    ->schema([
                        TextInput::make('title')
                            ->label('Product title')
                            ->placeholder('Type at least 3 letters')
                            ->live(debounce: 600),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        $title = trim((string) ($data['title'] ?? ''));

                        return mb_strlen($title) >= 3
                            ? $query->where('name', 'like', '%' . $title . '%')
                            : $query;
                    })
                    ->indicateUsing(function (array $data): ?string {
                        $title = trim((string) ($data['title'] ?? ''));

                        return mb_strlen($title) >= 3 ? 'Title: ' . $title : null;
                    }),

                SelectFilter::make('category')
                    ->relationship('categories', 'name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('brand')
                    ->relationship('brand', 'name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                    ]),
            ], layout: FiltersLayout::AboveContent)
            ->filtersFormColumns(4)
            ->deferFilters(false)
            ->defaultSort('id', 'desc')
            ->recordUrl(null)
            ->recordAction(null)
            ->actionsColumnLabel('Actions')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
