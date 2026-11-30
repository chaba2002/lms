<?php

namespace App\Services\Payments;

final class GatewayStatus
{
    /** @param 'successful'|'failed'|'pending'|'unknown' $status */
    public function __construct(
        public readonly string $status,
        public readonly ?string $providerReference = null,
        public readonly ?float $amount = null,
        public readonly ?string $message = null,
        public readonly array $raw = [],
    ) {}
}
