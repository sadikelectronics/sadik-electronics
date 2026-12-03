<?php

namespace App\Console\Commands;

use App\Enums\OrderStatus;
use App\Mail\DailySummaryMail;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class SendDailySummary extends Command
{
    /** Products at or below this stock count are listed as "low stock". */
    private const LOW_STOCK_AT = 5;

    protected $signature = 'summary:daily {--date= : Day to report, YYYY-MM-DD (default: yesterday)} {--to= : Send to this address instead}';

    protected $description = 'Email the owner a summary of one day: orders, sales and low-stock products';

    public function handle(): int
    {
        $to = $this->option('to') ?: config('sadik.order_alert_email');

        if (! $to) {
            $this->error('No recipient. Set ORDER_ALERT_EMAIL in .env or pass --to=you@example.com');

            return self::FAILURE;
        }

        $zone = 'Asia/Dhaka';
        $day = $this->option('date')
            ? Carbon::parse($this->option('date'), $zone)->startOfDay()
            : Carbon::yesterday($zone);

        $start = $day->copy()->startOfDay();
        $end = $day->copy()->endOfDay();

        [$salesCount, $salesTotal] = $this->sales($start, $end);
        [, $previousTotal] = $this->sales($start->copy()->subDay(), $end->copy()->subDay());
        [$monthCount, $monthTotal] = $this->sales($day->copy()->startOfMonth(), $end);

        $statuses = DB::table('orders')
            ->whereBetween('created_at', [$this->appTime($start), $this->appTime($end)])
            ->selectRaw('status, COUNT(*) as orders, COALESCE(SUM(total), 0) as total')
            ->groupBy('status')
            ->orderByDesc('orders')
            ->get();

        $lowQuery = Product::query()
            ->whereNotNull('stock_count')
            ->where('stock_count', '<=', self::LOW_STOCK_AT);

        $lowCount = (clone $lowQuery)->count();
        $lowStock = $lowQuery->orderBy('stock_count')->limit(15)->get(['id', 'name', 'sku', 'stock_count']);

        Mail::to($to)->send(new DailySummaryMail([
            'label' => $day->format('l, j M Y'),
            'placed' => (int) $statuses->sum('orders'),
            'sales_count' => $salesCount,
            'sales_total' => $salesTotal,
            'change' => $previousTotal > 0 ? round(($salesTotal - $previousTotal) / $previousTotal * 100) : null,
            'month_count' => $monthCount,
            'month_total' => $monthTotal,
            'statuses' => $statuses,
            'low_at' => self::LOW_STOCK_AT,
            'low_count' => $lowCount,
            'low_stock' => $lowStock,
        ]));

        $this->info("Summary for {$day->format('j M Y')} sent to {$to}");

        return self::SUCCESS;
    }

    /** Orders that count as sales (everything except cancelled) between two moments. */
    private function sales(Carbon $from, Carbon $to): array
    {
        $row = DB::table('orders')
            ->whereBetween('created_at', [$this->appTime($from), $this->appTime($to)])
            ->where('status', '!=', OrderStatus::Cancelled->value)
            ->selectRaw('COUNT(*) as orders, COALESCE(SUM(total), 0) as total')
            ->first();

        return [(int) $row->orders, (float) $row->total];
    }

    /** Dhaka day boundaries converted to the timezone the database stores. */
    private function appTime(Carbon $time): Carbon
    {
        return $time->copy()->timezone(config('app.timezone'));
    }
}
