<?php

namespace App\Filament\Pages;

use App\Enums\OrderStatus;
use App\Filament\Concerns\HasPagePermission;
use App\Models\User;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ViewField;
use Filament\Pages\Page;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use UnitEnum;

class SalesReport extends Page implements HasSchemas
{
    use HasPagePermission;
    use InteractsWithSchemas;

    protected static function permission(): array
    {
        return ['sales-report', 'view'];
    }

    protected static string|BackedEnum|null $navigationIcon = null;

    protected static string|UnitEnum|null $navigationGroup = 'Order Manage';

    protected static ?string $navigationLabel = 'Sales Report';

    protected static ?string $title = 'Sales Report';

    protected static ?string $slug = 'sales-report';

    protected static ?int $navigationSort = 5;

    protected string $view = 'filament.pages.sales-report';

    public ?array $data = [];

    private const TZ = 'Asia/Dhaka';

    /** Product amount after coupons and offers, shared across the order's items by price. */
    private const NET = 'oi.line_total * o.total / NULLIF(o.subtotal, 0)';

    public function mount(): void
    {
        [$from, $to] = $this->presetRange('this_month');

        $this->form->fill([
            'quick' => 'this_month',
            'range' => $from->toDateString() . ' → ' . $to->toDateString(),
            'executive' => null,
            'search' => null,
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Grid::make(['default' => 1, 'md' => 2, 'xl' => 4])->schema([
                    Select::make('quick')
                        ->label('Quick select')
                        ->options([
                            'today' => 'Today',
                            'yesterday' => 'Yesterday',
                            'this_month' => 'This month',
                            'last_month' => 'Last month',
                            'this_year' => 'This year',
                            'last_year' => 'Last year',
                        ])
                        ->placeholder('Custom range')
                        ->native(false)
                        ->live()
                        ->afterStateUpdated(function ($state, Set $set) {
                            if (!$state) {
                                return;
                            }

                            [$from, $to] = $this->presetRange($state);
                            $set('range', $from->toDateString() . ' → ' . $to->toDateString());
                        }),

                    ViewField::make('range')
                        ->label('Date range')
                        ->view('filament.reports.date-range')
                        ->live()
                        ->afterStateUpdated(fn(Set $set) => $set('quick', null)),

                    Select::make('executive')
                        ->label('Sales executive')
                        ->options(fn() => User::query()->salesExecutives()->orderBy('name')->pluck('name', 'id')->all())
                        ->placeholder('All executives')
                        ->searchable()
                        ->native(false)
                        ->live(),

                    TextInput::make('search')
                        ->label('Search product')
                        ->placeholder('Name or SKU')
                        ->live(debounce: 500),
                ]),
            ]);
    }

    /** Orders from "confirmed" onward. Cancelled orders are never counted. */
    private function saleStatuses(): array
    {
        return array_map(fn(OrderStatus $s) => $s->value, [
            OrderStatus::Confirmed,
            OrderStatus::PreparedForDelivery,
            OrderStatus::InDelivery,
            OrderStatus::InDeliveryPathao,
            OrderStatus::Delivered,
        ]);
    }

    /** @return array{0: Carbon, 1: Carbon} in Bangladesh time */
    private function presetRange(string $key): array
    {
        $now = Carbon::now(self::TZ);

        return match ($key) {
            'today' => [$now->copy()->startOfDay(), $now->copy()->endOfDay()],
            'yesterday' => [$now->copy()->subDay()->startOfDay(), $now->copy()->subDay()->endOfDay()],
            'last_month' => [
                $now->copy()->subMonthNoOverflow()->startOfMonth(),
                $now->copy()->subMonthNoOverflow()->endOfMonth(),
            ],
            'this_year' => [$now->copy()->startOfYear(), $now->copy()->endOfDay()],
            'last_year' => [$now->copy()->subYear()->startOfYear(), $now->copy()->subYear()->endOfYear()],
            default => [$now->copy()->startOfMonth(), $now->copy()->endOfDay()],
        };
    }

    /** @return array{0: Carbon, 1: Carbon} in Bangladesh time */
    private function range(): array
    {
        $raw = trim((string) (($this->data ?? [])['range'] ?? ''));
        $parts = $raw === '' ? [] : preg_split('/\s*(?:→|\bto\b)\s*/u', $raw);

        try {
            if (empty($parts[0])) {
                throw new \RuntimeException('empty');
            }

            $from = Carbon::parse($parts[0], self::TZ)->startOfDay();
            $to = Carbon::parse($parts[1] ?? $parts[0], self::TZ)->endOfDay();
        } catch (\Throwable) {
            [$from, $to] = $this->presetRange('this_month');
        }

        if ($to->lt($from)) {
            [$from, $to] = [$to->copy()->startOfDay(), $from->copy()->endOfDay()];
        }

        return [$from, $to];
    }

