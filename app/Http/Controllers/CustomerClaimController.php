<?php

namespace App\Http\Controllers;

use App\Models\OrderClaim;
use App\Services\ClaimMailer;
use App\Services\ReviewImages;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CustomerClaimController extends Controller
{
    public const CANCEL_REASONS = [
        'Ordered by mistake',
        'Found a better price elsewhere',
        'Want to change product / quantity',
        'Delivery is taking too long',
        'Other',
    ];

    public const CLAIM_REASONS = [
        'return' => ['Not as described', 'Product Demaged', 'Other'],
        'warranty' => ['Not working / dead', 'Stopped working after some time', 'Performance problem', 'Other'],
        'wrong_item' => ['Wrong product received', 'Damaged in delivery', 'Missing parts / accessories', 'Other'],
    ];

    public function claim(Request $request, string $code): RedirectResponse
    {
        $customer = Auth::guard('customer')->user();

        $order = $customer->orders()->where('code', $code)->with('items')->firstOrFail();

        $data = $request->validateWithBag('return', [
            'order_item_id' => ['required', 'integer'],
            'type' => ['required', 'in:return,warranty,wrong_item'],
            'reason' => ['required', 'string', 'max:120'],
            'details' => ['required', 'string', 'min:10', 'max:1500'],
            'images' => ['nullable', 'array', 'max:5'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:1024', 'required'],
        ], [
            'order_item_id.required' => 'Please choose the product.',
            'type.required' => 'Please choose the claim type.',
            'reason.required' => 'Please choose a reason.',
            'details.required' => 'Please describe the problem.',
            'details.min' => 'Please describe the problem in a little more detail.',
            'images.max' => 'You can add up to 5 photos.',
            'images.*.image' => 'Only JPG, PNG or WEBP images are allowed.',
            'images.*.max' => 'Each photo must be under 1 MB.',
        ]);

        if (! $order->canClaim()) {
            return back()->with('claim_error', 'Claims can only be made on delivered orders.');
        }

        $item = $order->items->firstWhere('id', (int) $data['order_item_id']);

        if (! $item) {
            return back()->withInput()->withErrors(['order_item_id' => 'Please choose a product from this order.'], 'return');
        }

        if (! in_array($data['reason'], self::CLAIM_REASONS[$data['type']], true)) {
            return back()->withInput()->withErrors(['reason' => 'Please choose a reason from the list.'], 'return');
        }

        $open = OrderClaim::where('order_item_id', $item->id)
            ->where('type', $data['type'])
            ->where('status', 'pending')
            ->exists();

        if ($open) {
            return back()->with('claim_error', 'You already have a pending request for this product.');
        }

        $claim = DB::transaction(function () use ($request, $customer, $order, $item, $data) {
            $mediaIds = collect($request->file('images', []))
                ->map(fn ($file) => ReviewImages::store($file))
                ->values()
                ->all();

            $claim = OrderClaim::create([
                'order_id' => $order->id,
                'customer_id' => $customer->id,
                'order_item_id' => $item->id,
                'type' => $data['type'],
                'reason' => $data['reason'],
                'details' => $data['details'],
                'images' => $mediaIds ?: null,
                'status' => 'pending',
            ]);

            $order->histories()->create([
                'user_id' => null,
                'action' => $claim->typeLabel().' requested by customer',
                'meta' => ['note' => $item->product_name.' — '.$data['reason'], 'claim_id' => $claim->id],
            ]);

            return $claim;
        });
        ClaimMailer::staff($claim);

        return back()->with('claim_status', 'Your '.strtolower($claim->typeLabel()).' was submitted. We will review it and contact you soon.');
    }

    public function cancel(Request $request, string $code): RedirectResponse
    {
        $customer = Auth::guard('customer')->user();

        $order = $customer->orders()->where('code', $code)->firstOrFail();

        $data = $request->validateWithBag('claim', [
            'reason' => ['required', 'in:'.implode(',', self::CANCEL_REASONS)],
            'details' => ['nullable', 'string', 'max:1000'],
        ], [
            'reason.required' => 'Please choose a reason.',
            'reason.in' => 'Please choose a reason from the list.',
        ]);

        if (! $order->canRequestCancel()) {
            return back()->with('claim_error', 'This order can no longer be cancelled online. Please contact us.');
        }

        $claim = OrderClaim::create([
            'order_id' => $order->id,
            'customer_id' => $customer->id,
            'type' => 'cancel',
            'reason' => $data['reason'],
            'details' => $data['details'] ?? null,
            'status' => 'pending',
        ]);

        $order->histories()->create([
            'user_id' => null,
            'action' => 'Cancel requested by customer',
            'meta' => ['note' => $data['reason'], 'claim_id' => $claim->id],
        ]);

        ClaimMailer::staff($claim);

        return back()->with('claim_status', 'Your cancel request was sent. We will review it and let you know soon.');
    }
}
