<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum OrderSource: string implements HasColor, HasLabel
{
    case Manual = 'manual';
    case Website = 'website';
    case Facebook = 'facebook';
    case Phone = 'phone';

    public function getLabel(): string
    {
        return ucfirst($this->value);
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Manual => 'warning',
            self::Website => 'success',
            self::Facebook => 'info',
            self::Phone => 'gray',
        };
    }
}
