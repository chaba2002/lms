<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Pending = 'pending';
    case Paid = 'paid';
    case Expired = 'expired';
    case Cancelled = 'cancelled';
    case Refunded = 'refunded';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Inasubiri malipo',
            self::Paid => 'Imelipwa',
            self::Expired => 'Imeisha muda',
            self::Cancelled => 'Imeghairiwa',
            self::Refunded => 'Pesa imerudishwa',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Pending => 'yellow',
            self::Paid => 'green',
            self::Expired => 'secondary',
            self::Cancelled => 'red',
            self::Refunded => 'purple',
        };
    }
}
