<?php

namespace App\Filament\Resources\Categories\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('logo.url')
                    ->label('Logo')
                    ->getStateUsing(fn ($record) => filled($record->logo?->url) ? url($record->logo->url) : null)
                    ->square()
                    ->imageSize(32),

                TextColumn::make('name')
                    ->searchable(),

                TextColumn::make('slug')
                    ->searchable(),
            ])
            ->recordUrl(null)
            ->recordAction(null)
            ->actionsColumnLabel('Actions')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
