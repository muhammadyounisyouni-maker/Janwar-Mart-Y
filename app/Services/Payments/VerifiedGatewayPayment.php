<?php

namespace App\Services\Payments;

/** Construct only after an adapter verifies the provider event and server-side payment status. */
final readonly class VerifiedGatewayPayment
{
    public function __construct(
        public string $provider,
        public string $providerReference,
        public int $amount,
        public string $currency,
        public string $status,
    ) {}
}
