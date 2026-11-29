<?php

namespace App\Filament\Resources\EmiBanks\Tables;

use App\Models\EmiBank;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class EmiBanksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn(Builder $query) => $query->with(['plans', 'logo']))
            ->columns([
                ImageColumn::make('logo.url')->label('Logo')->height(32),
                TextColumn::make('name')->label('Bank')->weight('bold')->searchable()->sortable(),
                TextColumn::make('plans_summary')->label('Plans')->state(
                    fn(EmiBank $record) => $record->plans->map(
                        fn($p) => $p->months . 'm ' . ((float) $p->interest_percent == 0 ? '0%' : rtrim(rtrim((string) $p->interest_percent, '0'), '.') . '%')
                    )->implode('  ·  ') ?: 'No plans'
                ),
                IconColumn::make('is_active')->label('Active')->boolean(),
            ])
            ->defaultSort('name')
            ->recordActions([
                EditAction::make()->iconButton(),
                DeleteAction::make()->iconButton(),
            ]);
    }
}
