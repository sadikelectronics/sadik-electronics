<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Awcodes\Curator\Models\Media;
use Illuminate\Http\Request;

class CompareController extends Controller
{
    /** The compare page: /compare?ids=5,6 (two products at most). */
    public function index(Request $request)
    {
        $ids = collect(explode(',', (string) $request->query('ids')))
            ->map(fn ($i) => (int) $i)
            ->filter()
            ->unique()
            ->take(2)
            ->values();

        $products = Product::with(['variations', 'image'])
            ->whereIn('id', $ids)
            ->where('status', '!=', 'draft')
            ->get()
            ->keyBy('id');

        $ordered = $ids->map(fn ($id) => $products->get($id))->filter()->values();
        $media = $this->mediaFor($ordered);

        $cards = $ordered->map(fn ($p) => $this->card($p, $media))->values();

        return view('compare.index', [
            'cards' => $cards,
            'rows' => $this->buildRows($cards),
            'mixed' => $cards->count() === 2 && $cards->pluck('template_id')->unique()->count() > 1,
        ]);
    }

    /** Search box in each column: published products by name. */
    public function search(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $exclude = (int) $request->query('exclude');

        if (mb_strlen($q) < 2) {
            return response()->json(['results' => []]);
        }

        $products = Product::with(['variations', 'image'])
            ->where('status', '!=', 'draft')
            ->where('name', 'like', '%'.$q.'%')
            ->when($exclude, fn ($query) => $query->where('id', '!=', $exclude))
            ->limit(8)
            ->get();

        $media = $this->mediaFor($products);

        return response()->json([
            'results' => $products->map(function ($p) use ($media) {
                $c = $this->card($p, $media);

                return [
                    'id' => $c['id'],
                    'name' => $c['name'],
                    'price' => $c['price'],
                    'image' => $c['image'],
                ];
            })->values(),
        ]);
    }

    /** First gallery photo of each product, in one query. */
    private function mediaFor($products)
    {
        $ids = $products->map(function ($p) {
            $g = collect($p->gallery ?? [])->first();

            return is_array($g) ? ($g['id'] ?? null) : $g;
        })->filter()->unique()->all();

        return Media::whereIn('id', $ids)->get()->keyBy('id');
    }

    /** Everything the page needs for one product column. */
    private function card(Product $p, $media): array
    {
        // Same price rules as the product page.
        $default = $p->variations->firstWhere('is_default', true) ?? $p->variations->first();
        $source = $default ?: $p;

        $regular = (float) ($source->regular_price ?? $p->regular_price);
        $sale = $source->sale_price !== null ? (float) $source->sale_price : null;
        $onSale = $sale !== null && $sale > 0 && $sale < $regular;

        $g = collect($p->gallery ?? [])->first();
        $mediaId = is_array($g) ? ($g['id'] ?? null) : $g;
        $image = ($mediaId ? $media->get($mediaId)?->url : null) ?: $p->image?->url;

        return [
            'id' => $p->id,
            'name' => $p->name,
            'url' => route('product.show', $p->slug),
            'image' => $image,
            'price' => $onSale ? $sale : $regular,
            'regular' => $regular,
            'onSale' => $onSale,
            'in_stock' => ! str_contains(strtolower((string) $source->stock_status), 'out'),
            'has_variations' => $p->variations->isNotEmpty(),
            'template_id' => $p->specification_template_id,
            'specs' => array_values((array) ($p->specifications ?? [])),
        ];
    }

    /**
     * Joins the specifications of the products: groups and fields matched by name.
     * Order follows the first product; extra fields of the others are added at the end of the group.
     *
     * @return array<int,array{name:string,rows:array}>
     */
    private function buildRows($cards): array
    {
        $count = $cards->count();
        $groups = [];

        foreach ($cards as $i => $card) {
            foreach ($card['specs'] as $group) {
                $groupName = trim((string) ($group['group'] ?? ''));

                $allRows = array_merge(
                    array_values((array) ($group['rows'] ?? [])),
                    array_values((array) ($group['extras'] ?? []))
                );

                foreach ($allRows as $row) {
                    $label = trim((string) ($row['label'] ?? ''));
                    $value = trim((string) ($row['value'] ?? ''));

                    if ($label === '' || $value === '') {
                        continue;
                    }

                    $groups[$groupName]['name'] = $groupName;
                    $groups[$groupName]['rows'][$label] ??= array_fill(0, $count, null);
                    $groups[$groupName]['rows'][$label][$i] = $value;
                }
            }
        }

        $out = [];

        foreach ($groups as $group) {
            $rows = [];

            foreach ($group['rows'] as $label => $values) {
                $filled = array_filter($values, fn ($v) => $v !== null);

                $rows[] = [
                    'label' => (string) $label,
                    'values' => $values,
                    'same' => $count > 1 && count($filled) === $count && count(array_unique($filled)) === 1,
                ];
            }

            if ($rows) {
                $out[] = ['name' => $group['name'], 'rows' => $rows];
            }
        }

        return $out;
    }
}
