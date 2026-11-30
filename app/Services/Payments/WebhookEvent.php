<?php

namespace App\Services\Payments;

final class WebhookEvent
{
    /** @param 'payment.received'|'payment.failed'|'ignored' $type */
    public function __construct(
        public readonly string $type,
        public readonly ?string $reference,
        public readonly ?string $providerReference,
        public readonly ?float $amount,
        public readonly ?string $message,
        public readonly bool $verified,   // checksum imehakikiwa?
        public readonly array $raw,
    ) {}
}
