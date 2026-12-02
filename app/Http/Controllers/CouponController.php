<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use App\Services\CouponService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CouponController extends Controller
{
    public function apply(Request $request, CartService $cart, CouponService $coupons): JsonResponse
    {
        if (! Auth::guard('customer')->check()) {
            return response()->json(['login' => route('login')], 401);
        }

        $data = $request->validate(['code' => ['required', 'string', 'max:40']], [
            'code.required' => 'Please enter a discount code.',
        ]);

        $lines = $cart->lines();

        if (! $lines) {
            return response()->json(['ok' => false, 'message' => 'Your cart is empty.'], 422);
        }

        $coupon = $coupons->find($data['code']);

        if (! $coupon) {
            return response()->json(['ok' => false, 'message' => 'Invalid discount code.'], 422);
        }

        if ($error = $coupons->check($coupon, $lines)) {
            return response()->json(['ok' => false, 'message' => $error], 422);
        }

        session()->put(CouponService::SESSION_KEY, $coupon->code);

        return response()->json(['ok' => true, 'message' => 'Discount code applied.']);
    }

    public function remove(): JsonResponse
    {
        session()->forget(CouponService::SESSION_KEY);

        return response()->json(['ok' => true]);
    }
}
