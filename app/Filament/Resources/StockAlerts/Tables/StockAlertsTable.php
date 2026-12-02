<?php

namespace App\Filament\Resources\StockAlerts\Tables;

use App\Filament\Resources\StockAlerts\StockAlertResource;
use App\Models\StockAlert;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Facades\Filament;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class StockAlertsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['product', 'variation']))
            ->recordUrl(null)
            ->columns([
                TextColumn::make('created_at')->label('Requested')->dateTime('d/m/Y h:i A')->timezone('Asia/Dhaka')->sortable(),
                TextColumn::make('product.name')->label('Product')->wrap()->limit(60)->searchable(),
                TextColumn::make('variation_label')->label('Option')->state(
                    fn (StockAlert $r) => $r->variation?->label ?: ($r->variation?->color_name ?: '—')
                ),
                TextColumn::make('contact')->label('Mobile')->copyable()->searchable()->weight('bold'),
                TextColumn::make('stock_now')->label('Stock now')->badge()
                    ->state(function (StockAlert $r) {
                        $source = $r->variation ?? $r->product;

                        return str_contains(strtolower((string) $source?->stock_status), 'out') ? 'Still out of stock' : 'Back in stock';
                    })
                    ->color(fn (string $state) => $state === 'Back in stock' ? 'success' : 'danger'),
                IconColumn::make('notified')->label('Notified')->boolean()->state(fn (StockAlert $r) => $r->notified_at !== null),
            ])
            ->defaultSort('created_at', 'desc')
            ->groups([
                Group::make('product.name')->label('Product'),
            ])
            ->filters([
                TernaryFilter::make('notified')->label('Notified')->nullable()->attribute('notified_at')
                    ->trueLabel('Notified')->falseLabel('Still waiting'),
                SelectFilter::make('product_id')->label('Product')->relationship('product', 'name')->searchable()->preload(),
            ])
            ->recordActions([
                Action::make('toggleNotified')
                    ->label(fn (StockAlert $r) => $r->notified_at ? 'Undo' : 'Mark notified')
                    ->color(fn (StockAlert $r) => $r->notified_at ? 'gray' : 'success')
                    ->visible(fn (StockAlert $r) => StockAlertResource::canEdit($r))
                    ->action(fn (StockAlert $r) => $r->update(['notified_at' => $r->notified_at ? null : now()])),
                DeleteAction::make()->iconButton(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('markNotified')
                        ->label('Mark as notified')
                        ->color('success')
                        ->visible(fn () => Filament::auth()->user()?->hasPermission('stock-alerts', 'edit') ?? false)
                        ->action(fn (Collection $records) => $records->each->update(['notified_at' => now()]))
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
