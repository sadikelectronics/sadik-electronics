<?php

namespace App\Providers;

use App\Filament\Curator\SadikMediaTable;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariation;
use App\Models\SiteSetting;
use App\Observers\OrderObserver;
use App\Support\ImageVariants;
use Awcodes\Curator\Models\Media;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\HtmlString;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        config([
            'curator.resource.tables.table' => SadikMediaTable::class,
        ]);

        Order::observe(OrderObserver::class);

        // Small WebP copies for every uploaded image (see App\Support\ImageVariants)
        Media::saved(function ($media) {
            ImageVariants::generate($media, $media->wasChanged(['path', 'width', 'height', 'size']));
        });
        Media::deleted(fn ($media) => ImageVariants::forget($media));

        View::composer(['layouts.store', 'partials.*'], function ($view) {
            $view->with('site', SiteSetting::current());
        });

        // Local only: log every place that loads a relation inside a loop (N+1 queries)
        Model::preventLazyLoading(! $this->app->isProduction());
        Model::handleLazyLoadingViolationUsing(function ($model, $relation) {
            logger()->warning('Lazy loading: '.get_class($model).'::'.$relation.' @ '.request()->fullUrl());
        });

        // Order List: "Website" pill under the code, status pill under "Assigned to".
        FilamentView::registerRenderHook(
            PanelsRenderHook::HEAD_END,
            fn () => new HtmlString('<style>
                td.oc-source::after {
                    content: attr(data-source);
                    display: inline-block;
                    margin: 0 0 8px 24px;
                    padding: 2px 14px;
                    border-radius: 999px;
                    background: #22c55e;
                    color: #fff;
                    font-weight: 600;
                    font-size: .85rem;
                }
                td.oc-status::after {
                    content: attr(data-status);
                    display: block;
                    margin: 0 24px 8px;
                    padding: 10px 12px;
                    border-radius: 8px;
                    text-align: center;
                    font-weight: 600;
                    background: var(--st-bg);
                    color: var(--st-fg);
                }
            </style>')
        );

        // Mark the product feed as outdated whenever a product or variation changes.
        foreach ([Product::class, ProductVariation::class] as $model) {
            $model::saved(fn () => Cache::put('feeds.dirty', true, now()->addDay()));
            $model::deleted(fn () => Cache::put('feeds.dirty', true, now()->addDay()));
        }
    }
}
