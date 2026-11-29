<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use App\Models\Review;
use App\Services\ReviewImages;
use Awcodes\Curator\Models\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CustomerReviewController extends Controller
{
    /** Change to 'approved' to publish reviews instantly without admin approval. */
    private const NEW_REVIEW_STATUS = 'pending';

    private const PER_PAGE = 5;

    public function index(Request $request)
    {
        $customer = Auth::guard('customer')->user();

        $reviews = Review::where('customer_id', $customer->id)
            ->with('product')
            ->latest()
            ->latest('id')
            ->simplePaginate(self::PER_PAGE)
            ->withQueryString();

        $mediaIds = $reviews->getCollection()
            ->flatMap(fn($r) => $r->images ?? [])
            ->unique()
            ->all();

        $media = Media::whereIn('id', $mediaIds)->get()->keyBy('id');

        if ($request->ajax()) {
            return response()->json([
                'html' => view('account.partials.review-items', compact('reviews', 'media'))->render(),
                'next' => $reviews->nextPageUrl(),
            ]);
        }

        return view('account.reviews', [
            'customer' => $customer,
            'reviews' => $reviews,
            'media' => $media,
            'total' => Review::where('customer_id', $customer->id)->count(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $customer = Auth::guard('customer')->user();

        $data = $request->validateWithBag('review', [
            'order_item_id' => ['required', 'integer'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['required', 'string', 'min:5', 'max:2000'],
            'images' => ['nullable', 'array', 'max:5'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'rating.required' => 'Please choose a star rating.',
            'comment.required' => 'Please write your review.',
            'comment.min' => 'Your review is too short.',
            'images.max' => 'You can add up to 5 images.',
            'images.*.image' => 'Only JPG, PNG or WEBP images are allowed.',
            'images.*.max' => 'Each image must be under 4 MB.',
        ]);

        $itemId = (int) $data['order_item_id'];

        // The item must belong to one of THIS customer's DELIVERED orders.
        $owned = $customer->orders()
            ->where('status', 'delivered')
            ->whereHas('items', fn($q) => $q->whereKey($itemId))
            ->exists();

        $item = $owned ? OrderItem::find($itemId) : null;

        if (!$item || !$item->product_id) {
            return back()->withInput()->withErrors(
                ['review' => 'You can only review products from your delivered orders.'],
                'review'
            );
        }

        if (Review::where('order_item_id', $item->id)->exists()) {
            return back()->withInput()->withErrors(
                ['review' => 'You have already reviewed this product.'],
                'review'
            );
        }

        DB::transaction(function () use ($request, $customer, $item, $data) {
            $mediaIds = collect($request->file('images', []))
                ->map(fn($file) => ReviewImages::store($file))
                ->values()
                ->all();

            Review::create([
                'product_id' => $item->product_id,
                'customer_id' => $customer->id,
                'order_item_id' => $item->id,
                'customer_name' => $customer->name,
                'comment' => $data['comment'],
                'rating' => (int) $data['rating'],
                'status' => self::NEW_REVIEW_STATUS,
                'images' => $mediaIds ?: null,
            ]);
        });

        $message = self::NEW_REVIEW_STATUS === 'approved'
            ? 'Thank you! Your review has been published.'
            : 'Thank you! Your review was submitted and will appear after approval.';

                // Reviews sent from the product page return to that page.
        $redirect = $request->input('from') === 'product'
            ? redirect()->back()
            : redirect()->route('account.orders');

        return $redirect->with('status', $message);
    }
}