    private function base(bool $withDates = true)
    {
        $d = $this->data ?? [];

        $query = DB::table('order_items as oi')
            ->join('orders as o', 'o.id', '=', 'oi.order_id')
            ->whereIn('o.status', $this->saleStatuses())
            ->when(!empty($d['executive']), fn($q) => $q->where('o.assigned_to', $d['executive']))
            ->when(filled($d['search'] ?? null), function ($q) use ($d) {
                $like = '%' . trim($d['search']) . '%';
                $q->where(fn($w) => $w->where('oi.product_name', 'like', $like)->orWhere('oi.sku', 'like', $like));
            });

        if ($withDates) {
            [$from, $to] = $this->range();
            $appTz = config('app.timezone');
            $query->whereBetween('o.created_at', [$from->copy()->setTimezone($appTz), $to->copy()->setTimezone($appTz)]);
        }

        return $query;
    }

    protected function getViewData(): array
    {
        $net = self::NET;
        [$from, $to] = $this->range();
        $d = $this->data ?? [];

        $summary = (clone $this->base())
            ->selectRaw("COUNT(DISTINCT o.id) as orders, COALESCE(SUM(oi.quantity), 0) as units, COALESCE(SUM($net), 0) as net")
            ->first();

        $products = (clone $this->base())
            ->selectRaw("oi.product_id, oi.product_name, SUM(oi.quantity) as qty, COUNT(DISTINCT o.id) as orders, SUM($net) as net")
            ->groupBy('oi.product_id', 'oi.product_name')
            ->orderByDesc('net')
            ->get();

        $executives = (clone $this->base())
            ->leftJoin('users as u', 'u.id', '=', 'o.assigned_to')
            ->selectRaw("COALESCE(u.name, 'Unassigned') as name, COUNT(DISTINCT o.id) as orders, SUM(oi.quantity) as units, SUM($net) as net")
            ->groupBy('o.assigned_to', 'u.name')
            ->orderByDesc('net')
            ->get();

        // By month for long ranges, by day otherwise
        $byMonth = $from->diffInDays($to) > 62;
        $fmt = $byMonth ? '%Y-%m' : '%Y-%m-%d';
        $appOffset = now()->format('P');
        $dhakaOffset = now(self::TZ)->format('P');

        $trend = (clone $this->base())
            ->selectRaw("DATE_FORMAT(CONVERT_TZ(o.created_at, '$appOffset', '$dhakaOffset'), '$fmt') as bucket, COUNT(DISTINCT o.id) as orders, SUM(oi.quantity) as units, SUM($net) as net")
            ->groupBy('bucket')
            ->orderBy('bucket')
            ->get();

        // Whole-order total (with delivery), only when no product search narrows the items
        $collected = null;
        if (!filled($d['search'] ?? null)) {
            $appTz = config('app.timezone');
            $collected = DB::table('orders as o')
                ->whereIn('o.status', $this->saleStatuses())
                ->whereBetween('o.created_at', [$from->copy()->setTimezone($appTz), $to->copy()->setTimezone($appTz)])
                ->when(!empty($d['executive']), fn($q) => $q->where('o.assigned_to', $d['executive']))
                ->sum('o.total');
        }

        // Current year, month by month (ignores the date range, follows executive and search)
        $year = (int) now(self::TZ)->year;
        $appTzName = config('app.timezone');
        $yearStart = Carbon::create($year, 1, 1, 0, 0, 0, self::TZ)->setTimezone($appTzName);
        $yearEnd = Carbon::create($year, 12, 31, 23, 59, 59, self::TZ)->setTimezone($appTzName);

        $byMonthRows = (clone $this->base(false))
            ->whereBetween('o.created_at', [$yearStart, $yearEnd])
            ->selectRaw("MONTH(CONVERT_TZ(o.created_at, '$appOffset', '$dhakaOffset')) as m, SUM($net) as net")
            ->groupBy('m')
            ->pluck('net', 'm');

        $monthly = [];
        foreach (range(1, 12) as $m) {
            $monthly[$m] = (float) ($byMonthRows[$m] ?? 0);
        }

        return [
            'summary' => $summary,
            'products' => $products,
            'executives' => $executives,
            'trend' => $trend,
            'byMonth' => $byMonth,
            'collected' => $collected,
            'monthly' => $monthly,
            'year' => $year,
            'rangeLabel' => $from->format('d M Y') . ' – ' . $to->format('d M Y'),
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('export')
                ->label('Download CSV')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->action(fn() => $this->exportCsv()),
        ];
    }

    public function exportCsv()
    {
        $net = self::NET;
        [$from, $to] = $this->range();

        $rows = (clone $this->base())
            ->leftJoin('users as u', 'u.id', '=', 'o.assigned_to')
            ->selectRaw("oi.product_name, COALESCE(u.name, 'Unassigned') as executive, COUNT(DISTINCT o.id) as orders, SUM(oi.quantity) as qty, SUM($net) as net")
            ->groupBy('oi.product_id', 'oi.product_name', 'o.assigned_to', 'u.name')
            ->orderBy('executive')
            ->orderByDesc('net')
            ->get();

        $filename = 'sales-report-' . $from->format('Y-m-d') . '-to-' . $to->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // so Excel reads Bangla/UTF-8 correctly
            fputcsv($out, ['Product', 'Sales executive', 'Orders', 'Quantity', 'Average price', 'Sales amount']);

            foreach ($rows as $r) {
                fputcsv($out, [
                    $r->product_name,
                    $r->executive,
                    $r->orders,
                    $r->qty,
                    round($r->net / max((int) $r->qty, 1), 2),
                    round($r->net, 2),
                ]);
            }

            fclose($out);
        }, $filename);
    }
}
