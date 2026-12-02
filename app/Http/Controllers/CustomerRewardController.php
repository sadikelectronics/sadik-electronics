<?php

namespace App\Http\Controllers;

use App\Models\RewardSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class CustomerRewardController extends Controller
{
    public const TIERS = [
        ['name' => 'General', 'min' => 1000, 'max' => 2499],
        ['name' => 'Silver', 'min' => 2500, 'max' => 4999],
        ['name' => 'Silver Premium', 'min' => 5000, 'max' => 7499],
        ['name' => 'Gold', 'min' => 7500, 'max' => 10000],
    ];

    public function index(Request $request)
    {
        $customer = Auth::guard('customer')->user();
        $points = (int) $customer->points;
        $more = $request->boolean('more');

        $tiers = collect(self::TIERS);

        $currentTier = $points >= $tiers->first()['min']
            ? ($tiers->first(fn ($t) => $points >= $t['min'] && $points <= $t['max']) ?? $tiers->last())
            : null;

        $nextTier = $tiers->first(fn ($t) => $points < $t['min']);

        $lastUpdated = $customer->pointTransactions()->value('created_at');

        return view('account.rewards', [
            'customer' => $customer,
            'points' => $points,
            'tiers' => $tiers,
            'currentTier' => $currentTier,
            'nextTier' => $nextTier,
            'lastUpdated' => $lastUpdated ? Carbon::parse($lastUpdated) : null,
            'activities' => $customer->pointTransactions()->with('order')->limit($more ? 50 : 5)->get(),
            'more' => $more,
            'setting' => RewardSetting::current(),
        ]);
    }
}
