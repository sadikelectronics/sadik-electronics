<?php

namespace App\Http\Controllers;

use App\Models\Referral;
use App\Services\ReferralService;
use Illuminate\Support\Facades\Auth;

class ReferralController extends Controller
{
    public function index()
    {
        $customer = Auth::guard('customer')->user();
        $code = ReferralService::codeFor($customer);

        $referrals = Referral::where('referrer_id', $customer->id)
            ->with('referred')
            ->latest()
            ->get();

        return view('account.referral', [
            'customer' => $customer,
            'code' => $code,
            'link' => route('register', ['ref' => $code]),
            'referrals' => $referrals,
            'earned' => (int) $referrals->sum('points'),
            'perReferral' => ReferralService::rewardPoints(),
        ]);
    }
}
