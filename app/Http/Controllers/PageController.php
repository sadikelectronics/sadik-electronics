<?php

namespace App\Http\Controllers;

use App\Models\CustomPage;
use Illuminate\Support\Facades\Auth;

class PageController extends Controller
{
    public function show(string $slug)
    {
        $page = CustomPage::where('slug', $slug)->firstOrFail();

        // Policy pages open inside the account area (with sidebar) for logged-in customers.
        if (in_array($slug, CustomPage::PROTECTED_SLUGS, true) && Auth::guard('customer')->check()) {
            return view('account.page', [
                'customer' => Auth::guard('customer')->user(),
                'page' => $page,
            ]);
        }

        return view('pages.show', ['page' => $page]);
    }
}
