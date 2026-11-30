<?php

namespace App\Providers\Filament;

use Filament\Enums\ThemeMode;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\Facades\Filament;
use Filament\PanelProvider;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\HtmlString;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use App\Filament\Resources\Categories\CategoryResource;
use App\Filament\Resources\Brands\BrandResource;
use App\Filament\Resources\Products\ProductResource;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
use Filament\Support\Icons\Heroicon;
use Awcodes\Curator\CuratorPlugin;
use App\Models\Order;
use Illuminate\Support\Facades\Route;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->domain(config('sadik.admin_domain'))
            ->path('')
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->login()
            ->profile()
            ->multiFactorAuthentication([
                AppAuthentication::make()->recoverable(),
            ], isRequired: true)
            ->brandName('Sadik Electronics')
            ->navigationGroups([
                NavigationGroup::make('Order Manage')
                    ->icon(Heroicon::OutlinedClipboardDocumentList)
                    ->collapsed(),
                NavigationGroup::make('Product Manage')
                    ->icon(Heroicon::OutlinedShoppingBag)
                    ->collapsed(),
                NavigationGroup::make('Category Manage')
                    ->icon(Heroicon::OutlinedTag)
                    ->collapsed(),
                NavigationGroup::make('Brand Manage')
                    ->icon(Heroicon::OutlinedBookmark)
                    ->collapsed(),
                NavigationGroup::make('Customer Manage')
                    ->icon(Heroicon::OutlinedUsers),
                NavigationGroup::make('Delivery Manage')
                    ->icon(Heroicon::OutlinedTruck)
                    ->collapsed(),
                NavigationGroup::make('Web Manage')
                    ->collapsed(),
                NavigationGroup::make('Marketing')
                    ->collapsed(),
                NavigationGroup::make('Setting')
                    ->collapsed(),
            ])
            ->navigationItems([
                NavigationItem::make('Add New')
                    ->group('Product Manage')
                    ->url(fn(): string => ProductResource::getUrl('create'))
                    ->isActiveWhen(fn(): bool => request()->routeIs(ProductResource::getRouteBaseName() . '.create'))
                    ->visible(fn(): bool => ProductResource::canCreate())
                    ->sort(1),
                NavigationItem::make('Add New')
                    ->group('Category Manage')
                    ->url(fn(): string => CategoryResource::getUrl('create'))
                    ->isActiveWhen(fn(): bool => request()->routeIs(CategoryResource::getRouteBaseName() . '.create'))
                    ->visible(fn(): bool => CategoryResource::canCreate())
                    ->sort(1),
                NavigationItem::make('Add New Brand')
                    ->group('Brand Manage')
                    ->url(fn(): string => BrandResource::getUrl('create'))
                    ->isActiveWhen(fn(): bool => request()->routeIs(BrandResource::getRouteBaseName() . '.create'))
                    ->visible(fn(): bool => BrandResource::canCreate())
                    ->sort(1),
            ])
            ->plugins([
                CuratorPlugin::make()
                    ->registerNavigation(fn(): bool => Filament::auth()->user()?->hasPermission('media', 'view') ?? false),
            ])
            ->authenticatedRoutes(function () {
                Route::get('/orders/{order}/invoice', function (int $order) {
                    abort_unless(Filament::auth()->user()?->hasPermission('orders', 'view'), 403);

                    return view('invoices.order', [
                        'order' => Order::with(['items.product', 'careBy', 'assignedTo'])->findOrFail($order),
                    ]);
                })->name('orders.invoice');
            })
            ->renderHook(
                PanelsRenderHook::USER_MENU_BEFORE,
                fn() => new HtmlString('<span style="font-size:.875rem;font-weight:500;">' . e(auth()->user()->name) . '</span>'),
            )
            ->defaultThemeMode(ThemeMode::Light)
            ->colors([
                'primary' => '#0F766E',
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
