<?php

namespace App\Http\Controllers;

use App\Enums\OrderSource;
use App\Enums\OrderStatus;
use App\Mail\OrderMail;
use App\Models\Area;
use App\Models\City;
use App\Models\CustomerAddress;
use App\Models\DeliveryType;
use App\Models\Division;
use App\Models\Order;
use App\Models\Product;
use App\Services\CartService;
use App\Services\RewardPoints;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function index(CartService $cart)
    {
        $customer = Auth::guard('customer')->user();

        if (! $customer) {
            session()->put('url.intended', route('checkout.index'));

            return redirect()->route('login');
        }

        $lines = $cart->lines();

        if (! $lines) {
            return redirect()->route('cart.index');
        }

        $addresses = CustomerAddress::where('customer_id', $customer->id)->orderBy('id')->get();

        $divisionNames = Division::pluck('name', 'id');
        $cityNames = City::whereIn('id', $addresses->pluck('city_id')->filter()->all())->pluck('name', 'id');
        $areaNames = Area::whereIn('id', $addresses->pluck('area_id')->filter()->all())->pluck('name', 'id');

        $rows = $addresses->map(fn ($a) => [
            'id' => $a->id,
            'name' => $a->name,
            'phone' => $a->phone,
            'label' => strtolower((string) ($a->label ?: 'home')),
            'address' => $a->address,
            'division_id' => $a->division_id,
            'city_id' => $a->city_id,
            'area_id' => $a->area_id,
            'full' => collect([
                $a->address,
                $areaNames[$a->area_id] ?? null,
                $cityNames[$a->city_id] ?? null,
                $divisionNames[$a->division_id] ?? null,
            ])->filter()->implode(', '),
        ])->values()->all();

        $selected = (int) session('checkout.address_id');

        if (! collect($rows)->contains('id', $selected)) {
            $selected = (int) ($rows[0]['id'] ?? 0);
            session()->put('checkout.address_id', $selected);
        }

        $selectedCity = (int) (collect($rows)->firstWhere('id', $selected)['city_id'] ?? 0);
        $deliveryOptions = $this->deliveryOptions($lines, $selectedCity);

        return view('checkout.index', [
            'customer' => $customer,
            'lines' => $lines,
            'totals' => $cart->totals($lines, true),
            'addresses' => $rows,
            'selected' => $selected,
            'divisions' => Division::orderBy('name')->get(['id', 'name']),
            'deliveryOptions' => $deliveryOptions,
        ]);
    }

    /* ---------------- address book ---------------- */

    public function store(Request $request): JsonResponse
    {
        $customer = $this->customerOrFail();
        $data = $this->validated($request);

        $address = new CustomerAddress;
        $address->forceFill($data + ['customer_id' => $customer->id])->save();

        session()->put('checkout.address_id', $address->id);

        return response()->json(['ok' => true]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $customer = $this->customerOrFail();
        $address = CustomerAddress::where('customer_id', $customer->id)->findOrFail($id);

        $address->forceFill($this->validated($request))->save();

        session()->put('checkout.address_id', $address->id);

        return response()->json(['ok' => true]);
    }

    public function destroy(int $id): JsonResponse
    {
        $customer = $this->customerOrFail();

        CustomerAddress::where('customer_id', $customer->id)->where('id', $id)->delete();

        if ((int) session('checkout.address_id') === $id) {
            session()->forget('checkout.address_id');
        }

        return response()->json(['ok' => true]);
    }

    public function select(int $id): JsonResponse
    {
        $customer = $this->customerOrFail();

        if (CustomerAddress::where('customer_id', $customer->id)->where('id', $id)->exists()) {
            session()->put('checkout.address_id', $id);
        }

        return response()->json(['ok' => true]);
    }

    public function cities(int $division): JsonResponse
    {
        return response()->json(
            City::where('division_id', $division)->orderBy('name')->get(['id', 'name'])
        );
    }

    public function areas(int $city): JsonResponse
    {
        return response()->json(
            Area::where('city_id', $city)->orderBy('name')->get(['id', 'name'])
        );
    }

    /* ---------------- step 2: delivery -> payment ---------------- */

    public function delivery(Request $request, CartService $cart): JsonResponse
    {
        $customer = $this->customerOrFail();

        $data = $request->validate([
            'delivery_type_id' => ['required', 'integer'],
            'instruction' => ['nullable', 'string', 'max:500'],
        ], [
            'delivery_type_id.required' => 'Please choose a delivery method.',
        ]);

        $lines = $cart->lines();

        if (! $lines) {
            return $this->fail('Your cart is empty.');
        }

        foreach ($lines as $line) {
            if (! $line['in_stock']) {
                return $this->fail($line['name'].' is out of stock. Please remove it from your cart.');
            }
        }

        $address = CustomerAddress::where('customer_id', $customer->id)->find((int) session('checkout.address_id'));

        if (! $address) {
            return $this->fail('Please select or add a shipping address.');
        }

        $option = collect($this->deliveryOptions($lines, (int) $address->city_id))
            ->firstWhere('id', (int) $data['delivery_type_id']);

        if (! $option) {
            return $this->fail('This delivery method is not available for your address and cart.');
        }

        session()->put('checkout.delivery_type_id', (int) $option['id']);
        session()->put('checkout.instruction', (string) ($data['instruction'] ?? ''));

        return response()->json(['ok' => true, 'redirect' => route('checkout.payment')]);
    }

    public function payment(CartService $cart)
    {
        $customer = Auth::guard('customer')->user();

        if (! $customer) {
            session()->put('url.intended', route('checkout.index'));

            return redirect()->route('login');
        }

        $lines = $cart->lines();

        if (! $lines) {
            return redirect()->route('cart.index');
        }

        $address = CustomerAddress::where('customer_id', $customer->id)->find((int) session('checkout.address_id'));

        $option = $address
            ? collect($this->deliveryOptions($lines, (int) $address->city_id))
                ->firstWhere('id', (int) session('checkout.delivery_type_id'))
            : null;

        if (! $address || ! $option) {
            return redirect()->route('checkout.index');
        }

        return view('checkout.payment', [
            'customer' => $customer,
            'lines' => $lines,
            'totals' => $cart->totals($lines, true),
            'option' => $option,
            'instruction' => (string) session('checkout.instruction', ''),
        ]);
    }

    /* ---------------- place the order ---------------- */

    public function place(Request $request, CartService $cart): JsonResponse
    {
        $customer = $this->customerOrFail();

        $data = $request->validate([
            'delivery_type_id' => ['required', 'integer'],
            'instruction' => ['nullable', 'string', 'max:500'],
            'payment_method' => ['required', 'in:cod,card_on_delivery'],
            'agree' => ['accepted'],
        ], [
            'delivery_type_id.required' => 'Please choose a delivery method.',
            'payment_method.required' => 'Please select a payment method.',
            'payment_method.in' => 'Please select a valid payment method.',
            'agree.accepted' => 'Please agree to the terms to continue.',
        ]);

        $lines = $cart->lines();

        if (! $lines) {
            return $this->fail('Your cart is empty.');
        }

        foreach ($lines as $line) {
            if (! $line['in_stock']) {
                return $this->fail($line['name'].' is out of stock. Please remove it from your cart.');
            }
        }

        $address = CustomerAddress::where('customer_id', $customer->id)->find((int) session('checkout.address_id'));

        if (! $address) {
            return $this->fail('Please select or add a shipping address.');
        }

        $option = collect($this->deliveryOptions($lines, (int) $address->city_id))
            ->firstWhere('id', (int) $data['delivery_type_id']);

        if (! $option) {
            return $this->fail('This delivery method is not available for your address and cart.');
        }

        $totals = $cart->totals($lines, true);
        $pointsUsed = (int) $totals['points_used'];
        $pointsAmount = (float) $totals['points'];
        $couponAmount = (float) $totals['coupon_discount'];
        $offerAmount = (float) $totals['offer_discount'];
        $couponCode = $couponAmount > 0 ? $totals['coupon_code'] : null;

        $products = Product::with('variations')
            ->whereIn('id', array_column($lines, 'product_id'))
            ->get()
            ->keyBy('id');

        $person = [
            'name' => $address->name,
            'email' => $customer->email ?? null,
            'phone' => $address->phone,
            'division_id' => $address->division_id,
            'city_id' => $address->city_id,
            'area_id' => $address->area_id,
            'post_code' => null,
            'address_1' => $address->address,
        ];

        $order = DB::transaction(function () use ($customer, $lines, $products, $person, $option, $data, $address, $pointsUsed, $pointsAmount, $couponAmount, $couponCode, $offerAmount) {
            $order = Order::create([
                'code' => Order::generateCode(),
                'customer_id' => $customer->id,
                'source' => $this->websiteSource(),
                'status' => OrderStatus::Processing,
                'billing' => $person,
                'shipping' => $person,
                'shipping_city_id' => $address->city_id,
                'shipping_area_id' => $address->area_id,
                'delivery_type_id' => $option['id'],
                'delivery_type_name' => $option['name'],
                'subtotal' => 0,
                'shipping_total' => $option['charge'],
                'installation_total' => 0,
                'extra_charge' => 0,
                'discount' => $pointsAmount + $couponAmount + $offerAmount,
                'total' => 0,
                'delivery_instruction' => $data['instruction'] ?? null,
            ]);

            foreach ($lines as $line) {
                $product = $products->get($line['product_id']);
                $variation = $line['variation_id'] ? $product?->variations->firstWhere('id', $line['variation_id']) : null;

                $order->items()->create([
                    'product_id' => $line['product_id'],
                    'product_variation_id' => $line['variation_id'] ?: null,
                    'product_name' => $line['name'],
                    'variation_label' => $line['variant'],
                    'sku' => $variation?->sku ?? $product?->sku,
                    'warranty_summary' => $this->warrantyText($product),
                    'unit_price' => $line['price'],
                    'quantity' => $line['quantity'],
                    'installation_option_id' => $line['install_id'],
                    'installation_name' => collect($line['install_options'])->firstWhere('id', $line['install_id'])['name'] ?? null,
                    'installation_charge' => $line['install_charge'],
                ]);
            }

            $order->recalculate();

            if ($pointsUsed > 0) {
                RewardPoints::spend($customer, $order, $pointsUsed);
            }

            $order->forceFill(['payment_method' => $data['payment_method']])->save();
            $order->forceFill(['coupon_code' => $couponCode, 'coupon_discount' => $couponAmount, 'checkout_discount' => $offerAmount])->save();

            $methodName = $data['payment_method'] === 'cod' ? 'Cash on Delivery' : 'Card on Delivery';

            try {
                $order->histories()->create(['user_id' => null, 'action' => 'Order placed from website ('.$methodName.')']);
            } catch (\Throwable $e) {
                // history is optional; never block the order
            }

            return $order;
        });

        $cart->clear();
        session()->forget(['cart.points', 'cart.coupon']);
        session()->forget(['checkout.address_id', 'checkout.delivery_type_id', 'checkout.instruction']);

        try {
            $order->load(['items', 'customer', 'shippingCity', 'shippingArea']);

            if ($order->customer?->email) {
                Mail::to($order->customer->email)->queue(new OrderMail($order));
            }

            if ($alert = config('sadik.order_alert_email')) {
                Mail::to($alert)->queue(new OrderMail($order, true));
            }
        } catch (\Throwable $e) {
            report($e); // a mail problem must never block an order
        }

        return response()->json(['ok' => true, 'redirect' => route('checkout.success', $order->code)]);
    }

    public function success(string $code)
    {
        $customer = Auth::guard('customer')->user();

        if (! $customer) {
            return redirect()->route('login');
        }

        $order = Order::with('items')
            ->where('code', $code)
            ->where('customer_id', $customer->id)
            ->firstOrFail();

        $s = (array) $order->shipping;

        $addressLine = collect([
            $s['address_1'] ?? null,
            ! empty($s['area_id']) ? Area::find($s['area_id'])?->name : null,
            ! empty($s['city_id']) ? City::find($s['city_id'])?->name : null,
            ! empty($s['division_id']) ? Division::find($s['division_id'])?->name : null,
        ])->filter()->implode(', ');

        return view('checkout.success', [
            'order' => $order,
            'shippingName' => $s['name'] ?? '',
            'shippingPhone' => $s['phone'] ?? '',
            'addressLine' => $addressLine,
        ]);
    }

    /* ---------------- helpers ---------------- */

    /**
     * Delivery types that are active, cover the address city, and are enabled
     * for every product in the cart. Charge = sum of each item's charge x quantity.
     */
    private function deliveryOptions(array $lines, int $cityId): array
    {
        if (! $cityId || ! $lines) {
            return [];
        }

        $types = DeliveryType::where('status', 'active')
            ->whereHas('cities', fn ($q) => $q->where('cities.id', $cityId))
            ->orderBy('id')
            ->get();

        if ($types->isEmpty()) {
            return [];
        }

        $products = Product::whereIn('id', array_column($lines, 'product_id'))->get()->keyBy('id');
        $options = [];

        foreach ($types as $type) {
            $charge = 0.0;
            $ok = true;

            foreach ($lines as $line) {
                $config = data_get($products->get($line['product_id'])?->delivery_charges, (string) $type->id);

                if (! ($config['enabled'] ?? false)) {
                    $ok = false;
                    break;
                }

                $charge += (float) ($config['charge'] ?? 0) * (int) $line['quantity'];
            }

            if ($ok) {
                $options[] = ['id' => $type->id, 'name' => $type->name, 'charge' => $charge];
            }
        }

        return $options;
    }

    private function websiteSource(): OrderSource
    {
        foreach (OrderSource::cases() as $case) {
            if (stripos($case->name.' '.$case->value, 'web') !== false) {
                return $case;
            }
        }

        return OrderSource::cases()[0];
    }

    /** The product's warranty text as one plain line, for the invoice. */
    private function warrantyText(?Product $product): ?string
    {
        $html = (string) $product?->warranty_description;
        $html = preg_replace('/<\/(p|li|div)>|<br\s*\/?>/i', ' ', $html);
        $text = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($html))));

        return $text !== '' ? Str::limit($text, 250, '') : null;
    }

    private function fail(string $message): JsonResponse
    {
        return response()->json(['ok' => false, 'message' => $message], 422);
    }

    private function customerOrFail()
    {
        $customer = Auth::guard('customer')->user();

        abort_unless($customer, 401);

        return $customer;
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string'],
            'address' => ['required', 'string', 'max:255'],
            'division_id' => ['required', 'integer'],
            'city_id' => ['required', 'integer'],
            'area_id' => ['required', 'integer'],
            'label' => ['required', 'in:home,office,partner,other'],
        ], [
            'name.required' => 'Please enter your full name.',
            'phone.required' => 'Please enter your mobile number.',
            'address.required' => 'Please enter your street address.',
            'division_id.required' => 'Please select a division.',
            'city_id.required' => 'Please select a city.',
            'area_id.required' => 'Please select an area.',
        ]);

        $data['phone'] = preg_replace('/\D+/', '', $data['phone']);

        if (! preg_match('/^01\d{9}$/', $data['phone'])) {
            throw ValidationException::withMessages(['phone' => 'Enter a valid 11-digit mobile number (01XXXXXXXXX).']);
        }

        if (! City::where('id', $data['city_id'])->where('division_id', $data['division_id'])->exists()) {
            throw ValidationException::withMessages(['city_id' => 'This city is not in the selected division.']);
        }

        if (! Area::where('id', $data['area_id'])->where('city_id', $data['city_id'])->exists()) {
            throw ValidationException::withMessages(['area_id' => 'This area is not in the selected city.']);
        }

        return $data;
    }
}
