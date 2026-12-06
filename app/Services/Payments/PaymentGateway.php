<?php

namespace App\Services\Payments;

use App\Models\PlanPayment;
use Illuminate\Http\Request;

/**
 * A provider adapter must use server credentials to create checkout and verify notifications.
 * Never trust a browser redirect or a client-supplied success value as payment confirmation.
 */
interface PaymentGateway
{
    public function createCheckout(PlanPayment $payment, string $idempotencyKey): PaymentCheckout;

    public function verifyNotification(Request $request): VerifiedGatewayPayment;
}
