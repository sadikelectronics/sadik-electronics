<?php

namespace App\Filament\Pages;

use App\Enums\OrderStatus;
use App\Filament\Resources\AbandonedCarts\AbandonedCartResource;
use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\Products\ProductResource;
use App\Filament\Resources\Reviews\ReviewResource;
use App\Models\AbandonedCart;
use App\Models\Product;
use App\Models\ProductVariation;
use App\Models\Review;
use App\Models\User;
use Filament\Facades\Filament;
use Filament\Pages\Dashboard as BaseDashboard;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class Dashboard extends BaseDashboard
{
    protected string $view = 'filament.pages.dashboard';

    private const TZ = 'Asia/Dhaka';

    /** Full order amount: after all discounts, including delivery, installation and extra charge. */
    private const NET = 'o.total';

    private const STATUS_COLORS = [
        'pending_payment' => '#3B82F6',
        'processing' => '#0F766E',
        'confirmed' => '#16A34A',
        'product_shortage' => '#F59E0B',
        'prepared_for_delivery' => '#06B6D4',
        'in_delivery' => '#6366F1',
        'in_delivery_pathao' => '#8B5CF6',
        'delivered' => '#15803D',
        'cancelled' => '#DC2626',
    ];

    /** A product counts as low stock at or below this number. */
    private const LOW_STOCK = 5;

    // The view draws its own greeting, so hide Filament's default title.
    public function getHeading(): string|Htmlable
    {
        return '';
    }

    public function getSubheading(): string|Htmlable|null
    {
        return null;
    }

    protected function getViewData(): array
    {
        $user = Filament::auth()->user();
        $uid = (int) $user->id;

        // Only a Sales Executive sees "own orders only". Admin, Super Admin and every other role see the whole shop.
        $mine = ! $user->isSuperAdmin() && $user->role?->name === User::SALES_ROLE;

        $now = Carbon::now(self::TZ);

        // Periods
        $todayFrom = $now->copy()->startOfDay();
        $todayTo = $now->copy()->endOfDay();
        $yesterdayFrom = $now->copy()->subDay()->startOfDay();
        $yesterdayTo = $now->copy()->subDay()->endOfDay();

        $monthFrom = $now->copy()->startOfMonth();
        $prevMonthFrom = $now->copy()->subMonthNoOverflow()->startOfMonth();
        $prevMonthTo = $prevMonthFrom->copy()->addDays($now->day - 1)->endOfDay()
            ->min($prevMonthFrom->copy()->endOfMonth());

        // Numbers
        $salesToday = $this->sales($todayFrom, $todayTo, $mine, $uid);
        $salesYesterday = $this->sales($yesterdayFrom, $yesterdayTo, $mine, $uid);
        $salesMonth = $this->sales($monthFrom, $todayTo, $mine, $uid);
        $salesPrevMonth = $this->sales($prevMonthFrom, $prevMonthTo, $mine, $uid);

        $ordersToday = $this->orderCount($todayFrom, $todayTo, $mine, $uid);
        $ordersYesterday = $this->orderCount($yesterdayFrom, $yesterdayTo, $mine, $uid);

        // Trend lines
        $daily = $this->dailySeries($now, $mine, $uid);
        $monthlySales = $this->monthlySalesSeries($now, $mine, $uid);

        $cards = [
            [
                'label' => "Today's sales",
                'value' => $salesToday,
                'money' => true,
                'delta' => $this->delta($salesToday, $salesYesterday),
                'vs' => 'vs yesterday',
                'series' => $daily['sales'],
                'color' => '#0F766E',
                'icon' => 'sales',
            ],
            [
                'label' => $mine ? 'Your orders today' : 'Orders today',
                'value' => $ordersToday,
                'money' => false,
                'delta' => $this->delta($ordersToday, $ordersYesterday),
                'vs' => 'vs yesterday',
                'series' => $daily['orders'],
                'color' => '#FF5722',
                'icon' => 'orders',
            ],
            [
                'label' => 'Sales this month',
                'value' => $salesMonth,
                'money' => true,
                'delta' => $this->delta($salesMonth, $salesPrevMonth),
                'vs' => 'vs same days last month',
                'series' => $monthlySales,
                'color' => '#2563EB',
                'icon' => 'month',
            ],
        ];

        if ($mine) {
            $ordersMonth = $this->orderCount($monthFrom, $todayTo, $mine, $uid);
            $ordersPrevMonth = $this->orderCount($prevMonthFrom, $prevMonthTo, $mine, $uid);

            $cards[] = [
                'label' => 'Your orders this month',
                'value' => $ordersMonth,
                'money' => false,
                'delta' => $this->delta($ordersMonth, $ordersPrevMonth),
                'vs' => 'vs same days last month',
                'series' => $daily['orders'],
                'color' => '#7C3AED',
                'icon' => 'users',
            ];

            // A Sales Executive sees order counts only, never money amounts.
            $cards = array_values(array_filter($cards, fn (array $c) => ! $c['money']));
        } else {
            $newCustomers = $this->customerCount($monthFrom, $todayTo);
            $prevCustomers = $this->customerCount($prevMonthFrom, $prevMonthTo);

            $cards[] = [
                'label' => 'New customers this month',
                'value' => $newCustomers,
                'money' => false,
                'delta' => $this->delta($newCustomers, $prevCustomers),
                'vs' => 'vs same days last month',
                'series' => $this->customerDailySeries($now),
                'color' => '#7C3AED',
                'icon' => 'users',
            ];
        }

        // Orders that still need work, by status
        $open = [
            [OrderStatus::PendingPayment, '#3B82F6'],
            [OrderStatus::Processing, '#0F766E'],
            [OrderStatus::Confirmed, '#16A34A'],
            [OrderStatus::ProductShortage, '#F59E0B'],
            [OrderStatus::PreparedForDelivery, '#06B6D4'],
            [OrderStatus::InDelivery, '#6366F1'],
            [OrderStatus::InDeliveryPathao, '#8B5CF6'],
        ];

        $counts = $this->orders($mine, $uid)
            ->whereIn('o.status', array_map(fn (array $row) => $row[0]->value, $open))
            ->selectRaw('o.status, COUNT(*) as c')
            ->groupBy('o.status')
            ->pluck('c', 'status');

        $pills = [];
        $openTotal = 0;

        foreach ($open as [$status, $color]) {
            $count = (int) ($counts[$status->value] ?? 0);
            $openTotal += $count;

            $pills[] = [
                'label' => $status->getLabel(),
                'count' => $count,
                'color' => $color,
                'url' => OrderResource::getUrl('index', ['tableFilters' => ['status' => ['value' => $status->value]]]),
            ];
        }

        // Quick buttons, only the ones this person is allowed to use
        $actions = array_values(array_filter([
            AddNewOrder::canAccess() ? ['label' => 'New order', 'url' => AddNewOrder::getUrl(), 'primary' => true] : null,
            ProductResource::canCreate() ? ['label' => 'Add product', 'url' => ProductResource::getUrl('create'), 'primary' => false] : null,
            SalesReport::canAccess() ? ['label' => 'Sales report', 'url' => SalesReport::getUrl(), 'primary' => false] : null,
        ]));

        // Shop-wide charts and rankings: not for Sales Executives.
        $extra = $mine ? [] : [
            'chart' => $this->thirtyDays($now),
            'topProducts' => $this->topProducts($monthFrom, $todayTo),
            'execs' => $this->executiveRanking($monthFrom, $todayTo),
        ];

        // Recent orders for everyone, low stock and reviews only for people allowed to manage them.
        $recent = $this->recentOrders($mine, $uid);

        $lowStock = (! $mine && ProductResource::canViewAny()) ? $this->lowStock() : null;

        $pendingReviews = 0;
        $reviewsUrl = '#';

        if (! $mine && $user->hasPermission('reviews', 'view')) {
            $pendingReviews = Review::where('status', 'pending')->count();

            if (class_exists(ReviewResource::class)) {
                $reviewsUrl = ReviewResource::getUrl('index');
            }
        }

        $abandoned = null;

        if (! $mine && $user->hasPermission('abandoned-carts', 'view')) {
            $abandoned = $this->abandonedCarts();
        }

        $hour = (int) $now->format('G');

        return [
            'greeting' => $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening'),
            'first' => Str::of($user->name)->before(' ')->toString(),
            'dateLabel' => $now->format('l, d F Y'),
            'mine' => $mine,
            'cards' => $cards,
            'pills' => $pills,
            'openTotal' => $openTotal,
            'actions' => $actions,
            'recent' => $recent,
            'lowStock' => $lowStock,
            'pendingReviews' => $pendingReviews,
            'reviewsUrl' => $reviewsUrl,
            'abandoned' => $abandoned,
            ...$extra,
        ];
    }

    // ------------------------------------------------------------------ helpers

    private function saleStatuses(): array
    {
        return array_map(fn (OrderStatus $s) => $s->value, [
            OrderStatus::Confirmed,
            OrderStatus::PreparedForDelivery,
            OrderStatus::InDelivery,
            OrderStatus::InDeliveryPathao,
            OrderStatus::Delivered,
        ]);
    }

    /** Convert Bangladesh-time boundaries to the app timezone the database uses. */
    private function bounds(Carbon $from, Carbon $to): array
    {
        $tz = config('app.timezone');

        return [$from->copy()->setTimezone($tz), $to->copy()->setTimezone($tz)];
    }

    private function orders(bool $mine, int $uid)
    {
        return DB::table('orders as o')->when($mine, fn ($q) => $q->where('o.assigned_to', $uid));
    }

    private function sales(Carbon $from, Carbon $to, bool $mine, int $uid): float
    {
        return (float) $this->orders($mine, $uid)
            ->whereIn('o.status', $this->saleStatuses())
            ->whereBetween('o.created_at', $this->bounds($from, $to))
            ->sum(DB::raw(self::NET));
    }

    private function orderCount(Carbon $from, Carbon $to, bool $mine, int $uid): int
    {
        return (int) $this->orders($mine, $uid)
            ->where('o.status', '!=', OrderStatus::Cancelled->value)
            ->whereBetween('o.created_at', $this->bounds($from, $to))
            ->count();
    }

    private function customerCount(Carbon $from, Carbon $to): int
    {
        return (int) DB::table('customers')
            ->whereBetween('created_at', $this->bounds($from, $to))
            ->count();
    }

    /** Percent change. null means "new" (there was nothing to compare with). */
    private function delta(float $current, float $previous): ?float
    {
        if ($previous <= 0) {
            return $current > 0 ? null : 0.0;
        }

        return round(($current - $previous) / $previous * 100, 1);
    }

    /** Last 7 days: sales and order counts (oldest first). */
    private function dailySeries(Carbon $now, bool $mine, int $uid): array
    {
        $start = $now->copy()->subDays(6)->startOfDay();
        [$a, $b] = $this->bounds($start, $now->copy()->endOfDay());

        $in = "'".implode("','", $this->saleStatuses())."'";
        $net = self::NET;
        $appOffset = now()->format('P');
        $dhakaOffset = $now->format('P');

        $rows = $this->orders($mine, $uid)
            ->where('o.status', '!=', OrderStatus::Cancelled->value)
            ->whereBetween('o.created_at', [$a, $b])
            ->selectRaw("DATE(CONVERT_TZ(o.created_at, '$appOffset', '$dhakaOffset')) as d, COUNT(*) as orders, SUM(CASE WHEN o.status IN ($in) THEN $net ELSE 0 END) as sales")
            ->groupBy('d')
            ->get()
            ->keyBy('d');

        $sales = [];
        $orders = [];

        for ($i = 6; $i >= 0; $i--) {
            $day = $now->copy()->subDays($i)->toDateString();
            $sales[] = (float) ($rows[$day]->sales ?? 0);
            $orders[] = (int) ($rows[$day]->orders ?? 0);
        }

        return ['sales' => $sales, 'orders' => $orders];
    }

    /** Last 6 months of sales (oldest first). */
    private function monthlySalesSeries(Carbon $now, bool $mine, int $uid): array
    {
        $start = $now->copy()->startOfMonth()->subMonthsNoOverflow(5);
        [$a, $b] = $this->bounds($start, $now->copy()->endOfDay());

        $net = self::NET;
        $appOffset = now()->format('P');
        $dhakaOffset = $now->format('P');

        $rows = $this->orders($mine, $uid)
            ->whereIn('o.status', $this->saleStatuses())
            ->whereBetween('o.created_at', [$a, $b])
            ->selectRaw("DATE_FORMAT(CONVERT_TZ(o.created_at, '$appOffset', '$dhakaOffset'), '%Y-%m') as m, SUM($net) as sales")
            ->groupBy('m')
            ->pluck('sales', 'm');

        $out = [];

        for ($i = 0; $i < 6; $i++) {
            $out[] = (float) ($rows[$start->copy()->addMonthsNoOverflow($i)->format('Y-m')] ?? 0);
        }

        return $out;
    }

    /** New customers per day for the last 7 days. */
    private function customerDailySeries(Carbon $now): array
    {
        $start = $now->copy()->subDays(6)->startOfDay();
        [$a, $b] = $this->bounds($start, $now->copy()->endOfDay());

        $appOffset = now()->format('P');
        $dhakaOffset = $now->format('P');

        $rows = DB::table('customers')
            ->whereBetween('created_at', [$a, $b])
            ->selectRaw("DATE(CONVERT_TZ(created_at, '$appOffset', '$dhakaOffset')) as d, COUNT(*) as c")
            ->groupBy('d')
            ->pluck('c', 'd');

        $out = [];

        for ($i = 6; $i >= 0; $i--) {
            $out[] = (int) ($rows[$now->copy()->subDays($i)->toDateString()] ?? 0);
        }

        return $out;
    }

    /** Sales per day for the last 30 days (oldest first). */
    private function thirtyDays(Carbon $now): array
    {
        $start = $now->copy()->subDays(29)->startOfDay();
        [$a, $b] = $this->bounds($start, $now->copy()->endOfDay());

        $net = self::NET;
        $appOffset = now()->format('P');
        $dhakaOffset = $now->format('P');

        $rows = DB::table('orders as o')
            ->whereIn('o.status', $this->saleStatuses())
            ->whereBetween('o.created_at', [$a, $b])
            ->selectRaw("DATE(CONVERT_TZ(o.created_at, '$appOffset', '$dhakaOffset')) as d, SUM($net) as sales")
            ->groupBy('d')
            ->pluck('sales', 'd');

        $days = [];

        for ($i = 29; $i >= 0; $i--) {
            $day = $now->copy()->subDays($i);
            $days[] = [
                'label' => $day->format('d M'),
                'short' => $day->format('j'),
                'sales' => (float) ($rows[$day->toDateString()] ?? 0),
            ];
        }

        $max = max(array_column($days, 'sales'));
        $best = collect($days)->sortByDesc('sales')->first();

        return [
            'days' => $days,
            'max' => $max,
            'total' => array_sum(array_column($days, 'sales')),
            'best' => $max > 0 ? $best : null,
        ];
    }

    /** Top 5 products this month by sales amount. */
    private function topProducts(Carbon $from, Carbon $to): array
    {
        $net = self::NET;

        $rows = DB::table('order_items as oi')
            ->join('orders as o', 'o.id', '=', 'oi.order_id')
            ->whereIn('o.status', $this->saleStatuses())
            ->whereBetween('o.created_at', $this->bounds($from, $to))
            ->selectRaw("oi.product_name as name, SUM(oi.quantity) as qty, SUM(oi.line_total * ($net) / NULLIF(o.subtotal, 0)) as amount")
            ->groupBy('oi.product_id', 'oi.product_name')
            ->orderByDesc('amount')
            ->limit(5)
            ->get();

        $max = (float) ($rows->max('amount') ?? 0);

        return $rows->map(fn ($r) => [
            'name' => $r->name,
            'qty' => (int) $r->qty,
            'amount' => (float) $r->amount,
            'pct' => $max > 0 ? round($r->amount / $max * 100) : 0,
        ])->all();
    }

    /** Top 5 sales executives this month. */
    private function executiveRanking(Carbon $from, Carbon $to): array
    {
        $net = self::NET;

        $rows = DB::table('orders as o')
            ->join('users as u', 'u.id', '=', 'o.assigned_to')
            ->whereIn('o.status', $this->saleStatuses())
            ->whereBetween('o.created_at', $this->bounds($from, $to))
            ->selectRaw("u.name, COUNT(*) as orders, SUM($net) as amount")
            ->groupBy('u.id', 'u.name')
            ->orderByDesc('amount')
            ->limit(5)
            ->get();

        $max = (float) ($rows->max('amount') ?? 0);

        return $rows->map(fn ($r) => [
            'name' => $r->name,
            'orders' => (int) $r->orders,
            'amount' => (float) $r->amount,
            'pct' => $max > 0 ? round($r->amount / $max * 100) : 0,
        ])->all();
    }

    /** Latest 8 orders. Sales Executives see only their own, without amounts. */
    private function recentOrders(bool $mine, int $uid): array
    {
        $rows = $this->orders($mine, $uid)
            ->orderByDesc('o.id')
            ->limit(5)
            ->get(['o.id', 'o.code', 'o.status', 'o.total', 'o.created_at']);

        $page = OrderResource::hasPage('view') ? 'view' : (OrderResource::hasPage('edit') ? 'edit' : null);

        return $rows->map(function ($r) use ($page, $mine) {
            $status = OrderStatus::tryFrom($r->status);

            return [
                'code' => $r->code,
                'label' => $status?->getLabel() ?? $r->status,
                'color' => self::STATUS_COLORS[$r->status] ?? '#6B7280',
                'amount' => $mine ? null : (float) $r->total,
                'when' => Carbon::parse($r->created_at, config('app.timezone'))->setTimezone(self::TZ)->diffForHumans(),
                'url' => $page ? OrderResource::getUrl($page, ['record' => $r->id]) : OrderResource::getUrl('index'),
            ];
        })->all();
    }

    /**
     * Products running low, lowest first.
     * Variable products use the total stock of their variations; simple products use their own stock.
     */
    private function lowStock(): array
    {
        $vt = (new ProductVariation)->getTable();
        $col = Schema::hasColumn($vt, 'stock_count') ? 'stock_count' : 'stock';

        $qty = "CASE WHEN EXISTS (SELECT 1 FROM {$vt} v WHERE v.product_id = products.id)
                THEN (SELECT COALESCE(SUM(v.{$col}), 0) FROM {$vt} v WHERE v.product_id = products.id)
                ELSE products.stock_count END";

        $query = Product::query()->whereRaw("({$qty}) <= ?", [self::LOW_STOCK]);

        $total = (clone $query)->count();

        $items = $query
            ->select('products.id', 'products.name')
            ->selectRaw("({$qty}) as qty")
            ->orderBy('qty')
            ->limit(5)
            ->get()
            ->map(fn ($p) => [
                'name' => $p->name,
                'count' => (int) $p->qty,
                'url' => ProductResource::getUrl('edit', ['record' => $p->id]),
            ])->all();

        return ['total' => $total, 'items' => $items];
    }

    /** Customers who still have products in their cart, and how many of them nobody has called yet. */
    private function abandonedCarts(): array
    {
        $carts = AbandonedCart::query()
            ->whereHas('cartItems')
            ->with(['cartItems.product.variations', 'cartFollowUp'])
            ->get();

        $pending = $carts->filter(fn ($c) => ! $c->cartFollowUp?->called);

        return [
            'total' => $pending->count(),
            'value' => (float) $pending->sum(fn ($c) => AbandonedCartResource::cartValue($c)),
            'url' => AbandonedCartResource::getUrl('index'),
        ];
    }
}
