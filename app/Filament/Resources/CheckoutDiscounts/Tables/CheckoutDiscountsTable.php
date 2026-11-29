<?php

namespace App\Filament\Resources\CheckoutDiscounts\Tables;

use App\Models\CheckoutDiscount;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CheckoutDiscountsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('ID')->formatStateUsing(fn($state) => '#' . $state)->sortable(),
                TextColumn::make('title')->label('Title')->searchable()->weight('bold'),
                TextColumn::make('type')->label('Type')->formatStateUsing(fn($state) => $state === 'percentage' ? 'Percentage' : 'Flat'),
                TextColumn::make('amount')->label('Amount')->formatStateUsing(
                    fn($state, CheckoutDiscount $record) => $record->type === 'percentage' ? rtrim(rtrim((string) $state, '0'), '.') . '%' : '৳' . number_format((float) $state)
                ),
                TextColumn::make('products')->label('Products')->state(function (CheckoutDiscount $record) {
                    $p = implode(', ', (array) $record->product_ids);
                    $c = count((array) $record->category_ids);

                    return trim($p . ($c ? ($p ? ' · ' : '') . $c . ' categories' : '')) ?: 'None';
                }),
                TextColumn::make('starts_at')->label('Start Date')->dateTime('d/m/Y h:i A')->sortable(),
                TextColumn::make('ends_at')->label('End Date')->dateTime('d/m/Y h:i A')->sortable(),
            ])
            ->defaultSort('id', 'desc')
            ->recordActions([
                EditAction::make()->iconButton(),
                DeleteAction::make()->iconButton(),
            ]);
    }
}
