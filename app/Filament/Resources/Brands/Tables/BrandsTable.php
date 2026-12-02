<?php

namespace App\Filament\Resources\Brands\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class BrandsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Brand name')
                    ->searchable(),

                ImageColumn::make('logo.url')
                    ->label('Logo')
                    ->getStateUsing(fn ($record) => filled($record->logo?->url) ? url($record->logo->url) : null)
                    ->square()
                    ->imageSize(32),

                ToggleColumn::make('is_active')
                    ->label('ON/OFF'),
            ])
            ->defaultSort('priority')
            ->recordUrl(null)
            ->recordAction(null)
            ->actionsColumnLabel('Actions')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
