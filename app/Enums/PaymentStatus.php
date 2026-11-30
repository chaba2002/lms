<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case Pending = 'pending';
    case Successful = 'successful';
    case Failed = 'failed';
    case Review = 'review';
    case Refunded = 'refunded';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Inasubiri',
            self::Successful => 'Imefanikiwa',
            self::Failed => 'Imeshindwa',
            self::Review => 'Inahitaji ukaguzi',
            self::Refunded => 'Imerudishwa',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Pending => 'yellow',
            self::Successful => 'green',
            self::Failed => 'red',
            self::Review => 'orange',
            self::Refunded => 'purple',
        };
    }
}
