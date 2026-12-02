<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum OrderSubStatus: string implements HasLabel
{
    case CustomerConfirmation = 'customer_confirmation';
    case DeliveryIssue = 'delivery_issue';
    case DuplicateOrder = 'duplicate_order';
    case FakeOrder = 'fake_order';
    case NetworkIssue = 'network_issue';
    case NoAnswer = 'no_answer';
    case PriceIssue = 'price_issue';

    public function getLabel(): string
    {
        return match ($this) {
            self::CustomerConfirmation => 'Customer Confirmation',
            self::DeliveryIssue => 'Delivery Issue',
            self::DuplicateOrder => 'Duplicate Order',
            self::FakeOrder => 'Fake Order',
            self::NetworkIssue => 'Network Issue',
            self::NoAnswer => 'No Answer',
            self::PriceIssue => 'Price Issue',
        };
    }
}
