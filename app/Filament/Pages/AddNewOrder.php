<?php

namespace App\Filament\Pages;

use App\Enums\OrderSource;
use App\Enums\OrderStatus;
use App\Filament\Resources\Orders\OrderResource;
use App\Models\Area;
use App\Models\City;
use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Models\DeliveryType;
use App\Models\Division;
use App\Models\InstallationOption;
use App\Models\Order;
use App\Models\Product;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use App\Filament\Concerns\HasPagePermission;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use UnitEnum;

class AddNewOrder extends Page
{
    use HasPagePermission;

    protected static function permission(): array
    {
        return ['orders', 'create'];
    }

    protected string $view = 'filament.pages.add-new-order';

    protected static string|BackedEnum|null $navigationIcon = null;

    protected static string|UnitEnum|null $navigationGroup = 'Order Manage';

    protected static ?string $navigationLabel = 'Add New Order';

    protected static ?string $title = 'Add New Order';

    protected static ?string $slug = 'add-new-order';

    protected static ?int $navigationSort = 1;

    public ?array $data = [];

    public function mount(): void
    {
        $this->resetForm();
    }

    public function resetForm(): void
    {
        $this->form->fill([
            'customer_id' => null,
            'customer_search' => null,
            'customer_info' => null,
            'customer_address_id' => null,
            'quantity' => 1,
            'status' => OrderStatus::Processing->value,
            'same_as_billing' => true,
            'items' => [],
            'subtotal' => 0,
            'installation_total' => 0,
            'shipping_total' => 0,
            'extra_charge' => 0,
            'discount' => 0,
            'total' => 0,
        ]);
    }

    /* ---------- customer lookup ---------- */

    public function searchCustomer(): void
    {
        $phone = preg_replace('/\D+/', '', (string) data_get($this->data, 'customer_search'));

        if (str_starts_with($phone, '880')) {
            $phone = '0' . substr($phone, 3);
        }

        $customer = $phone !== ''
            ? Customer::with('addresses')->where('phone', $phone)->first()
            : null;

        if (!$customer) {
            $this->data['customer_id'] = null;
            $this->data['customer_info'] = null;
            $this->data['customer_address_id'] = null;

            Notification::make()
                ->title('No customer found with this mobile number')
                ->body('You can still place the order as a guest.')
                ->warning()
                ->send();

            return;
        }

        $this->data['customer_id'] = $customer->id;
        $this->data['customer_info'] = $customer->name . ' — ' . $customer->phone;

        foreach (['billing', 'shipping'] as $prefix) {
            $this->data[$prefix]['name'] = $customer->name;
            $this->data[$prefix]['phone'] = $customer->phone;

            if ($customer->email) {
                $this->data[$prefix]['email'] = $customer->email;
            }
        }

        $first = $customer->addresses->first();

        $this->data['customer_address_id'] = $first?->id;
        $this->applyCustomerAddress($first?->id);

        Notification::make()->title('Customer found: ' . $customer->name)->success()->send();
    }

    public function applyCustomerAddress($addressId): void
    {
        $address = $addressId
            ? CustomerAddress::where('customer_id', data_get($this->data, 'customer_id'))->find($addressId)
            : null;

        if (!$address) {
            return;
        }

        foreach (['billing', 'shipping'] as $prefix) {
            $this->data[$prefix]['name'] = $address->name;
            $this->data[$prefix]['phone'] = $address->phone;
            $this->data[$prefix]['division_id'] = $address->division_id;
            $this->data[$prefix]['city_id'] = $address->city_id;
            $this->data[$prefix]['area_id'] = $address->area_id;
            $this->data[$prefix]['address_1'] = $address->address;
        }
    }

    /* ---------- helpers called from the form ---------- */

    public function productChanged(): void
    {
        $product = Product::find($this->data['product_id'] ?? null);

        $this->data['product_variation_id'] = null;
        $this->data['installation_option_id'] = null;
        $this->data['quantity'] = 1;

        if ($product && $product->product_type !== 'variable') {
            $this->data['original_price'] = $product->regular_price;
            $this->data['product_price'] = $product->sale_price ?: $product->regular_price;
        } else {
            $this->data['original_price'] = null;
            $this->data['product_price'] = null;
        }
    }

    public function variationChanged(): void
    {
        $product = Product::find($this->data['product_id'] ?? null);
        $variation = $product?->variations()->find($this->data['product_variation_id'] ?? null);

        $this->data['original_price'] = $variation?->regular_price;
        $this->data['product_price'] = $variation ? ($variation->sale_price ?: $variation->regular_price) : null;
    }

