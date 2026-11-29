<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Enums\OrderStatus;
use App\Enums\OrderSubStatus;
use App\Enums\PaymentMethod;
use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;

class ViewOrder extends ViewRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('print')
                ->label('Print')
                ->icon(Heroicon::OutlinedPrinter)
                ->url(fn(Order $record) => url('/orders/' . $record->id . '/invoice'))
                ->openUrlInNewTab(),

            EditAction::make()
                ->label('Edit Order')
                ->icon(Heroicon::OutlinedPencilSquare),

            Action::make('makePayment')
                ->label('Make payment')
                ->icon(Heroicon::OutlinedBanknotes)
                ->color('warning')
                ->visible(fn(Order $record) => $record->dueTotal() > 0)
                ->modalHeading('Payment')
                ->modalDescription(fn(Order $record) => 'Total Amount: ৳' . number_format((float) $record->total)
                    . '  |  Due: ৳' . number_format($record->dueTotal()))
                ->modalSubmitActionLabel('Finalize Payment')
                ->modalCancelActionLabel('Close')
                ->fillForm(fn(Order $record) => [
                    'amount' => $record->dueTotal(),
                    'charge' => 0,
                    'paid_at' => now(),
                ])
                ->schema(fn(Order $record): array => [
                    TextInput::make('amount')
                        ->label('Receivable Amount')
                        ->placeholder('Receivable Amount')
                        ->numeric()
                        ->required()
                        ->minValue(0.01)
                        ->maxValue($record->dueTotal())
                        ->prefix('৳'),

                    TextInput::make('charge')
                        ->label('Charge')
                        ->placeholder('Charge')
                        ->numeric()
                        ->minValue(0)
                        ->prefix('৳'),

                    Select::make('method')
                        ->label('Payment Type')
                        ->placeholder('Select Payment Type')
                        ->options(PaymentMethod::class)
                        ->required(),

                    TextInput::make('reference')
                        ->label('Payment Reference')
                        ->placeholder('Payment Reference')
                        ->required()
                        ->maxLength(255),

                    Textarea::make('note')
                        ->label('Payment Note')
                        ->placeholder('Payment Note')
                        ->rows(3),

                    DateTimePicker::make('paid_at')
                        ->label('Payment Date')
                        ->seconds(false)
                        ->required(),
                ])
                ->action(function (array $data, Order $record) {
                    $record->payments()->create([
                        'method' => $data['method'],
                        'reference' => $data['reference'],
                        'note' => $data['note'] ?? null,
                        'amount' => (float) $data['amount'],
                        'charge' => (float) ($data['charge'] ?? 0),
                        'received_by' => auth()->id(),
                        'paid_at' => $data['paid_at'],
                    ]);

                    $record->histories()->create([
                        'user_id' => auth()->id(),
                        'action' => 'Payment received: ৳' . number_format((float) $data['amount']),
                        'meta' => ['reference' => $data['reference']],
                    ]);

                    if ($record->dueTotal() <= 0 && $record->status === OrderStatus::PendingPayment) {
                        $record->update(['status' => OrderStatus::Processing]);

                        $record->histories()->create([
                            'user_id' => auth()->id(),
                            'action' => 'Status updated to ' . OrderStatus::Processing->getLabel() . ' (full payment received)',
                        ]);
                    }

                    Notification::make()->title('Payment recorded')->success()->send();
                }),

            Action::make('updateStatus')
                ->label('Update Status')
                ->icon(Heroicon::OutlinedArrowPath)
                ->color('gray')
                ->modalHeading('Update order status')
                ->fillForm(fn(Order $record) => [
                    'status' => $record->status?->value,
                    'sub_status' => $record->sub_status?->value,
                    'assigned_to' => $record->assigned_to,
                ])
                ->schema([
                    Select::make('status')
                        ->label('Order status')
                        ->options(OrderStatus::class)
                        ->required()
                        ->selectablePlaceholder(false),

                    Select::make('sub_status')
                        ->label('Sub order status')
                        ->placeholder('None')
                        ->options(OrderSubStatus::class),

                    Select::make('assigned_to')
                        ->label('Assigned to')
                        ->placeholder('Select')
                        ->options(fn () => User::salesExecutiveOptions($this->record->assigned_to)),

                    Textarea::make('note')
                        ->label('Order notes')
                        ->rows(3),
                ])
                ->action(function (array $data, Order $record) {
                    $status = $data['status'] instanceof OrderStatus
                        ? $data['status']
                        : OrderStatus::from($data['status']);

                    $subStatus = $data['sub_status'] ?? null;
                    if ($subStatus && !$subStatus instanceof OrderSubStatus) {
                        $subStatus = OrderSubStatus::from($subStatus);
                    }

                    $record->update([
                        'status' => $status,
                        'sub_status' => $subStatus,
                        'assigned_to' => $data['assigned_to'] ?? null,
                    ]);

                    $record->histories()->create([
                        'user_id' => auth()->id(),
                        'action' => 'Status updated to ' . $status->getLabel(),
                        'meta' => [
                            'sub_status' => $subStatus?->value,
                            'note' => $data['note'] ?? null,
                        ],
                    ]);

                    Notification::make()->title('Order updated')->success()->send();
                }),
        ];
    }
}
