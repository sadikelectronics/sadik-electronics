<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CompareController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\CustomerAddressController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\CustomerClaimController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\CustomerReviewController;
use App\Http\Controllers\CustomerRewardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\ReferralController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\StockAlertController;
use App\Http\Controllers\TrackOrderController;
use App\Http\Controllers\WishlistController;
use App\Mail\OrderMail;
use App\Models\Order;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::domain(config('sadik.frontend_domain'))->group(function () {
    Route::get('/register', [CustomerAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [CustomerAuthController::class, 'register'])->middleware('throttle:10,1');

    Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [CustomerAuthController::class, 'login'])->middleware('throttle:8,1');

    // Division / City / Area lookups (public, checkout will reuse them)
    Route::get('/locations/cities', [CustomerAddressController::class, 'cities'])->name('locations.cities');
    Route::get('/locations/areas', [CustomerAddressController::class, 'areas'])->name('locations.areas');

    Route::middleware('auth:customer')->group(function () {
        Route::get('/account', [CustomerAuthController::class, 'account'])->name('account');
        Route::put('/account/profile', [CustomerAuthController::class, 'updateProfile'])->name('account.profile');
        Route::put('/account/security', [CustomerAuthController::class, 'updateSecurity'])->middleware('throttle:6,1')->name('account.security');

        Route::post('/account/avatar', [CustomerAuthController::class, 'updateAvatar'])->name('account.avatar');
        Route::delete('/account/avatar', [CustomerAuthController::class, 'removeAvatar'])->name('account.avatar.remove');

        Route::get('/account/addresses', [CustomerAddressController::class, 'index'])->name('account.addresses');
        Route::post('/account/addresses', [CustomerAddressController::class, 'store'])->name('account.addresses.store');
        Route::put('/account/addresses/{address}', [CustomerAddressController::class, 'update'])->name('account.addresses.update');
        Route::delete('/account/addresses/{address}', [CustomerAddressController::class, 'destroy'])->name('account.addresses.destroy');

        Route::get('/account/orders', [CustomerOrderController::class, 'index'])->name('account.orders');
        Route::get('/account/orders/{code}', [CustomerOrderController::class, 'show'])->name('account.orders.show');

        Route::post('/account/orders/{code}/cancel-request', [CustomerClaimController::class, 'cancel'])
            ->middleware('throttle:5,1')
            ->name('account.orders.cancel');

        Route::post('/account/orders/{code}/claim', [\App\Http\Controllers\CustomerClaimController::class, 'claim'])
            ->middleware('throttle:5,1')
            ->name('account.orders.claim');

        Route::get('/account/rewards', [CustomerRewardController::class, 'index'])->name('account.rewards');

        Route::get('/account/wishlist', [WishlistController::class, 'index'])->name('account.wishlist');

        Route::post('/account/reviews', [CustomerReviewController::class, 'store'])->middleware('throttle:6,1')->name('account.reviews.store');
        Route::get('/account/reviews', [CustomerReviewController::class, 'index'])->name('account.reviews');

        Route::get('/account/referral', [ReferralController::class, 'index'])->name('account.referral');

        Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('logout');
    });

    // Policy pages (inside the account layout for logged-in customers, plain for visitors)
    Route::get('/privacy-policy', [PageController::class, 'show'])->defaults('slug', 'privacy-policy')->name('page.privacy');
    Route::get('/terms-and-conditions', [PageController::class, 'show'])->defaults('slug', 'terms-and-conditions')->name('page.terms');
    Route::get('/product/{slug}', [ProductController::class, 'show'])->name('product.show');

    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/points', [CartController::class, 'points'])->name('cart.points');
    Route::post('/cart/coupon', [CouponController::class, 'apply'])->middleware('throttle:10,1')->name('cart.coupon.apply');
    Route::delete('/cart/coupon', [CouponController::class, 'remove'])->name('cart.coupon.remove');
    Route::patch('/cart/{key}', [CartController::class, 'update'])->where('key', '[0-9]+-[0-9]+')->name('cart.update');
    Route::patch('/cart/{key}/installation', [CartController::class, 'installation'])->where('key', '[0-9]+-[0-9]+')->name('cart.installation');
    Route::delete('/cart/{key}', [CartController::class, 'remove'])->where('key', '[0-9]+-[0-9]+')->name('cart.remove');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::get('/checkout/payment', [CheckoutController::class, 'payment'])->name('checkout.payment');
    Route::post('/checkout/delivery', [CheckoutController::class, 'delivery'])->name('checkout.delivery');
    Route::post('/checkout/addresses', [CheckoutController::class, 'store'])->name('checkout.address.store');
    Route::put('/checkout/addresses/{id}', [CheckoutController::class, 'update'])->whereNumber('id')->name('checkout.address.update');
    Route::delete('/checkout/addresses/{id}', [CheckoutController::class, 'destroy'])->whereNumber('id')->name('checkout.address.destroy');
    Route::post('/checkout/addresses/{id}/select', [CheckoutController::class, 'select'])->whereNumber('id')->name('checkout.address.select');
    Route::get('/checkout/cities/{division}', [CheckoutController::class, 'cities'])->whereNumber('division')->name('checkout.cities');
    Route::get('/checkout/areas/{city}', [CheckoutController::class, 'areas'])->whereNumber('city')->name('checkout.areas');
    Route::post('/checkout/place', [CheckoutController::class, 'place'])->middleware('throttle:10,1')->name('checkout.place');
    Route::get('/checkout/success/{code}', [CheckoutController::class, 'success'])->where('code', '[A-Za-z0-9]+')->name('checkout.success');

    Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

    Route::get('/offers', [OfferController::class, 'index'])->name('offers.index');
    Route::get('/offer/{slug}', [OfferController::class, 'show'])->where('slug', '[A-Za-z0-9\-_]+')->name('offers.show');

    Route::get('/category/{slug}', [CategoryController::class, 'show'])->where('slug', '[A-Za-z0-9\-_]+')->name('category.show');

    Route::get('/search', [SearchController::class, 'index'])->name('search');
    Route::get('/search/suggest', [SearchController::class, 'suggest'])->middleware('throttle:120,1')->name('search.suggest');

    Route::get('/', [HomeController::class, 'index'])->name('home');

    Route::get('/sitemap.xml', [SitemapController::class, 'sitemap'])->name('sitemap');
    Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

    // Order tracking (customer enters order code + phone)
    Route::get('/track-order', [TrackOrderController::class, 'index'])->name('track.order');
    Route::post('/track-order', [TrackOrderController::class, 'search'])->middleware('throttle:10,1')->name('track.order.search');

    Route::post('/stock-alert', [StockAlertController::class, 'store'])->middleware('throttle:6,1')->name('stock-alert.store');

    // Product questions (customer asks, admin answers)
    Route::post('/product-question', [QuestionController::class, 'store'])->middleware('throttle:6,1')->name('product-question.store');

    // Compare Route
    Route::get('/compare', [CompareController::class, 'index'])->name('compare.index');
    Route::get('/compare/search', [CompareController::class, 'search'])->middleware('throttle:60,1')->name('compare.search');

    Route::get('/feeds/{file}', function (string $file) {
        // Only these three files can be served.
        abort_unless(in_array($file, ['meta.xml', 'google.xml', 'tiktok.csv'], true), 404);

        $path = Storage::disk('public')->path('feeds/'.$file);

        // First request before any build: create the files now.
        if (! is_file($path)) {
            Artisan::call('feeds:generate');
        }

        abort_unless(is_file($path), 404);

        return response()->file($path, [
            'Content-Type' => str_ends_with($file, '.csv') ? 'text/csv; charset=UTF-8' : 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=600',
        ]);
    })->where('file', '[a-z]+\.(xml|csv)')->name('feeds.show');

    if (app()->environment('local')) {
        Route::get('/dev/mail-preview/{code?}', function (?string $code = null) {
            $order = $code
                ? Order::where('code', $code)->firstOrFail()
                : Order::latest('id')->firstOrFail();

            $order->load(['items', 'customer', 'shippingCity', 'shippingArea']);

            return (new OrderMail($order, request()->boolean('admin')))->render();
        });
    }

    Route::get('/invoice/{code}', function (string $code) {
        return view('invoices.order', [
            'order' => Order::with(['items.product', 'careBy', 'assignedTo'])->where('code', $code)->firstOrFail(),
            'public' => true,
        ]);
    })->middleware('signed')->where('code', '[A-Za-z0-9]+')->name('invoice.public');

    // Language switch (English / Bangla). Remembered in a cookie for a year.
    Route::get('/lang/{locale}', function (string $locale) {
        abort_unless(in_array($locale, ['en', 'bn'], true), 404);
        abort_unless($locale === 'en' || SiteSetting::current()->bangla_enabled, 404);

        return redirect(url()->previous())->withCookie(cookie('lang', $locale, 60 * 24 * 365));
    })->name('lang.switch');

    // Any other Custom Page (about-us, faq, refund-policy ...).
    // KEEP THIS LAST: add every new storefront route above it.
    Route::get('/{slug}', [PageController::class, 'show'])
        ->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')
        ->name('page.show');
});