    public function deliveryChanged(): void
    {
        $this->refreshShipping(true);
        $this->recalculateTotals();
    }

    public function itemsChanged(bool $warn = false): void
    {
        $this->refreshShipping($warn);
        $this->recalculateTotals();
    }

    public function refreshShipping(bool $warn = false): void
    {
        $typeId = (string) ($this->data['delivery_type_id'] ?? '');

        if ($typeId === '') {
            return;
        }

        $charge = 0;
        $unavailable = [];

        foreach ($this->data['items'] ?? [] as $item) {
            $config = data_get(Product::find($item['product_id'] ?? null)?->delivery_charges, $typeId);

            if ($config['enabled'] ?? false) {
                $charge += (float) ($config['charge'] ?? 0) * (int) ($item['quantity'] ?? 0);
            } else {
                $unavailable[] = $item['product_name'] ?? 'Product';
            }
        }

        $this->data['shipping_total'] = $charge;

        if ($warn && $unavailable) {
            Notification::make()
                ->title('This delivery type is not enabled for: ' . implode(', ', array_unique($unavailable)))
                ->warning()
                ->send();
        }
    }

    public function recalculateTotals(): void
    {
        $items = collect($this->data['items'] ?? []);

        $subtotal = $items->sum(fn($i) => (float) ($i['unit_price'] ?? 0) * (int) ($i['quantity'] ?? 0));
        $installation = $items->sum(fn($i) => (float) ($i['installation_charge'] ?? 0) * (int) ($i['quantity'] ?? 0));

        $this->data['subtotal'] = round($subtotal, 2);
        $this->data['installation_total'] = round($installation, 2);
        $this->data['total'] = round(
            $subtotal
            + $installation
            + (float) ($this->data['shipping_total'] ?? 0)
            + (float) ($this->data['extra_charge'] ?? 0)
            - (float) ($this->data['discount'] ?? 0),
            2,
        );
    }

    /* ---------- form ---------- */

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Search Customer')
                    ->columns(2)
                    ->schema([
                        Hidden::make('customer_id'),

                        TextInput::make('customer_search')
                            ->label('Customer mobile')
                            ->placeholder('01XXXXXXXXX')
                            ->suffixAction(
                                Action::make('searchCustomer')
                                    ->icon(Heroicon::MagnifyingGlass)
                                    ->tooltip('Search customer')
                                    ->action(fn(\Livewire\Component $livewire) => $livewire->searchCustomer())
                            )
                            ->extraInputAttributes([
                                'wire:keydown.enter.prevent' => 'searchCustomer',
                            ]),

                        TextInput::make('customer_info')
                            ->label('Selected customer')
                            ->readOnly()
                            ->placeholder('Guest (no customer linked)'),

                        Select::make('customer_address_id')
                            ->label('Saved address')
                            ->placeholder('Select a saved address')
                            ->options(fn(\Livewire\Component $livewire) => CustomerAddress::query()
                                ->where('customer_id', data_get($livewire->data, 'customer_id'))
                                ->get()
                                ->mapWithKeys(fn($a) => [$a->id => ucfirst($a->label) . ' — ' . $a->address])
                                ->all())
                            ->live()
                            ->visible(fn(Get $get) => filled($get('customer_id')))
                            ->afterStateUpdated(fn($state, \Livewire\Component $livewire) => $livewire->applyCustomerAddress($state))
                            ->columnSpanFull(),
                    ]),

