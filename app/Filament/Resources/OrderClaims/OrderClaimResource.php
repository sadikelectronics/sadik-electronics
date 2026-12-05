<?php

namespace App\Filament\Resources\OrderClaims;

use App\Enums\OrderStatus;
use App\Filament\Concerns\HasRolePermissions;
use App\Filament\Resources\OrderClaims\Pages\ManageOrderClaims;
use App\Models\OrderClaim;
use App\Services\ClaimMailer;
use Awcodes\Curator\Models\Media;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class OrderClaimResource extends Resource
{
    use HasRolePermissions;

    public static function permissionKey(): string
    {
        return 'orders';
    }

    protected static ?string $model = OrderClaim::class;

    protected static string|BackedEnum|null $navigationIcon = null;

    protected static string|UnitEnum|null $navigationGroup = 'Order Manage';

    protected static ?string $navigationLabel = 'Requests & Claims';

    protected static ?int $navigationSort = 5;

    public static function getNavigationBadge(): ?string
    {
        $n = OrderClaim::where('status', 'pending')->count();

        return $n ? (string) $n : null;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->heading('Requests & Claims')
            ->modifyQueryUsing(fn ($query) => $query->with(['order', 'customer', 'item']))
            ->columns([
                TextColumn::make('created_at')->label('Date')->dateTime('d M, Y h:i A')->timezone('Asia/Dhaka')->sortable(),
                TextColumn::make('order.code')->label('Order')->searchable(),
                TextColumn::make('customer.name')->label('Customer')->searchable(),
                TextColumn::make('type')->label('Type')->badge()
                    ->formatStateUsing(fn ($state) => OrderClaim::TYPES[$state] ?? $state)
                    ->color(fn ($state) => $state === 'cancel' ? 'danger' : 'info'),
                TextColumn::make('item.product_name')->label('Product')->limit(30)->placeholder('Whole order'),
                TextColumn::make('reason')->wrap()->limit(60),
                TextColumn::make('status')->badge()
                    ->formatStateUsing(fn ($state) => OrderClaim::STATUSES[$state] ?? $state)
                    ->color(fn ($state) => match ($state) {
                        'approved' => 'success',
                        'rejected' => 'danger',
                        default => 'warning',
                    }),
            ])
            ->filters([
                SelectFilter::make('status')->options(OrderClaim::STATUSES)->default('pending'),
                SelectFilter::make('type')->options(OrderClaim::TYPES),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordUrl(null)
            ->recordActions([
                Action::make('details')
                    ->label('View')
                    ->icon('heroicon-o-eye')
                    ->modalHeading(fn (OrderClaim $record) => $record->typeLabel().' — '.$record->order?->code)
                    ->modalContent(fn (OrderClaim $record) => view('filament.claim-details', [
                        'claim' => $record,
                        'media' => Media::whereIn('id', $record->images ?? [])->get(),
                    ]))
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Close'),

                Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (OrderClaim $record) => $record->status === 'pending' && static::allowed('edit'))
                    ->requiresConfirmation()
                    ->modalDescription(fn (OrderClaim $record) => $record->type === 'cancel'
                        ? 'This will set the order to Cancelled.'
                        : 'This marks the claim approved. Arrange pickup/replacement/refund yourself.')
                    ->schema([Textarea::make('admin_note')->label('Note to customer (optional)')->rows(3)])
                    ->action(function (OrderClaim $record, array $data) {
                        $order = $record->order;

                        if ($record->type === 'cancel') {
                            if (! $order->canCancelNow()) {
                                Notification::make()->title('Order can no longer be cancelled')
                                    ->body('It is already in delivery or finished. Reject the request instead.')
                                    ->danger()->send();

                                return;
                            }

                            $order->update(['status' => OrderStatus::Cancelled]);
                            $order->histories()->create([
                                'user_id' => auth()->id(),
                                'action' => 'Status updated to '.OrderStatus::Cancelled->getLabel(),
                                'meta' => ['note' => 'Customer cancel request approved', 'claim_id' => $record->id],
                            ]);
                        } else {
                            $order->histories()->create([
                                'user_id' => auth()->id(),
                                'action' => $record->typeLabel().' approved',
                                'meta' => ['note' => $data['admin_note'] ?? null, 'claim_id' => $record->id],
                            ]);
                        }

                        $record->update([
                            'status' => 'approved',
                            'admin_note' => $data['admin_note'] ?? null,
                            'handled_by' => auth()->id(),
                            'handled_at' => now(),
                        ]);

                        ClaimMailer::customer($record);
                        Notification::make()->title('Approved')->success()->send();
                    }),

                Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (OrderClaim $record) => $record->status === 'pending' && static::allowed('edit'))
                    ->schema([Textarea::make('admin_note')->label('Reason shown to customer')->rows(3)->required()])
                    ->action(function (OrderClaim $record, array $data) {
                        $record->update([
                            'status' => 'rejected',
                            'admin_note' => $data['admin_note'],
                            'handled_by' => auth()->id(),
                            'handled_at' => now(),
                        ]);
                        ClaimMailer::customer($record);

                        $record->order->histories()->create([
                            'user_id' => auth()->id(),
                            'action' => $record->typeLabel().' rejected',
                            'meta' => ['note' => $data['admin_note'], 'claim_id' => $record->id],
                        ]);

                        Notification::make()->title('Rejected')->success()->send();
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageOrderClaims::route('/'),
        ];
    }
}
