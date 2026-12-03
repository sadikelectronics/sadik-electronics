<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Enums\OrderStatus;
use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ViewField;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;

class OrdersTable
{
    /** Pill colours for the status shown under "Assigned to". */
    private static function statusStyle(Order $record): string
    {
        $color = $record->status->getColor();
        $color = is_string($color) ? $color : 'gray';

        [$bg, $fg] = match ($color) {
            'warning' => ['#F8E1A9', '#8A5A00'],
            'success' => ['#BBF7D0', '#166534'],
            'danger' => ['#FECACA', '#991B1B'],
            'info' => ['#BFDBFE', '#1E40AF'],
            'primary' => ['#99F6E4', '#115E59'],
            default => ['#E5E7EB', '#374151'],
        };

        return "--st-bg: {$bg}; --st-fg: {$fg};";
    }

    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query
                ->with(['shippingCity.division', 'shippingArea', 'items'])
                ->withSum('payments', 'amount'))
            ->columns([
                TextColumn::make('code')
                    ->label('Code')
                    ->weight('bold')
                    ->extraCellAttributes(fn (Order $record) => [
                        'class' => 'oc-source',
                        'data-source' => $record->source->getLabel(),
                    ]),

                TextColumn::make('created_at')
                    ->label('Ordered at')
                    ->dateTime('d/m/Y h:i A', 'Asia/Dhaka')
                    ->wrap(),

                TextColumn::make('billing.name')
                    ->label('Customer')
                    ->wrap()
                    ->description(fn (Order $record) => $record->billing['phone'] ?? null),

                TextColumn::make('shipping.address_1')
                    ->label('Address')
                    ->wrap()
                    ->limit(120)
                    ->description(fn (Order $record) => $record->shippingCity
                        ? $record->shippingCity->name.', '.$record->shippingCity->division?->name
                        : null),

                TextColumn::make('shippingCity.name')
                    ->label('City')
                    ->wrap()
                    ->placeholder('N/A'),

                TextColumn::make('shippingArea.name')
                    ->label('Area')
                    ->wrap()
                    ->placeholder('N/A'),

                TextColumn::make('products')
                    ->label('Product')
                    ->state(fn (Order $record) => $record->items->pluck('product_name')->implode(', '))
                    ->wrap()
                    ->limit(80),

                SelectColumn::make('assigned_to')
                    ->label('Assigned to')
                    ->placeholder('Select')
                    ->options(fn ($record) => User::salesExecutiveOptions($record?->assigned_to))
                    ->extraCellAttributes(fn (Order $record) => [
                        'class' => 'oc-status',
                        'data-status' => $record->status->getLabel(),
                        'style' => self::statusStyle($record),
                    ]),
            ])
            ->filters([
                Filter::make('order_info')
                    ->schema([
                        TextInput::make('order_info')
                            ->label('Order Info')
                            ->placeholder('Reference Order Info'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        $value = trim((string) ($data['order_info'] ?? ''));

                        if ($value === '') {
                            return $query;
                        }

                        return $query->where(function (Builder $q) use ($value) {
                            $q->where('billing->name', 'like', "%{$value}%")
                                ->orWhere('billing->phone', 'like', "%{$value}%")
                                ->orWhere('shipping->phone', 'like', "%{$value}%")
                                ->orWhereHas('items', fn (Builder $items) => $items->where('product_name', 'like', "%{$value}%"));
                        });
                    }),

                Filter::make('order_code')
                    ->schema([
                        TextInput::make('order_code')
                            ->label('Order Code')
                            ->placeholder('Reference Order Id'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        $value = trim((string) ($data['order_code'] ?? ''));

                        return $value !== '' ? $query->where('code', 'like', "%{$value}%") : $query;
                    }),

                Filter::make('order_date')
                    ->schema([
                        ViewField::make('range')
                            ->label('Order Date')
                            ->view('filament.orders.date-range'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        $range = trim((string) ($data['range'] ?? ''));

                        if ($range === '') {
                            return $query;
                        }

                        [$from, $until] = array_pad(array_map('trim', explode('→', $range)), 2, null);
                        $until = $until ?: $from;

                        $tz = config('app.timezone');

                        return $query->whereBetween('created_at', [
                            Carbon::parse($from, 'Asia/Dhaka')->startOfDay()->setTimezone($tz),
                            Carbon::parse($until, 'Asia/Dhaka')->endOfDay()->setTimezone($tz),
                        ]);
                    }),

                SelectFilter::make('assigned_to')
                    ->label('Staff')
                    ->placeholder('Select Staff')
                    ->options(fn () => User::query()->salesExecutives()->orderBy('name')->pluck('name', 'id')->all()),

                SelectFilter::make('status')
                    ->label('Status')
                    ->placeholder('Status')
                    ->options(OrderStatus::class),
            ], layout: FiltersLayout::AboveContent)
            ->filtersFormColumns(5)
            ->filtersApplyAction(fn (Action $action) => $action->label('Filter and Search')->color('success'))
            ->deferFilters()
            ->defaultSort('created_at', 'desc')
            ->paginationPageOptions([20, 40, 60, 100])
            ->defaultPaginationPageOption(20)
            ->recordUrl(null)
            ->recordAction(null)
            ->actionsColumnLabel('Action')
            ->recordActions([
                ViewAction::make()
                    ->iconButton()
                    ->icon(Heroicon::OutlinedEye)
                    ->tooltip('View order'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('printInvoices')
                        ->label('Print invoices')
                        ->icon(Heroicon::OutlinedPrinter)
                        ->deselectRecordsAfterCompletion()
                        ->action(function (Collection $records, $livewire) {
                            $livewire->redirect(url('/orders-invoices?ids='.$records->pluck('id')->implode(',')));
                        }),

                    BulkAction::make('updateStatus')
                        ->label('Update status')
                        ->icon(Heroicon::OutlinedArrowPath)
                        ->visible(fn (): bool => OrderResource::canEdit(new Order))
                        ->modalHeading('Update status of the selected orders')
                        ->modalDescription('Customers get the same status emails as when you change one order.')
                        ->deselectRecordsAfterCompletion()
                        ->schema([
                            Select::make('status')
                                ->label('New status')
                                ->options(OrderStatus::class)
                                ->required(),

                            Select::make('assigned_to')
                                ->label('Assign to (optional)')
                                ->placeholder('Keep current')
                                ->options(fn () => User::salesExecutiveOptions(null)),

                            Textarea::make('note')
                                ->label('Note (optional)')
                                ->rows(2),
                        ])
                        ->action(function (Collection $records, array $data): void {
                            $status = $data['status'] instanceof OrderStatus
                                ? $data['status']
                                : OrderStatus::from($data['status']);

                            $staffId = filled($data['assigned_to'] ?? null) ? (int) $data['assigned_to'] : null;
                            $staffName = $staffId ? User::find($staffId)?->name : null;
                            $changed = 0;

                            foreach ($records as $order) {
                                $update = [];

                                if ($order->status !== $status) {
                                    $update['status'] = $status;
                                }

                                if ($staffId && (int) $order->assigned_to !== $staffId) {
                                    $update['assigned_to'] = $staffId;
                                }

                                if ($update === []) {
                                    continue;
                                }

                                $order->update($update);

                                if (isset($update['status'])) {
                                    $order->histories()->create([
                                        'user_id' => auth()->id(),
                                        'action' => 'Status updated to '.$status->getLabel(),
                                        'meta' => ['note' => $data['note'] ?? null, 'bulk' => true],
                                    ]);
                                }

                                if (isset($update['assigned_to'])) {
                                    $order->histories()->create([
                                        'user_id' => auth()->id(),
                                        'action' => 'Assigned to '.$staffName,
                                        'meta' => ['bulk' => true],
                                    ]);
                                }

                                $changed++;
                            }

                            Notification::make()
                                ->title("{$changed} of {$records->count()} orders updated")
                                ->success()
                                ->send();
                        }),
                ]),
            ]);
    }
}
