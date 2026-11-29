<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\DeliveryType;
use App\Models\Order;
use App\Models\User;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Contracts\HasLabel;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    protected array $before = [];

    protected function getHeaderActions(): array
    {
        return [];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['shipping_city_id'] = $data['shipping']['city_id'] ?? null;
        $data['shipping_area_id'] = $data['shipping']['area_id'] ?? null;
        $data['delivery_type_name'] = DeliveryType::find($data['delivery_type_id'] ?? null)?->name;

        return $data;
    }

    /** Remember how the order looked before the save. */
    protected function beforeSave(): void
    {
        $this->before = static::snapshot($this->record);
    }

    protected function afterSave(): void
    {
        $this->record->recalculate();
        $this->record->refresh();

        $changes = static::diff($this->before, static::snapshot($this->record));

        if ($changes === []) {
            return;
        }

        $this->record->histories()->create([
            'user_id' => auth()->id(),
            'action' => 'Order edited',
            'meta' => ['changes' => $changes],
        ]);
    }

    protected function getRedirectUrl(): string
    {
        return OrderResource::getUrl('view', ['record' => $this->record]);
    }

    private static function money(mixed $v): string
    {
        return '৳' . number_format((float) $v);
    }

    private static function label(mixed $v): string
    {
        if ($v instanceof HasLabel) {
            return (string) $v->getLabel();
        }

        return filled($v) ? (string) $v : 'None';
    }

    private static function snapshot(Order $order): array
    {
        return [
            'fields' => [
                'Order status' => static::label($order->status),
                'Sub status' => static::label($order->sub_status),
                'Order source' => static::label($order->source),
                'Assigned to' => $order->assigned_to ? (User::find($order->assigned_to)?->name ?? 'None') : 'None',
                'Delivery type' => static::label($order->delivery_type_name),
                'Shipping total' => static::money($order->shipping_total),
                'Extra charge' => static::money($order->extra_charge),
                'Discount' => static::money($order->discount),
                'Delivery instruction' => static::label($order->delivery_instruction),
                'Total' => static::money($order->total),
            ],
            'items' => $order->items()->get()->mapWithKeys(fn($i) => [
                $i->id => [
                    'name' => $i->product_name . (filled($i->variation_label) ? ' — ' . $i->variation_label : ''),
                    'price' => (float) $i->unit_price,
                    'qty' => (int) $i->quantity,
                    'install' => (float) $i->installation_charge,
                ]
            ])->all(),
            'billing' => json_encode($order->billing),
            'shipping' => json_encode($order->shipping),
        ];
    }

    private static function diff(array $old, array $new): array
    {
        $changes = [];

        foreach ($new['fields'] as $name => $value) {
            if (($old['fields'][$name] ?? null) !== $value) {
                $changes[] = $name . ': ' . ($old['fields'][$name] ?? '-') . ' → ' . $value;
            }
        }

        foreach ($new['items'] as $id => $item) {
            $was = $old['items'][$id] ?? null;
            if (!$was) {
                continue;
            }
            if ($was['price'] !== $item['price']) {
                $changes[] = $item['name'] . ' price: ' . static::money($was['price']) . ' → ' . static::money($item['price']);
            }
            if ($was['qty'] !== $item['qty']) {
                $changes[] = $item['name'] . ' quantity: ' . $was['qty'] . ' → ' . $item['qty'];
            }
            if ($was['install'] !== $item['install']) {
                $changes[] = $item['name'] . ' installation: ' . static::money($was['install']) . ' → ' . static::money($item['install']);
            }
        }

        if (($old['billing'] ?? null) !== $new['billing']) {
            $changes[] = 'Billing information updated';
        }
        if (($old['shipping'] ?? null) !== $new['shipping']) {
            $changes[] = 'Shipping information updated';
        }

        return $changes;
    }
}
