<?php

namespace App\Filament\Resources\Products\Pages;

use App\Exports\ProductsCsv;
use App\Filament\Resources\Products\ProductResource;
use App\Models\Brand;
use App\Models\Category;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListProducts extends ListRecords
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportProducts')
                ->label('Export CSV')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('gray')
                ->visible(fn () => Filament::auth()->user()?->hasPermission('products', 'view') ?? false)
                ->modalHeading('Export products')
                ->modalDescription('Variable products get one row per variation.')
                ->modalSubmitActionLabel('Download CSV')
                ->schema([
                    Select::make('status')
                        ->label('Status')
                        ->options(['all' => 'All products', 'published' => 'Published only', 'draft' => 'Draft only'])
                        ->default('all')
                        ->required()
                        ->native(false),

                    Select::make('brand')
                        ->label('Brand')
                        ->placeholder('All brands')
                        ->searchable()
                        ->options(fn () => Brand::query()->orderBy('name')->pluck('name', 'id')->all()),

                    Select::make('category')
                        ->label('Category')
                        ->placeholder('All categories')
                        ->searchable()
                        ->options(fn () => Category::query()->orderBy('name')->pluck('name', 'id')->all()),

                    Select::make('stock')
                        ->label('Stock')
                        ->placeholder('All stock')
                        ->native(false)
                        ->options(['in' => 'In stock', 'out' => 'Out of stock']),
                ])
                ->action(fn (array $data) => ProductsCsv::download($data)),

            CreateAction::make(),
        ];
    }
}
