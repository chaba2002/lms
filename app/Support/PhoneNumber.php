<?php

namespace App\Support;

class PhoneNumber
{
    /** 0712 345 678, +255712345678, 712345678 → 255712345678 */
    public static function normalize(?string $phone): ?string
    {
        if (! $phone) return null;

        $d = preg_replace('/\D+/', '', $phone);

        if (str_starts_with($d, '255') && strlen($d) === 12) return $d;
        if (str_starts_with($d, '0') && strlen($d) === 10) return '255' . substr($d, 1);
        if (strlen($d) === 9) return '255' . $d;

        return $d; // batili, validation itakataa
    }
}