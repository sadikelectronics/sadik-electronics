<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum OrderStatus: string implements HasColor, HasLabel
{
    case PendingPayment = 'pending_payment';
    case Processing = 'processing';
    case Confirmed = 'confirmed';
    case ProductShortage = 'product_shortage';
    case PreparedForDelivery = 'prepared_for_delivery';
    case InDelivery = 'in_delivery';
    case InDeliveryPathao = 'in_delivery_pathao';
    case Delivered = 'delivered';
    case Cancelled = 'cancelled';

    public function getLabel(): string
    {
        return match ($this) {
            self::PendingPayment => 'Pending Payment',
            self::Processing => 'Processing (Payment Received)',
            self::Confirmed => 'Order Confirmed',
            self::ProductShortage => 'Product Shortage',
            self::PreparedForDelivery => 'Prepared for Delivery',
            self::InDelivery => 'In Delivery',
            self::InDeliveryPathao => 'In Delivery by Pathao',
            self::Delivered => 'Delivered',
            self::Cancelled => 'Cancelled',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::PendingPayment => 'info',
            self::Processing => 'primary',
            self::Confirmed => 'success',
            self::ProductShortage => 'warning',
            self::PreparedForDelivery => 'info',
            self::InDelivery, self::InDeliveryPathao => 'primary',
            self::Delivered => 'success',
            self::Cancelled => 'danger',
        };
    }
}
