<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use App\Services\RewardPoints;
use App\Support\CustomerOrderStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class CustomerOrderController extends Controller
{
    public function index(Request $request)
    {
        $customer = Auth::guard('customer')->user();

        $orders = $customer->orders()->with('items')->get();

        $ongoing = $orders->filter(fn ($o) => CustomerOrderStatus::isOngoing($o))->values();
        $past = $orders->reject(fn ($o) => CustomerOrderStatus::isOngoing($o))->values();

        $tab = $request->query('tab') === 'cancelled' ? 'cancelled' : 'all';

        if ($tab === 'cancelled') {
            $past = $past->filter(fn ($o) => CustomerOrderStatus::value($o) === 'cancelled')->values();
        }

        return view('account.orders', [
            'customer' => $customer,
            'ongoing' => $ongoing,
            'past' => $past,
            'tab' => $tab,
            'products' => $this->products($orders),
            'reviewed' => Review::where('customer_id', $customer->id)->pluck('order_item_id')->filter()->all(),
        ]);
    }

    public function show(string $code)
    {
        $customer = Auth::guard('customer')->user();

        $order = $customer->orders()
            ->where('code', $code)
            ->with(['items', 'payments', 'shippingCity', 'shippingArea'])
            ->firstOrFail();

        return view('account.order-show', [
            'customer' => $customer,
            'order' => $order,
            'products' => $this->products(collect([$order])),
            'rewardPoints' => RewardPoints::pointsFor($order),
        ]);
    }

    private function products(Collection $orders): Collection
    {
        $ids = $orders->flatMap(fn ($o) => $o->items->pluck('product_id'))->filter()->unique();

        return Product::with('brand')->whereIn('id', $ids)->get()->keyBy('id');
    }
}
