<?php

namespace App\Models;

use App\Enums\OrderSource;
use App\Enums\OrderStatus;
use App\Enums\OrderSubStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'code',
        'source',
        'status',
        'sub_status',
        'care_by',
        'assigned_to',
        'billing',
        'shipping',
        'shipping_city_id',
        'shipping_area_id',
        'delivery_type_id',
        'delivery_type_name',
        'coupon_code',
        'subtotal',
        'shipping_total',
        'installation_total',
        'extra_charge',
        'discount',
        'total',
        'delivery_instruction',
        'order_notes',
        'customer_id',
        'payment_method',
        'coupon_code',
        'coupon_discount',
        'checkout_discount',
    ];

    protected function casts(): array
    {
        return [
            'source' => OrderSource::class,
            'status' => OrderStatus::class,
            'sub_status' => OrderSubStatus::class,
            'billing' => 'array',
            'shipping' => 'array',
            'subtotal' => 'decimal:2',
            'shipping_total' => 'decimal:2',
            'installation_total' => 'decimal:2',
            'extra_charge' => 'decimal:2',
            'discount' => 'decimal:2',
            'total' => 'decimal:2',
            'coupon_discount' => 'decimal:2',
            'checkout_discount' => 'decimal:2',
        ];
    }

    public static function generateCode(): string
    {
        do {
            $code = config('sadik.order_prefix', 'SE').random_int(100000, 999999);
        } while (static::where('code', $code)->exists());

        return $code;
    }

    /** Recalculate the money fields from the items. Installation is per unit. */
    public function recalculate(): void
    {
        $items = $this->items()->get();

        $this->subtotal = $items->sum('line_total');
        $this->installation_total = $items->sum(fn (OrderItem $item) => $item->installation_charge * $item->quantity);
        $this->total = $this->subtotal
            + $this->shipping_total
            + $this->installation_total
            + $this->extra_charge
            - $this->discount;

        $this->save();
    }

    public function paidTotal(): float
    {
        if (array_key_exists('payments_sum_amount', $this->attributes)) {
            return (float) $this->attributes['payments_sum_amount'];
        }

        return (float) $this->payments()->sum('amount');
    }

    public function dueTotal(): float
    {
        return max(0, (float) $this->total - $this->paidTotal());
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(OrderPayment::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(OrderHistory::class);
    }

    public function claims(): HasMany
    {
        return $this->hasMany(OrderClaim::class);
    }

    /** Customer may ask to cancel only before the parcel leaves us. */
    public function canRequestCancel(): bool
    {
        return in_array($this->status, [
            OrderStatus::PendingPayment,
            OrderStatus::Processing,
            OrderStatus::Confirmed,
            OrderStatus::ProductShortage,
            OrderStatus::PreparedForDelivery,
        ], true) && ! $this->claims()->where('type', 'cancel')->where('status', 'pending')->exists();
    }

    public function canClaim(): bool
    {
        return $this->status === OrderStatus::Delivered;
    }

    public function canCancelNow(): bool
    {
        return in_array($this->status, [
            OrderStatus::PendingPayment,
            OrderStatus::Processing,
            OrderStatus::Confirmed,
            OrderStatus::ProductShortage,
            OrderStatus::PreparedForDelivery,
        ], true);
    }

    public function careBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'care_by');
    }

    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function deliveryType(): BelongsTo
    {
        return $this->belongsTo(DeliveryType::class);
    }

    public function shippingCity(): BelongsTo
    {
        return $this->belongsTo(City::class, 'shipping_city_id');
    }

    public function shippingArea(): BelongsTo
    {
        return $this->belongsTo(Area::class, 'shipping_area_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
