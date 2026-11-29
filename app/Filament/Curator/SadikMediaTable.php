<?php

namespace App\Filament\Curator;

use Awcodes\Curator\Resources\Media\Tables\MediaTable;
use Filament\Tables\Columns\Layout\View;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SadikMediaTable extends MediaTable
{
    public static function configure(Table $table): Table
    {
        return parent::configure($table)
            // no bulk actions, so no select-all checkbox
            ->toolbarActions([]);
    }

    public static function getDefaultGridTableColumns(): array
    {
        return [
            View::make('curator::components.tables.grid-column'),

            // hidden column, kept only so the search box can search by name
            TextColumn::make('name')
                ->extraAttributes(['style' => 'display: none;'])
                ->searchable(),
        ];
    }
}
