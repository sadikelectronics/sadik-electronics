<?php

namespace App\Filament\Resources\AbandonedCarts;

use App\Filament\Concerns\HasRolePermissions;
use App\Filament\Resources\AbandonedCarts\Pages\ListAbandonedCarts;
use App\Models\AbandonedCart;
use App\Models\CartFollowUp;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use UnitEnum;

class AbandonedCartResource extends Resource
{
    use HasRolePermissions;

    protected static ?string $model = AbandonedCart::class;

    protected static string|BackedEnum|null $navigationIcon = null;

    protected static string|UnitEnum|null $navigationGroup = 'Order Manage';

    protected static ?string $navigationLabel = 'Abandoned Carts';

    protected static ?string $modelLabel = 'Abandoned Cart';

    protected static ?string $pluralModelLabel = 'Abandoned Carts';

    protected static ?int $navigationSort = 3;

    /** Customers with products in the cart that you haven't called yet. */
    public static function getNavigationBadge(): ?string
    {
        $count = AbandonedCart::whereHas('cartItems')
            ->whereDoesntHave('cartFollowUp', fn ($q) => $q->where('called', true))
            ->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    /** Total price of what is in the cart right now. */
    public static function cartValue(AbandonedCart $record): float
    {
        return (float) $record->cartItems->sum(function ($item) {
            $p = $item->product;

            if (! $p) {
                return 0;
            }

            $v = $item->variation_id ? $p->variations->firstWhere('id', $item->variation_id) : null;
            $src = $v ?: $p;

            $regular = (float) ($src->regular_price ?? $p->regular_price);
            $sale = $src->sale_price !== null ? (float) $src->sale_price : null;
            $price = ($sale !== null && $sale > 0 && $sale < $regular) ? $sale : $regular;

            return $price * (int) $item->quantity;
        });
    }

    public static function table(Table $table): Table
    {
        return $table
            ->heading('Abandoned Carts')
            ->modifyQueryUsing(fn (Builder $query) => $query
                ->whereHas('cartItems')
                ->with(['cartItems.product.variations', 'cartFollowUp.caller'])
                ->withMax('cartItems as last_activity', 'updated_at'))
            ->columns([
                TextColumn::make('name')
                    ->label('Customer')
                    ->searchable(),

                TextColumn::make('phone')
                    ->label('Phone')
                    ->icon(Heroicon::OutlinedPhone)
                    ->url(fn (AbandonedCart $record) => 'tel:'.$record->phone)
                    ->color('primary')
                    ->copyable()
                    ->searchable(),

                TextColumn::make('products')
                    ->label('Products in cart')
                    ->state(fn (AbandonedCart $record) => $record->cartItems
                        ->map(fn ($i) => ($i->product?->name ?? 'Deleted product').' × '.$i->quantity)
                        ->all())
                    ->listWithLineBreaks()
                    ->bulleted()
                    ->wrap()
                    ->searchable(query: fn (Builder $query, string $search) => $query->whereHas(
                        'cartItems.product',
                        fn ($q) => $q->where('name', 'like', "%{$search}%")
                    )),

                TextColumn::make('cart_value')
                    ->label('Cart value')
                    ->state(fn (AbandonedCart $record) => static::cartValue($record))
                    ->formatStateUsing(fn ($state) => '৳'.number_format((float) $state)),

                TextColumn::make('last_activity')
                    ->label('Last activity')
                    ->dateTime('d M, h:i A', 'Asia/Dhaka')
                    ->description(fn (AbandonedCart $record) => $record->last_activity
                        ? Carbon::parse($record->last_activity)->diffForHumans()
                        : null)
                    ->sortable(),

                TextColumn::make('call_status')
                    ->label('Call status')
                    ->badge()
                    ->state(fn (AbandonedCart $record) => $record->cartFollowUp?->called ? 'Called' : 'Not called')
                    ->color(fn (string $state) => $state === 'Called' ? 'success' : 'warning')
                    ->description(function (AbandonedCart $record) {
                        $f = $record->cartFollowUp;

                        if (! $f?->called) {
                            return null;
                        }

                        return trim(
                            ($f->called_at?->timezone('Asia/Dhaka')->format('d M, h:i A') ?? '')
                            .($f->caller?->name ? ' · '.$f->caller->name : '')
                        );
                    }),

                TextColumn::make('note')
                    ->label('Note')
                    ->state(fn (AbandonedCart $record) => $record->cartFollowUp?->note)
                    ->wrap()
                    ->limit(80)
                    ->placeholder('-'),
            ])
            ->filters([
                Filter::make('not_called')
                    ->label('Not called yet')
                    ->toggle()
                    ->query(fn (Builder $query) => $query->whereDoesntHave(
                        'cartFollowUp',
                        fn ($q) => $q->where('called', true)
                    )),
            ])
            ->defaultSort('last_activity', 'desc')
            ->recordUrl(null)
            ->recordAction(null)
            ->recordActions([
                Action::make('markCalled')
                    ->label('Mark called')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->visible(fn (AbandonedCart $record) => ! $record->cartFollowUp?->called)
                    ->action(function (AbandonedCart $record) {
                        CartFollowUp::updateOrCreate(
                            ['customer_id' => $record->id],
                            ['called' => true, 'called_at' => now(), 'called_by' => auth()->id()]
                        );

                        Notification::make()->title('Marked as called')->success()->send();
                    }),

                Action::make('callStatus')
                    ->label('Call note')
                    ->icon(Heroicon::OutlinedPencilSquare)
                    ->modalHeading(fn (AbandonedCart $record) => 'Call status – '.$record->name)
                    ->fillForm(fn (AbandonedCart $record) => [
                        'called' => (bool) $record->cartFollowUp?->called,
                        'note' => $record->cartFollowUp?->note,
                    ])
                    ->schema([
                        Toggle::make('called')->label('Called this customer'),
                        Textarea::make('note')
                            ->label('Note')
                            ->placeholder('Example: No answer, will order tomorrow')
                            ->rows(3)
                            ->maxLength(1000),
                    ])
                    ->action(function (AbandonedCart $record, array $data) {
                        $old = $record->cartFollowUp;
                        $called = (bool) ($data['called'] ?? false);
                        $wasCalled = (bool) $old?->called;

                        CartFollowUp::updateOrCreate(
                            ['customer_id' => $record->id],
                            [
                                'called' => $called,
                                'called_at' => $called ? ($wasCalled ? $old->called_at : now()) : null,
                                'called_by' => $called ? ($wasCalled ? $old->called_by : auth()->id()) : null,
                                'note' => filled($data['note'] ?? null) ? $data['note'] : null,
                            ]
                        );

                        Notification::make()->title('Saved')->success()->send();
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAbandonedCarts::route('/'),
        ];
    }
}