                Grid::make(['default' => 1, 'lg' => 3])
                    ->schema([
                        Group::make()
                            ->columnSpan(['lg' => 2])
                            ->schema([
                                Section::make('Select Product')
                                    ->columns(2)
                                    ->schema([
                                        Select::make('product_id')
                                            ->label('Search Product')
                                            ->placeholder('Search product')
                                            ->searchable()
                                            ->live()
                                            ->columnSpanFull()
                                            ->getSearchResultsUsing(fn(string $search) => Product::where('name', 'like', "%{$search}%")
                                                ->orWhere('sku', 'like', "%{$search}%")
                                                ->limit(20)
                                                ->pluck('name', 'id')
                                                ->all())
                                            ->getOptionLabelUsing(fn($value) => Product::find($value)?->name)
                                            ->afterStateUpdated(fn(\Livewire\Component $livewire) => $livewire->productChanged()),

                                        Select::make('product_variation_id')
                                            ->label('Variation')
                                            ->placeholder('Select variation')
                                            ->columnSpanFull()
                                            ->visible(fn(Get $get) => Product::find($get('product_id'))?->product_type === 'variable')
                                            ->options(fn(Get $get) => Product::find($get('product_id'))
                                                    ?->variations()->orderBy('id')->pluck('label', 'id')->all() ?? [])
                                            ->live()
                                            ->afterStateUpdated(fn(\Livewire\Component $livewire) => $livewire->variationChanged()),

                                        TextInput::make('original_price')
                                            ->label('Original Price')
                                            ->readOnly()
                                            ->prefix('৳'),

                                        TextInput::make('product_price')
                                            ->label('Product Price')
                                            ->numeric()
                                            ->minValue(0)
                                            ->prefix('৳'),

                                        Select::make('installation_option_id')
                                            ->label('Installation')
                                            ->placeholder('No installation')
                                            ->options(function (Get $get) {
                                                $product = Product::find($get('product_id'));
                                                $config = $product?->installation_charges ?? [];
                                                $options = [];

                                                foreach (InstallationOption::where('status', 'active')->orderBy('id')->get() as $option) {
                                                    $row = $config[$option->id] ?? $config[(string) $option->id] ?? null;

                                                    if ($row && ($row['enabled'] ?? false)) {
                                                        $options[$option->id] = $option->name . ' — ৳' . number_format((float) ($row['charge'] ?? 0));
                                                    }
                                                }

                                                return $options;
                                            }),

                                        TextInput::make('quantity')
                                            ->label('Quantity')
                                            ->numeric()
                                            ->integer()
                                            ->minValue(1)
                                            ->default(1),

                                        Actions::make([
                                            Action::make('addProduct')
                                                ->label('Add Product')
                                                ->action(function (\Livewire\Component $livewire) {
                                                    $data = $livewire->data;
                                                    $product = Product::find($data['product_id'] ?? null);

                                                    if (!$product) {
                                                        Notification::make()->title('Select a product first')->warning()->send();

                                                        return;
                                                    }

                                                    $variation = null;
                                                    if ($product->product_type === 'variable') {
                                                        $variation = $product->variations()->find($data['product_variation_id'] ?? null);

                                                        if (!$variation) {
                                                            Notification::make()->title('Select a variation')->warning()->send();

                                                            return;
                                                        }
                                                    }

                                                    $installationName = null;
                                                    $installationCharge = 0;
                                                    $installationId = $data['installation_option_id'] ?? null;

                                                    if ($installationId) {
                                                        $row = $product->installation_charges[$installationId] ?? $product->installation_charges[(string) $installationId] ?? null;
                                                        $installationName = InstallationOption::find($installationId)?->name;
                                                        $installationCharge = (float) ($row['charge'] ?? 0);
                                                    }

                                                    $items = $data['items'] ?? [];
                                                    $items[(string) Str::uuid()] = [
                                                        'product_id' => $product->id,
                                                        'product_variation_id' => $variation?->id,
                                                        'product_name' => $product->name,
                                                        'variation_label' => $variation?->label,
                                                        'sku' => $variation?->sku ?: $product->sku,
                                                        'quantity' => max(1, (int) ($data['quantity'] ?? 1)),
                                                        'unit_price' => (float) ($data['product_price'] ?? 0),
                                                        'installation_option_id' => $installationId ?: null,
                                                        'installation_name' => $installationName,
                                                        'installation_charge' => $installationCharge,
                                                    ];

                                                    $data['items'] = $items;
                                                    $data['product_id'] = null;
                                                    $data['product_variation_id'] = null;
                                                    $data['original_price'] = null;
                                                    $data['product_price'] = null;
                                                    $data['installation_option_id'] = null;
                                                    $data['quantity'] = 1;

                                                    $livewire->data = $data;
                                                    $livewire->itemsChanged(true);
                                                }),
                                        ])->alignEnd(),
                                    ]),

                                Section::make('Price and Status')
                                    ->columns(2)
                                    ->schema([
                                        Select::make('status')
                                            ->label('Order status')
                                            ->options(OrderStatus::class)
                                            ->required()
                                            ->selectablePlaceholder(false),

                                        Select::make('source')
                                            ->label('Order Source')
                                            ->placeholder('Select Order Source')
                                            ->options(OrderSource::class)
                                            ->required(),

                                        Select::make('delivery_type_id')
                                            ->label('Delivery Type')
                                            ->placeholder('Select delivery type')
                                            ->options(fn() => DeliveryType::orderBy('id')->pluck('name', 'id'))
                                            ->live()
                                            ->afterStateUpdated(fn(\Livewire\Component $livewire) => $livewire->deliveryChanged())
                                            ->columnSpanFull(),

                                        TextInput::make('subtotal')
                                            ->label('Sub Total')
                                            ->readOnly()
                                            ->prefix('৳'),

                                        TextInput::make('installation_total')
                                            ->label('Total Installation')
                                            ->readOnly()
                                            ->prefix('৳'),

                                        TextInput::make('shipping_total')
                                            ->label('Shipping Total')
                                            ->numeric()
                                            ->minValue(0)
                                            ->prefix('৳')
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(fn(\Livewire\Component $livewire) => $livewire->recalculateTotals()),

                                        TextInput::make('extra_charge')
                                            ->label('Ext. Charge')
                                            ->numeric()
                                            ->minValue(0)
                                            ->prefix('৳')
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(fn(\Livewire\Component $livewire) => $livewire->recalculateTotals()),

                                        TextInput::make('discount')
                                            ->label('Discount')
                                            ->numeric()
                                            ->minValue(0)
                                            ->prefix('৳')
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(fn(\Livewire\Component $livewire) => $livewire->recalculateTotals()),

                                        Textarea::make('delivery_instruction')
                                            ->label('Delivery Instruction')
                                            ->placeholder('Notes')
                                            ->rows(3),

                                        TextInput::make('total')
                                            ->label('Total')
                                            ->readOnly()
                                            ->prefix('৳')
                                            ->extraInputAttributes(['class' => 'font-bold'])
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Group::make()
                            ->columnSpan(['lg' => 1])
                            ->schema([
                                Section::make('Product List')
                                    ->schema([
                                        Repeater::make('items')
                                            ->hiddenLabel()
                                            ->addable(false)
                                            ->reorderable(false)
                                            ->live()
                                            ->afterStateUpdated(fn(\Livewire\Component $livewire) => $livewire->itemsChanged())
                                            ->itemLabel(fn(array $state): string => ($state['product_name'] ?? 'Item')
                                                . (filled($state['variation_label'] ?? null) ? ' — ' . $state['variation_label'] : ''))
                                            ->columns(2)
                                            ->schema([
                                                Hidden::make('product_id'),
                                                Hidden::make('product_variation_id'),
                                                Hidden::make('product_name'),
                                                Hidden::make('variation_label'),
                                                Hidden::make('sku'),
                                                Hidden::make('installation_option_id'),
                                                Hidden::make('installation_name'),

                                                TextInput::make('unit_price')
                                                    ->label('Price')
                                                    ->numeric()
                                                    ->minValue(0)
                                                    ->prefix('৳')
                                                    ->live(onBlur: true),

                                                TextInput::make('quantity')
                                                    ->label('Qty')
                                                    ->numeric()
                                                    ->integer()
                                                    ->minValue(1)
                                                    ->live(onBlur: true),

                                                TextInput::make('installation_charge')
                                                    ->label(fn(Get $get) => filled($get('installation_name'))
                                                        ? $get('installation_name') . ' (per unit)'
                                                        : 'Installation (per unit)')
                                                    ->numeric()
                                                    ->minValue(0)
                                                    ->prefix('৳')
                                                    ->live(onBlur: true)
                                                    ->columnSpanFull(),
                                            ]),
                                    ]),
                            ]),
                    ]),

                Grid::make(['default' => 1, 'lg' => 2])
                    ->schema([
                        Section::make('Billing Information')
                            ->schema(self::addressFields('billing')),

                        Section::make('Shipping Information')
                            ->schema([
                                Checkbox::make('same_as_billing')
                                    ->label('Same as billing information')
                                    ->live(),

                                Group::make(self::addressFields('shipping'))
                                    ->visible(fn(Get $get) => !$get('same_as_billing')),
                            ]),
                    ]),
            ])
            ->statePath('data');
    }

    public static function addressFields(string $prefix): array
    {
        return [
            TextInput::make("{$prefix}.name")
                ->label('Full Name')
                ->placeholder('Full Name')
                ->required()
                ->maxLength(255),

            Grid::make(2)->schema([
                TextInput::make("{$prefix}.email")
                    ->label('Email Address')
                    ->placeholder('Email Address')
                    ->email(),

                TextInput::make("{$prefix}.phone")
                    ->label('Phone Number')
                    ->placeholder('Phone Number')
                    ->tel()
                    ->required(),

                Select::make("{$prefix}.division_id")
                    ->label('Division')
                    ->placeholder('Select Division')
                    ->options(fn() => Division::orderBy('id')->pluck('name', 'id'))
                    ->required()
                    ->live()
                    ->afterStateUpdated(function (Set $set) use ($prefix) {
                        $set("{$prefix}.city_id", null);
                        $set("{$prefix}.area_id", null);
                    }),

                Select::make("{$prefix}.city_id")
                    ->label('City')
                    ->placeholder('Select City')
                    ->options(fn(Get $get) => City::where('division_id', $get("{$prefix}.division_id"))
                        ->orderBy('name')->pluck('name', 'id'))
                    ->required()
                    ->live()
                    ->afterStateUpdated(fn(Set $set) => $set("{$prefix}.area_id", null)),

                Select::make("{$prefix}.area_id")
                    ->label('Area')
                    ->placeholder('Select Area')
                    ->options(fn(Get $get) => Area::where('city_id', $get("{$prefix}.city_id"))
                        ->orderBy('name')->pluck('name', 'id')),

                TextInput::make("{$prefix}.post_code")
                    ->label('Post Code')
                    ->placeholder('Post Code'),
            ]),

            TextInput::make("{$prefix}.address_1")
                ->label('Address 1')
                ->placeholder('Address 1'),

            TextInput::make("{$prefix}.address_2")
                ->label('Address 2')
                ->placeholder('Address 2'),
        ];
    }

    public static function customerFromBilling(array $billing): ?Customer
    {
        $phone = preg_replace('/\D+/', '', (string) ($billing['phone'] ?? ''));

        if (str_starts_with($phone, '880')) {
            $phone = '0' . substr($phone, 3);
        }

        if (!preg_match('/^01[3-9]\d{8}$/', $phone)) {
            return null;
        }

        $customer = Customer::where('phone', $phone)->first();

        if ($customer) {
            return $customer;
        }

        $email = $billing['email'] ?? null;

        if (!filled($email) || Customer::where('email', $email)->exists()) {
            $email = null;
        }

        return Customer::create([
            'name' => $billing['name'] ?? $phone,
            'phone' => $phone,
            'email' => $email,
        ]);
    }
    /* ---------- submit ---------- */

    public function submit(): void
    {
        $state = $this->form->getState();

        if (empty($state['items'])) {
            Notification::make()->title('Add at least one product to the order')->danger()->send();

            return;
        }

        $billing = $state['billing'];
        $shipping = ($state['same_as_billing'] ?? true) ? $billing : $state['shipping'];
        $deliveryType = DeliveryType::find($state['delivery_type_id'] ?? null);
        $order = null;

        DB::transaction(function () use ($state, $billing, $shipping, $deliveryType, &$order) {
            $customerId = $state['customer_id'] ?? null;

            if (!$customerId) {
                $customerId = self::customerFromBilling($billing)?->id;
            }

            $order = Order::create([
                'code' => Order::generateCode(),
                'customer_id' => $customerId,
                'source' => $state['source'],
                'status' => $state['status'],
                'care_by' => auth()->id(),
                'billing' => $billing,
                'shipping' => $shipping,
                'shipping_city_id' => $shipping['city_id'] ?? null,
                'shipping_area_id' => $shipping['area_id'] ?? null,
                'delivery_type_id' => $deliveryType?->id,
                'delivery_type_name' => $deliveryType?->name,
                'shipping_total' => (float) ($state['shipping_total'] ?? 0),
                'extra_charge' => (float) ($state['extra_charge'] ?? 0),
                'discount' => (float) ($state['discount'] ?? 0),
                'delivery_instruction' => $state['delivery_instruction'] ?? null,
            ]);

            foreach ($state['items'] as $item) {
                $order->items()->create([
                    'product_id' => $item['product_id'] ?? null,
                    'product_variation_id' => $item['product_variation_id'] ?? null,
                    'product_name' => $item['product_name'],
                    'variation_label' => $item['variation_label'] ?? null,
                    'sku' => $item['sku'] ?? null,
                    'unit_price' => (float) $item['unit_price'],
                    'quantity' => (int) $item['quantity'],
                    'installation_option_id' => $item['installation_option_id'] ?? null,
                    'installation_name' => $item['installation_name'] ?? null,
                    'installation_charge' => (float) ($item['installation_charge'] ?? 0),
                ]);
            }

            $order->recalculate();

            $order->histories()->create([
                'user_id' => auth()->id(),
                'action' => 'Order created',
            ]);
        });

        Notification::make()->title('Order ' . $order->code . ' created')->success()->send();

        $this->redirect(OrderResource::getUrl());
    }
}
