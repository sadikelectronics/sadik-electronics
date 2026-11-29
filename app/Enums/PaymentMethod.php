<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum PaymentMethod: string implements HasLabel
{
    case Cash = 'cash';
    case SslCommerz = 'sslcommerz';
    case Bkash = 'bkash';
    case Nagad = 'nagad';
    case Rocket = 'rocket';
    case Upay = 'upay';
    case Card = 'card';
    case BankTransfer = 'bank_transfer';

    public function getLabel(): string
    {
        return match ($this) {
            self::Cash => 'Cash Received',
            self::SslCommerz => 'SSLCOMMERZ',
            self::Bkash => 'bKash Payment',
            self::Nagad => 'Nagad Payment',
            self::Rocket => 'Rocket Payment',
            self::Upay => 'Upay payment',
            self::Card => 'Card Payment',
            self::BankTransfer => 'Bank Transfer',
        };
    }
}
