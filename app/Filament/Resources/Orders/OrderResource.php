<?php

namespace App\Filament\Resources\Orders;

use App\Enums\OrderSource;
use App\Enums\OrderStatus;
use App\Enums\OrderSubStatus;
use App\Filament\Concerns\HasRolePermissions;
use App\Filament\Pages\AddNewOrder;
use App\Filament\Resources\Orders\Pages\EditOrder;
use App\Filament\Resources\Orders\Pages\ListOrders;
use App\Filament\Resources\Orders\Pages\ViewOrder;
use App\Filament\Resources\Orders\Tables\OrdersTable;
use App\Models\DeliveryType;
use App\Models\Order;
use App\Models\User;
use BackedEnum;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class OrderResource extends Resource
{
    use HasRolePermissions;

    protected static ?string $model = Order::class;

    protected static string|BackedEnum|null $navigationIcon = null;

    protected static string|UnitEnum|null $navigationGroup = 'Order Manage';

    protected static ?string $navigationLabel = 'Order List';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'code';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(['default' => 1, 'lg' => 3])
                ->columnSpanFull()
                ->schema([
                    Group::make()
                        ->columnSpan(['lg' => 2])
                        ->schema([
                            Section::make('Products')
                                ->schema([
                                    Repeater::make('items')
                                        ->relationship('items')
                                        ->hiddenLabel()
                                        ->addable(false)
                                        ->deletable(false)
                                        ->reorderable(false)
                                        ->itemLabel(fn (array $state): string => ($state['product_name'] ?? 'Item')
                                            .(filled($state['variation_label'] ?? null) ? ' — '.$state['variation_label'] : ''))
                                        ->columns(3)
                                        ->schema([
                                            Hidden::make('installation_name'),

                                            TextInput::make('unit_price')
                                                ->label('Price')
                                                ->numeric()
                                                ->minValue(0)
                                                ->required()
                                                ->prefix('৳'),

                                            TextInput::make('quantity')
                                                ->label('Quantity')
                                                ->numeric()
                                                ->integer()
                                                ->minValue(1)
                                                ->required(),

                                            TextInput::make('installation_charge')
                                                ->label(fn (Get $get) => filled($get('installation_name'))
                                                    ? $get('installation_name').' (each)'
                                                    : 'Installation (each)')
                                                ->numeric()
                                                ->minValue(0)
                                                ->prefix('৳'),
                                        ]),
                                ]),

                            Section::make('Price and Status')
                                ->columns(2)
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

                                    Select::make('source')
                                        ->label('Order Source')
                                        ->options(OrderSource::class)
                                        ->required(),

                                    Select::make('assigned_to')
                                        ->label('Assigned to')
                                        ->placeholder('Select')
                                        ->options(fn ($record) => User::salesExecutiveOptions($record?->assigned_to)),

                                    Select::make('delivery_type_id')
                                        ->label('Delivery Type')
                                        ->placeholder('Select delivery type')
                                        ->options(fn () => DeliveryType::orderBy('id')->pluck('name', 'id'))
                                        ->columnSpanFull(),

                                    TextInput::make('shipping_total')
                                        ->label('Shipping Total')
                                        ->numeric()
                                        ->minValue(0)
                                        ->prefix('৳'),

                                    TextInput::make('extra_charge')
                                        ->label('Ext. Charge')
                                        ->numeric()
                                        ->minValue(0)
                                        ->prefix('৳'),

                                    TextInput::make('discount')
                                        ->label('Discount')
                                        ->numeric()
                                        ->minValue(0)
                                        ->prefix('৳'),

                                    Textarea::make('delivery_instruction')
                                        ->label('Delivery Instruction')
                                        ->rows(3)
                                        ->columnSpanFull(),
                                ]),

                            Section::make('Billing Information')
                                ->schema(AddNewOrder::addressFields('billing')),

                            Section::make('Shipping Information')
                                ->schema(AddNewOrder::addressFields('shipping')),
                        ]),
                ]),
        ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        $money = fn ($state) => '৳'.number_format((float) $state);

        return $schema->components([
            Grid::make(['default' => 1, 'lg' => 3])
                ->columnSpanFull()
                ->schema([
                    Group::make()
                        ->columnSpan(['lg' => 2])
                        ->schema([
                            Section::make('Order Details')
                                ->schema([
                                    RepeatableEntry::make('items')
                                        ->hiddenLabel()
                                        ->columns(6)
                                        ->schema([
                                            TextEntry::make('product_name')
                                                ->label('Product')
                                                ->weight('bold')
                                                ->columnSpan(2),
                                            TextEntry::make('variation_label')
                                                ->label('Variation')
                                                ->placeholder('-'),
                                            TextEntry::make('unit_price')
                                                ->label('Price')
                                                ->formatStateUsing($money),
                                            TextEntry::make('quantity')
                                                ->label('Quantity'),
                                            TextEntry::make('line_total')
                                                ->label('Total Price')
                                                ->formatStateUsing($money),
                                            TextEntry::make('installation_name')
                                                ->label('Installation')
                                                ->placeholder('-')
                                                ->columnSpan(3),
                                            TextEntry::make('installation_charge')
                                                ->label('Installation (each)')
                                                ->formatStateUsing($money)
                                                ->columnSpan(3),
                                        ]),

                                    TextEntry::make('subtotal')->label('Subtotal')->formatStateUsing($money)->inlineLabel()->weight('bold'),
                                    TextEntry::make('payment_method')
                                        ->label('Payment Method')
                                        ->formatStateUsing(fn ($state) => match ($state) {
                                            'cod' => 'Cash on Delivery',
                                            'card_on_delivery' => 'Card on Delivery',
                                            default => $state ?: '-',
                                        })
                                        ->inlineLabel(),
                                    TextEntry::make('coupon_code')->label('Coupon')->placeholder('-')->inlineLabel(),
                                    TextEntry::make('coupon_discount')->label('Coupon Discount')->formatStateUsing($money)->inlineLabel(),
                                    TextEntry::make('checkout_discount')->label('Checkout Discount')->formatStateUsing($money)->inlineLabel(),
                                    TextEntry::make('points_discount')
                                        ->label('Points Discount')
                                        ->state(fn (Order $record) => max(0, (float) $record->discount - (float) $record->coupon_discount - (float) $record->checkout_discount))
                                        ->formatStateUsing($money)
                                        ->inlineLabel(),
                                    TextEntry::make('discount')->label('Total Discount')->formatStateUsing($money)->inlineLabel()->weight('bold'),
                                    TextEntry::make('shipping_total')->label('Shipping')->formatStateUsing($money)->inlineLabel(),
                                    TextEntry::make('installation_total')->label('Total Installation')->formatStateUsing($money)->inlineLabel(),
                                    TextEntry::make('extra_charge')->label('Extra Charge')->formatStateUsing($money)->inlineLabel(),
                                    TextEntry::make('total')->label('Total')->formatStateUsing($money)->inlineLabel()->weight('bold')->size('lg'),

                                    RepeatableEntry::make('payments')
                                        ->label('Payments')
                                        ->columns(6)
                                        ->schema([
                                            TextEntry::make('method')->label('Payment type')->badge(),
                                            TextEntry::make('reference')->label('Reference')->placeholder('-'),
                                            TextEntry::make('paid_at')->label('Date')->dateTime('d/m/Y h:i A'),
                                            TextEntry::make('receiver.name')->label('Received by')->placeholder('-'),
                                            TextEntry::make('amount')->label('Amount')->formatStateUsing($money),
                                            TextEntry::make('charge')->label('Charge')->formatStateUsing($money),
                                        ]),

                                    TextEntry::make('paid')
                                        ->label('Total Paid')
                                        ->state(fn (Order $record) => $record->paidTotal())
                                        ->formatStateUsing($money)
                                        ->color('success')
                                        ->weight('bold')
                                        ->inlineLabel(),

                                    TextEntry::make('due')
                                        ->label('Total Due')
                                        ->state(fn (Order $record) => $record->dueTotal())
                                        ->formatStateUsing($money)
                                        ->color('danger')
                                        ->weight('bold')
                                        ->inlineLabel(),
                                ]),

                            Grid::make(['default' => 1, 'md' => 2])->schema([
                                Section::make('Customer Info')
                                    ->schema([
                                        TextEntry::make('billing.name')->label('Name'),
                                        TextEntry::make('billing.phone')->label('Phone'),
                                        TextEntry::make('billing.address_1')->label('Address')->placeholder('-'),
                                    ]),

                                Section::make('Delivery Contact')
                                    ->schema([
                                        TextEntry::make('shipping.name')->label('Name'),
                                        TextEntry::make('shipping.phone')->label('Number'),
                                        TextEntry::make('shippingCity.name')->label('City')->placeholder('-'),
                                        TextEntry::make('shippingArea.name')->label('Area')->placeholder('-'),
                                        TextEntry::make('shipping.address_1')->label('Address 1')->placeholder('-'),
                                    ]),
                            ]),
                        ]),

                    Group::make()
                        ->columnSpan(['lg' => 1])
                        ->schema([
                            Section::make('Order Status')
                                ->schema([
                                    TextEntry::make('status')->badge(),
                                    TextEntry::make('sub_status')->label('Sub status')->badge()->placeholder('-'),
                                    TextEntry::make('source')->label('Order source')->badge(),
                                    TextEntry::make('assignedTo.name')->label('Assigned to')->placeholder('-'),
                                    TextEntry::make('created_at')->label('Ordered at')->dateTime('d/m/Y h:i A'),
                                ]),

                            Section::make('Others')
                                ->schema([
                                    TextEntry::make('delivery_type_name')->label('Delivery Type')->placeholder('Unknown'),
                                    TextEntry::make('delivery_instruction')->label('Delivery Instruction')->placeholder('-'),
                                ]),

                            Section::make('Order History')
                                ->schema([
                                    ViewEntry::make('history')
                                        ->hiddenLabel()
                                        ->view('filament.orders.history')
                                        ->state(fn (Order $record) => static::historyState($record)),
                                ]),
                        ]),
                ]),
        ]);
    }

    /** Timeline rows for the Order History box (newest first). */
    public static function historyState(Order $record): array
    {
        $histories = $record->histories()->orderByDesc('created_at')->orderByDesc('id')->get();
        $names = User::whereIn('id', $histories->pluck('user_id')->filter()->unique())->pluck('name', 'id');

        $rows = $histories->map(function ($h) use ($names) {
            $meta = $h->meta;
            if (is_string($meta)) {
                $meta = json_decode($meta, true);
            }
            $meta = is_array($meta) ? $meta : [];

            $lines = [];
            if (! empty($meta['sub_status'])) {
                $lines[] = 'Sub status: '.(OrderSubStatus::tryFrom($meta['sub_status'])?->getLabel() ?? $meta['sub_status']);
            }
            if (! empty($meta['reference'])) {
                $lines[] = 'Reference: '.$meta['reference'];
            }
            foreach ((array) ($meta['changes'] ?? []) as $change) {
                $lines[] = $change;
            }
            if (! empty($meta['note'])) {
                $lines[] = 'Note: '.$meta['note'];
            }

            return [
                'action' => $h->action,
                'lines' => $lines,
                'by' => $h->user_id ? ($names[$h->user_id] ?? 'Staff') : 'System',
                'at' => $h->created_at?->timezone('Asia/Dhaka')->format('d M Y, h:i A'),
            ];
        })->all();

        // Always end the timeline with the moment the order was placed.
        $hasPlaced = $histories->contains(fn ($h) => preg_match('/^order (placed|created)/i', (string) $h->action));
        if (! $hasPlaced) {
            $source = $record->source;
            $rows[] = [
                'action' => 'Order placed',
                'lines' => [],
                'by' => $source instanceof OrderSource ? $source->getLabel() : 'Customer',
                'at' => $record->created_at?->timezone('Asia/Dhaka')->format('d M Y, h:i A'),
            ];
        }

        return $rows;
    }

    public static function table(Table $table): Table
    {
        return OrdersTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOrders::route('/'),
            'view' => ViewOrder::route('/{record}'),
            'edit' => EditOrder::route('/{record}/edit'),
        ];
    }
}
