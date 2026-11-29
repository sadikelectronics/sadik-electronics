<?php

namespace App\Models\Concerns;

trait HasWhatsAppNumber
{
    /** 01898885400 / +8801898885400 -> 8801898885400 (the form wa.me needs). */
    public function waNumber(): string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->phone);

        if (str_starts_with($digits, '880')) {
            return $digits;
        }

        return str_starts_with($digits, '0') ? '88' . $digits : $digits;
    }
}
