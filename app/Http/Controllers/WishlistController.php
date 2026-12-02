<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Awcodes\Curator\Models\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $customer = Auth::guard('customer')->user();

        $saved = Wishlist::where('customer_id', $customer->id)->latest('id')->get();

        $products = Product::with(['variations', 'image'])
            ->whereIn('id', $saved->pluck('product_id'))
            ->where('status', '!=', 'draft')
            ->get()
            ->keyBy('id');

        $firstIds = $products->map(function ($p) {
            $g = collect($p->gallery ?? [])->first();

            return is_array($g) ? ($g['id'] ?? null) : $g;
        });
        $media = Media::whereIn('id', $firstIds->filter()->all())->get()->keyBy('id');

        $rows = $saved->map(function ($w) use ($products, $firstIds, $media) {
            $p = $products->get($w->product_id);

            if (! $p) {
                return null;
            }

            $default = $p->variations->firstWhere('is_default', true) ?? $p->variations->first();
            $source = $default ?: $p;

            $regular = (float) ($source->regular_price ?? $p->regular_price);
            $sale = $source->sale_price !== null ? (float) $source->sale_price : null;
            $onSale = $sale !== null && $sale > 0 && $sale < $regular;

            return [
                'id' => $p->id,
                'name' => $p->name,
                'url' => route('product.show', $p->slug),
                'image' => ($firstIds[$p->id] ? $media->get($firstIds[$p->id])?->url : null) ?: $p->image?->url,
                'price' => $onSale ? $sale : $regular,
                'regular' => $regular,
                'onSale' => $onSale,
                'in_stock' => ! str_contains(strtolower((string) $source->stock_status), 'out'),
            ];
        })->filter()->values();

        return view('account.wishlist', [
            'customer' => $customer,
            'items' => $rows,
        ]);
    }

    public function toggle(Request $request): JsonResponse
    {
        $customer = Auth::guard('customer')->user();

        if (! $customer) {
            session()->put('url.intended', url()->previous());

            return response()->json(['ok' => false, 'login' => route('login'), 'message' => 'Please login first'], 401);
        }

        $data = $request->validate(['product_id' => ['required', 'integer']]);

        $product = Product::where('status', '!=', 'draft')->find($data['product_id']);

        if (! $product) {
            return response()->json(['ok' => false, 'message' => 'Product not found'], 422);
        }

        $row = Wishlist::where('customer_id', $customer->id)->where('product_id', $product->id)->first();

        if ($row) {
            $row->delete();
            $wished = false;
        } else {
            Wishlist::create(['customer_id' => $customer->id, 'product_id' => $product->id]);
            $wished = true;
        }

        return response()->json([
            'ok' => true,
            'wished' => $wished,
            'count' => Wishlist::where('customer_id', $customer->id)->count(),
            'message' => $wished ? 'Added to wishlist' : 'Removed from wishlist',
        ]);
    }
}
