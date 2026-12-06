<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use App\Models\RewardSetting;
use App\Services\CartService;
use App\Support\ImageVariants;
use Awcodes\Curator\Models\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index(CartService $cart)
    {
        $lines = $cart->lines();

        return view('cart.index', [
            'lines' => $lines,
            'totals' => $cart->totals($lines),
            'offers' => $this->offers(array_column($lines, 'product_id')),
        ]);
    }

    public function add(Request $request, CartService $cart): JsonResponse
    {
        // Guests must login first, then they come back to the page they were on.
        if (! Auth::guard('customer')->check()) {
            session()->put('url.intended', url()->previous());

            return response()->json(['ok' => false, 'login' => route('login'), 'message' => 'Please login first'], 401);
        }

        $data = $request->validate([
            'product_id' => ['required', 'integer'],
            'variation_id' => ['nullable', 'integer'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
            'installation_id' => ['nullable', 'integer'],
        ]);

        $product = Product::with('variations')
            ->where('status', '!=', 'draft')
            ->find($data['product_id']);

        if (! $product) {
            return response()->json(['ok' => false, 'message' => 'Product not found'], 422);
        }

        $variationId = (int) ($data['variation_id'] ?? 0);

        if ($product->variations->isNotEmpty()) {
            $variation = $variationId
                ? $product->variations->firstWhere('id', $variationId)
                : ($product->variations->firstWhere('is_default', true) ?? $product->variations->first());

            if (! $variation) {
                return response()->json(['ok' => false, 'message' => 'Please choose an option'], 422);
            }

            $variationId = (int) $variation->id;
            $source = $variation;
        } else {
            $variationId = 0;
            $source = $product;
        }

        if (str_contains(strtolower((string) $source->stock_status), 'out')) {
            return response()->json(['ok' => false, 'message' => 'This product is out of stock'], 422);
        }

        $cart->add($product->id, $variationId, (int) ($data['quantity'] ?? 1), $data['installation_id'] ?? null);

        return response()->json(['ok' => true, 'count' => $cart->count(), 'message' => 'Added to cart']);
    }

    public function update(Request $request, string $key, CartService $cart): JsonResponse
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:99']]);

        $cart->setQuantity($key, (int) $data['quantity']);

        return response()->json(['ok' => true, 'count' => $cart->count()]);
    }

    public function installation(Request $request, string $key, CartService $cart): JsonResponse
    {
        $data = $request->validate(['installation_id' => ['nullable', 'integer']]);

        $cart->setInstallation($key, $data['installation_id'] ?? null);

        return response()->json(['ok' => true]);
    }

    public function remove(string $key, CartService $cart): JsonResponse
    {
        $cart->remove($key);

        return response()->json(['ok' => true, 'count' => $cart->count()]);
    }

    public function points(Request $request, CartService $cart): JsonResponse
    {
        $customer = Auth::guard('customer')->user();

        if (! $customer) {
            session()->put('url.intended', url()->previous());

            return response()->json(['ok' => false, 'login' => route('login'), 'message' => 'Please login first'], 401);
        }

        $points = (int) preg_replace('/\D+/', '', (string) $request->input('points', 0));

        if ($points <= 0) {
            session()->forget('cart.points');

            return response()->json(['ok' => true]);
        }

        $setting = RewardSetting::current();
        $rate = (float) $setting->taka_per_point;
        $balance = (int) $customer->points;
        $min = (float) $setting->min_redeem_points;
        $subtotal = (float) collect($cart->lines())->sum('subtotal');

        $error = null;

        if ($rate <= 0) {
            $error = 'Reward points cannot be used right now.';
        } elseif ($balance <= 0) {
            $error = 'You have no reward points to use.';
        } elseif ($points > $balance) {
            $error = 'You only have '.number_format($balance).' points.';
        } elseif ($min > 0 && $points < $min) {
            $error = 'Minimum '.number_format($min).' points are required to redeem.';
        } elseif ($points > (int) floor($subtotal / $rate)) {
            $error = 'You can use up to '.number_format((int) floor($subtotal / $rate)).' points on this order.';
        } elseif ((int) floor(round($points * $rate, 6)) < 1) {
            $error = 'Enter at least '.number_format((int) ceil(round(1 / $rate, 6))).' points to get ৳1 off.';
        }

        if ($error) {
            return response()->json(['ok' => false, 'message' => $error], 422);
        }

        session()->put('cart.points', $points);

        return response()->json(['ok' => true]);
    }

    /**
     * "Offer products only for you": the biggest discounts first, 5 cards.
     */
    private function offers(array $excludeIds, int $limit = 5): array
    {
        $products = Product::with(['variations', 'image'])
            ->where('status', '!=', 'draft')
            ->whereNotIn('id', $excludeIds)
            ->latest()
            ->limit(40)
            ->get();

        if ($products->isEmpty()) {
            return [];
        }

        $firstIds = $products->mapWithKeys(function ($p) {
            $g = collect($p->gallery ?? [])->first();

            return [$p->id => is_array($g) ? ($g['id'] ?? null) : $g];
        });
        $media = Media::whereIn('id', $firstIds->filter()->all())->get()->keyBy('id');

        $ratings = Review::whereIn('product_id', $products->pluck('id'))
            ->where('status', 'approved')
            ->selectRaw('product_id, AVG(rating) as a, COUNT(*) as c')
            ->groupBy('product_id')
            ->get()
            ->keyBy('product_id');

        return $products->map(function ($p) use ($firstIds, $media, $ratings) {
            $default = $p->variations->firstWhere('is_default', true) ?? $p->variations->first();
            $source = $default ?: $p;

            $regular = (float) ($source->regular_price ?? $p->regular_price);
            $sale = $source->sale_price !== null ? (float) $source->sale_price : null;
            $onSale = $sale !== null && $sale > 0 && $sale < $regular;
            $rating = $ratings->get($p->id);

            return [
                'id' => $p->id,
                'variation_id' => $default?->id ?? 0,
                'name' => $p->name,
                'url' => route('product.show', $p->slug),
                'image' => ($firstIds[$p->id] ? ImageVariants::url($media->get($firstIds[$p->id]), 600) : null) ?: ImageVariants::url($p->image, 600),
                'price' => $onSale ? $sale : $regular,
                'regular' => $regular,
                'onSale' => $onSale,
                'discount' => $onSale && $regular > 0 ? (int) round(($regular - $sale) / $regular * 100) : 0,
                'in_stock' => ! str_contains(strtolower((string) $source->stock_status), 'out'),
                'rating' => $rating ? round((float) $rating->a, 1) : 0,
                'reviews' => $rating ? (int) $rating->c : 0,
            ];
        })
            ->sortByDesc('discount')
            ->take($limit)
            ->values()
            ->all();
    }
}
