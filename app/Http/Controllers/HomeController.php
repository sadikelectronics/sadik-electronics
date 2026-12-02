<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\HomeBanner;
use App\Models\HomeSection;
use App\Models\HomeSeo;
use App\Models\Product;
use App\Models\Slider;
use App\Models\Wishlist;
use App\Support\SiteCache;
use Awcodes\Curator\Models\Media;

class HomeController extends Controller
{
    public function index()
    {
        $content = SiteCache::remember('home.content', fn () => [
            'sections' => HomeSection::where('is_active', true)->orderBy('priority')->orderBy('id')->get(),
            'sliders' => Slider::with('image')->where('status', 'active')->orderBy('priority')->orderByDesc('id')->get(),
            'top' => HomeBanner::forPosition('top'),
            'bottom' => HomeBanner::forPosition('bottom'),
            'seo' => HomeSeo::current(),
        ]);

        $sections = $content['sections'];
        $productIds = $sections->where('type', 'products')->flatMap(fn ($s) => $s->product_ids ?? [])->unique()->values();
        $categoryIds = $sections->where('type', 'categories')->flatMap(fn ($s) => $s->category_ids ?? [])->unique()->values();

        $with = ['variations', 'image'];
        if (method_exists(Product::class, 'reviews')) {
            $with[] = 'reviews';
        }

        $products = Product::with($with)
            ->where('status', '!=', 'draft')
            ->whereIn('id', $productIds)
            ->get()
            ->keyBy('id');

        $categories = Category::whereIn('id', $categoryIds)->get()->keyBy('id');

        // collect every media id needed on the page, then load them once
        $mediaIds = collect();

        // first photo (card) and second photo (shown on hover)
        foreach ($products as $p) {
            foreach (collect($p->gallery ?? [])->take(2) as $g) {
                $id = is_array($g) ? ($g['id'] ?? null) : $g;

                if (is_numeric($id)) {
                    $mediaIds->push((int) $id);
                }
            }
        }

        foreach ($categories as $c) {
            if ($c->logo_id) {
                $mediaIds->push($c->logo_id);
            }
        }

        foreach ($sections->where('type', 'image') as $s) {
            foreach ($s->images ?? [] as $img) {
                if (! empty($img['image_id'])) {
                    $mediaIds->push($img['image_id']);
                }
            }
        }

        // Media models keyed by id (the product card reads $media->get($id)?->url)
        $media = Media::whereIn('id', $mediaIds->unique()->all())->get()->keyBy('id');

        $wishedIds = auth()->check() ? Wishlist::idsFor() : [];

        return view('home', [
            'sliders' => $content['sliders'],
            'top' => $content['top'],
            'bottom' => $content['bottom'],
            'sections' => $sections,
            'products' => $products,
            'categories' => $categories,
            'media' => $media,
            'wishedIds' => $wishedIds,
            'seo' => $content['seo'],
        ]);
    }
}
