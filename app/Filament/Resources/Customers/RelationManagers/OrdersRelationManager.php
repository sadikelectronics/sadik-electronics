<?php

namespace App\Filament\Resources\Customers\RelationManagers;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use Filament\Actions\Action;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class OrdersRelationManager extends RelationManager
{
    protected static string $relationship = 'orders';

    protected static ?string $title = 'Order list';

    public function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query
                ->with('payments')
                ->withSum('items', 'quantity'))
            ->columns([
                TextColumn::make('code')
                    ->label('ID')
                    ->weight('bold'),

                TextColumn::make('created_at')
                    ->label('Ordered at')
                    ->dateTime('d/m/Y h:i A'),

                TextColumn::make('coupon_code')
                    ->label('Coupon Code')
                    ->placeholder('None'),

                TextColumn::make('payment_type')
                    ->label('Payment Type')
                    ->state(fn (Order $record) => $record->payments
                        ->map(fn ($payment) => $payment->method?->getLabel())
                        ->filter()
                        ->unique()
                        ->implode(', ') ?: 'Cash on delivery'),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge(),

                TextColumn::make('items_sum_quantity')
                    ->label('QTY')
                    ->default(0),

                TextColumn::make('total')
                    ->label('Total')
                    ->formatStateUsing(fn ($state) => '৳'.number_format((float) $state)),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordUrl(null)
            ->recordAction(null)
            ->actionsColumnLabel('Actions')
            ->recordActions([
                Action::make('view')
                    ->label('View')
                    ->iconButton()
                    ->icon(Heroicon::OutlinedEye)
                    ->tooltip('View order')
                    ->url(fn (Order $record) => OrderResource::getUrl('view', ['record' => $record])),
            ]);
    }
}
