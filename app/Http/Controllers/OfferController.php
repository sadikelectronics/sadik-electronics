<?php

namespace App\Http\Controllers;

use App\Models\Offer;
use App\Models\Product;
use Awcodes\Curator\Models\Media;
use Illuminate\Http\Request;

class OfferController extends Controller
{
    public function index()
    {
        $offers = Offer::where('status', 'active')
            ->with('image')
            ->orderBy('sort')
            ->orderByDesc('starts_at')
            ->get();

        return view('offers.index', ['offers' => $offers]);
    }

    public function show(Request $request, string $slug)
    {
        $offer = Offer::with('banner')
            ->where('slug', $slug)
            ->firstOrFail();

        $sort = $request->query('sort', 'default');

        $effective = 'CASE WHEN products.sale_price IS NOT NULL AND products.sale_price > 0 AND products.sale_price < products.regular_price THEN products.sale_price ELSE products.regular_price END';

        $with = ['variations'];
        if (method_exists(Product::class, 'reviews')) {
            $with[] = 'reviews';
        }

        $query = $offer->products()->with($with)->where('products.status', '!=', 'draft');

        match ($sort) {
            'price_asc' => $query->reorder()->orderByRaw($effective . ' asc'),
            'price_desc' => $query->reorder()->orderByRaw($effective . ' desc'),
            'newest' => $query->reorder()->orderByDesc('products.id'),
            'name' => $query->reorder()->orderBy('products.name'),
            default => null,
        };

        $products = $query->paginate(20)->withQueryString();

        // Thumbnails: first gallery item (Curator media id) for each product, loaded in one query
        $mediaIds = $products->getCollection()
            ->map(fn($p) => is_array($p->gallery) ? ($p->gallery[0] ?? null) : null)
            ->filter(fn($v) => is_numeric($v))
            ->unique()
            ->values();

        $media = $mediaIds->isEmpty() ? collect() : Media::whereIn('id', $mediaIds)->get()->keyBy('id');

        $timerOn = $offer->show_timer && $offer->starts_at->isPast() && $offer->ends_at->isFuture();

        return view('offers.show', [
            'offer' => $offer,
            'products' => $products,
            'media' => $media,
            'sort' => $sort,
            'timerOn' => $timerOn,
            'ended' => $offer->ends_at->isPast(),
        ]);
    }
}
