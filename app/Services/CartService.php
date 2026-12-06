<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\Customer;
use App\Models\InstallationOption;
use App\Models\Product;
use App\Models\RewardSetting;
use App\Support\ImageVariants;
use Awcodes\Curator\Models\Media;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartService
{
    public static function key(int $productId, int $variationId = 0): string
    {
        return $productId.'-'.$variationId;
    }

    public function customerId(): ?int
    {
        $id = Auth::guard('customer')->id();

        return $id ? (int) $id : null;
    }

    /**
     * Raw lines keyed "productId-variationId". Only logged-in customers have a cart.
     */
    private function load(): array
    {
        $cid = $this->customerId();

        if (! $cid) {
            return [];
        }

        $lines = [];

        foreach (CartItem::where('customer_id', $cid)->orderBy('id')->get() as $item) {
            $lines[self::key($item->product_id, (int) $item->variation_id)] = [
                'product_id' => (int) $item->product_id,
                'variation_id' => (int) $item->variation_id,
                'quantity' => (int) $item->quantity,
                'installation_id' => $item->installation_id ? (int) $item->installation_id : null,
            ];
        }

        return $lines;
    }

    private function save(array $lines): void
    {
        $cid = $this->customerId();

        if (! $cid) {
            return;
        }

        DB::transaction(function () use ($cid, $lines) {
            CartItem::where('customer_id', $cid)->delete();

            foreach ($lines as $line) {
                CartItem::create([
                    'customer_id' => $cid,
                    'product_id' => $line['product_id'],
                    'variation_id' => $line['variation_id'],
                    'quantity' => $line['quantity'],
                    'installation_id' => $line['installation_id'] ?? null,
                ]);
            }
        });
    }

    /* ---------- changes ---------- */

    public function add(int $productId, int $variationId, int $quantity, ?int $installationId = null): void
    {
        $lines = $this->load();
        $k = self::key($productId, $variationId);
        $quantity = max(1, $quantity);

        if (isset($lines[$k])) {
            $lines[$k]['quantity'] = min(99, $lines[$k]['quantity'] + $quantity);
        } else {
            $lines[$k] = [
                'product_id' => $productId,
                'variation_id' => $variationId,
                'quantity' => min(99, $quantity),
                'installation_id' => $installationId,
            ];
        }

        $this->save($lines);
    }

    public function setQuantity(string $k, int $quantity): void
    {
        $lines = $this->load();

        if (isset($lines[$k])) {
            $lines[$k]['quantity'] = max(1, min(99, $quantity));
            $this->save($lines);
        }
    }

    public function setInstallation(string $k, ?int $installationId): void
    {
        $lines = $this->load();

        if (isset($lines[$k])) {
            $lines[$k]['installation_id'] = $installationId ?: null;
            $this->save($lines);
        }
    }

    public function remove(string $k): void
    {
        $lines = $this->load();
        unset($lines[$k]);
        $this->save($lines);
    }

    public function count(): int
    {
        return count($this->load());
    }

    public function clear(): void
    {
        $this->save([]);
    }

    /* ---------- read, with prices ---------- */

    public function lines(): array
    {
        $raw = $this->load();

        if (! $raw) {
            return [];
        }

        $products = Product::with(['brand', 'variations.image', 'image'])
            ->whereIn('id', collect($raw)->pluck('product_id')->unique())
            ->where('status', '!=', 'draft')
            ->get()
            ->keyBy('id');

        $optionNames = InstallationOption::where('status', 'active')->pluck('name', 'id');

        // first gallery photo of each product
        $firstIds = $products->map(function ($p) {
            $g = collect($p->gallery ?? [])->first();

            return is_array($g) ? ($g['id'] ?? null) : $g;
        });
        $media = Media::whereIn('id', $firstIds->filter()->all())->get()->keyBy('id');

        $lines = [];

        foreach ($raw as $k => $line) {
            $product = $products->get($line['product_id']);

            if (! $product) {
                continue;
            }

            $variation = null;

            if ($line['variation_id']) {
                $variation = $product->variations->firstWhere('id', $line['variation_id']);

                if (! $variation) {
                    continue;
                }
            }

            $source = $variation ?: $product;
            $regular = (float) ($source->regular_price ?? $product->regular_price);
            $sale = $source->sale_price !== null ? (float) $source->sale_price : null;
            $onSale = $sale !== null && $sale > 0 && $sale < $regular;
            $price = $onSale ? $sale : $regular;
            $qty = (int) $line['quantity'];

            // installation options enabled for this product
            $options = [];
            foreach ((array) ($product->installation_charges ?? []) as $optionId => $row) {
                $charge = (float) ($row['charge'] ?? 0);

                if (! empty($row['enabled']) && $charge > 0 && $optionNames->has((int) $optionId)) {
                    $options[] = ['id' => (int) $optionId, 'name' => $optionNames[(int) $optionId], 'charge' => $charge];
                }
            }

            $chosen = collect($options)->firstWhere('id', $line['installation_id']);
            $installCharge = $chosen['charge'] ?? 0;

            $image = ImageVariants::url($variation?->image, 600)
                ?: ($firstIds[$product->id] ? ImageVariants::url($media->get($firstIds[$product->id]), 600) : null)
                ?: ImageVariants::url($product->image, 600);

            $lines[] = [
                'key' => $k,
                'product_id' => $product->id,
                'variation_id' => (int) $line['variation_id'],
                'name' => $product->name,
                'url' => route('product.show', $product->slug),
                'image' => $image,
                'brand' => $product->brand?->name,
                'sold_by' => trim((string) $product->brand?->sold_by),
                'variant' => $variation?->label,
                'price' => $price,
                'regular' => $regular,
                'onSale' => $onSale,
                'quantity' => $qty,
                'subtotal' => $price * $qty,
                'in_stock' => ! str_contains(strtolower((string) $source->stock_status), 'out'),
                'install_options' => $options,
                'install_id' => $chosen['id'] ?? null,
                'install_charge' => $installCharge,
                'install_total' => $installCharge * $qty,
            ];
        }

        return $lines;
    }

    public function totals(array $lines, bool $withOffers = false): array
    {
        $subtotal = (float) collect($lines)->sum('subtotal');
        $installation = (float) collect($lines)->sum('install_total');

        // coupon / checkout discount: per product line the bigger one wins
        $disc = app(DiscountService::class)->calculate($lines, $withOffers);
        $discountAmount = min((float) $disc['discount'], $subtotal);

        $rate = (float) RewardSetting::current()->taka_per_point;
        $pointsUsed = $this->appliedPoints(max(0, $subtotal - $discountAmount));
        $pointsAmount = (float) floor(round($pointsUsed * $rate, 6));

        return [
            'items' => count($lines),
            'subtotal' => $subtotal,
            'installation' => $installation,
            'discount' => $discountAmount,                       // coupon + checkout discount
            'coupon_code' => $disc['coupon_code'],
            'coupon_discount' => (float) $disc['coupon_discount'],
            'offer_discount' => (float) $disc['offer_discount'],
            'points' => $pointsAmount,
            'points_used' => $pointsUsed,
            'total' => max(0, $subtotal + $installation - $discountAmount - $pointsAmount),
        ];
    }

    /**
     * Points the customer asked to spend, checked again against the current balance,
     * the minimum, and the order subtotal.
     */
    public function appliedPoints(float $subtotal): int
    {
        $cid = $this->customerId();
        $want = (int) session('cart.points', 0);

        if (! $cid || $want <= 0) {
            return 0;
        }

        $setting = RewardSetting::current();
        $rate = (float) $setting->taka_per_point;

        if ($rate <= 0) {
            return 0;
        }

        $balance = (int) Customer::whereKey($cid)->value('points');
        $points = min($want, $balance, (int) floor($subtotal / $rate));

        // The discount is in whole Taka; spend only the points needed for it.
        $amount = (int) floor(round($points * $rate, 6));

        if ($amount < 1) {
            return 0;
        }

        $points = (int) ceil(round($amount / $rate, 6));

        if ($points < (float) $setting->min_redeem_points) {
            return 0;
        }

        return $points;
    }
}
