<?php

namespace App\Services;

use App\Models\{AdminNotification, PlanPayment, Setting, User, UserNotification};
use App\Services\Payments\{PaymentCheckout, PaymentGateway, VerifiedGatewayPayment};
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

class PlanPaymentService
{
    public function gatewayReady(): bool
    {
        return filled(config('payments.provider'))
            && filled(config('payments.merchant_id'))
            && filled(config('payments.api_key'))
            && filled(config('payments.api_secret'))
            && filled(config('payments.webhook_secret'))
            && config('payments.sandbox_verified') === true
            && app()->bound(PaymentGateway::class);
    }

    /** @throws \DomainException */
    public function begin(User $user, string $plan, string $method, string $idempotencyKey): PlanPayment
    {
        if (!$this->gatewayReady()) {
            throw new \DomainException(__('Secure checkout is unavailable until one payment aggregator is selected, configured and sandbox-verified.'));
        }
        if (!in_array($plan, ['silver', 'gold'], true) || !in_array($method, ['jazzcash', 'easypaisa', 'card'], true)) {
            throw new \DomainException(__('Invalid plan or payment method.'));
        }

        $amount = (int) config('janwar.plan_prices.'.$plan);
        $provider = (string) config('payments.provider');
        $payment = PlanPayment::where('idempotency_key', $idempotencyKey)->first();
        if ($payment) {
            if ((int) $payment->user_id !== (int) $user->id || $payment->plan !== $plan || $payment->payment_method !== $method) {
                throw new \DomainException(__('This checkout request has already been used. Start a new checkout.'));
            }
            if ($payment->checkout_url) return $payment;
        } else {
            try {
                $payment = PlanPayment::create([
                    'user_id' => $user->id,
                    'plan' => $plan,
                    'payment_method' => $method,
                    'provider' => $provider,
                    'idempotency_key' => $idempotencyKey,
                    'amount' => $amount,
                    'currency' => config('payments.currency', 'PKR'),
                    'status' => 'pending',
                ]);
            } catch (QueryException $e) {
                $payment = PlanPayment::where('idempotency_key', $idempotencyKey)->first();
                if (!$payment) throw $e;
                if ((int) $payment->user_id !== (int) $user->id || $payment->plan !== $plan || $payment->payment_method !== $method) {
                    throw new \DomainException(__('This checkout request has already been used. Start a new checkout.'));
                }
            }
        }

        if ($payment->status !== 'pending') throw new \DomainException(__('This checkout is no longer pending.'));
        $checkout = app(PaymentGateway::class)->createCheckout($payment, $idempotencyKey);
        $checkoutScheme = parse_url($checkout->checkoutUrl, PHP_URL_SCHEME);
        if (!filter_var($checkout->checkoutUrl, FILTER_VALIDATE_URL) || $checkoutScheme !== 'https') {
            throw new \DomainException(__('The payment provider returned an invalid checkout address.'));
        }
        $payment->update(['checkout_url' => $checkout->checkoutUrl, 'provider_reference' => $checkout->providerReference]);

        return $payment->fresh();
    }

    /** @throws \DomainException */
    public function submitManual(User $user, string $plan, string $method, string $reference, string $idempotencyKey): PlanPayment
    {
        if (!in_array($plan, ['silver', 'gold'], true) || !in_array($method, ['jazzcash', 'easypaisa', 'bank'], true)) {
            throw new \DomainException(__('Invalid plan or payment method.'));
        }

        $reference = trim($reference);
        if ($reference === '' || mb_strlen($reference) > 120) {
            throw new \DomainException(__('Enter a valid transaction ID.'));
        }

        $accounts = Setting::payAccounts();
        $accountConfigured = match ($method) {
            'jazzcash' => filled(data_get($accounts, 'jazz.no')),
            'easypaisa' => filled(data_get($accounts, 'easy.no')),
            'bank' => filled(data_get($accounts, 'bank.iban')),
        };
        if (!$accountConfigured) {
            throw new \DomainException(__('This payment method is not available.'));
        }

        $existing = PlanPayment::where('idempotency_key', $idempotencyKey)->first();
        if ($existing) {
            if ((int) $existing->user_id !== (int) $user->id || $existing->plan !== $plan
                || $existing->payment_method !== $method || $existing->provider_reference !== $reference
                || $existing->provider !== 'manual') {
                throw new \DomainException(__('This checkout request has already been used. Start a new checkout.'));
            }
            if ($existing->status !== 'pending') {
                throw new \DomainException(__('This checkout is no longer pending.'));
            }
            return $existing;
        }

        try {
            return DB::transaction(function () use ($user, $plan, $method, $reference, $idempotencyKey) {
                $payment = PlanPayment::create([
                    'user_id' => $user->id,
                    'plan' => $plan,
                    'payment_method' => $method,
                    'provider' => 'manual',
                    'provider_reference' => $reference,
                    'idempotency_key' => $idempotencyKey,
                    'amount' => (int) config('janwar.plan_prices.'.$plan),
                    'currency' => config('payments.currency', 'PKR'),
                    'status' => 'pending',
                ]);
                AdminNotification::notify('💳', "Manual plan payment {$payment->id} from {$user->name} is waiting for verification");

                return $payment;
            });
        } catch (QueryException $e) {
            $existing = PlanPayment::where('idempotency_key', $idempotencyKey)->first();
            if ($existing && (int) $existing->user_id === (int) $user->id && $existing->plan === $plan
                && $existing->payment_method === $method && $existing->provider_reference === $reference
                && $existing->provider === 'manual' && $existing->status === 'pending') {
                return $existing;
            }
            if (PlanPayment::where('provider_reference', $reference)->exists()) {
                throw new \DomainException(__('This transaction ID has already been submitted.'));
            }
            throw $e;
        }
    }

    /** @throws \DomainException */
    public function reviewManual(PlanPayment $payment, User $admin, string $action, ?string $note = null): void
    {
        if (!in_array($action, ['approve', 'reject'], true)) {
            throw new \DomainException(__('Invalid payment review action.'));
        }

        DB::transaction(function () use ($payment, $admin, $action, $note) {
            $locked = PlanPayment::whereKey($payment->id)->lockForUpdate()->firstOrFail();
            if ($locked->provider !== 'manual' || $locked->status !== 'pending') {
                throw new \DomainException(__('Only pending manual payments can be reviewed.'));
            }

            if ($action === 'reject') {
                $locked->update([
                    'status' => 'rejected',
                    'review_note' => trim((string) $note),
                    'reviewed_at' => now(),
                    'reviewer_id' => $admin->id,
                ]);
                UserNotification::notify(
                    $locked->user_id,
                    $admin->id,
                    'plan_payment',
                    __('Your plan payment was rejected.') . ' ' . trim((string) $note),
                    '/payments'
                );

                return;
            }

            $expectedAmount = (int) config('janwar.plan_prices.'.$locked->plan);
            if (!$locked->provider_reference || !$expectedAmount || (int) $locked->amount !== $expectedAmount
                || strtoupper($locked->currency) !== strtoupper((string) config('payments.currency', 'PKR'))) {
                throw new \DomainException(__('Payment details do not match the selected plan.'));
            }

            $locked->update([
                'status' => 'paid',
                'review_note' => null,
                'paid_at' => now(),
                'reviewed_at' => now(),
                'reviewer_id' => $admin->id,
            ]);
            $user = User::whereKey($locked->user_id)->lockForUpdate()->firstOrFail();
            $user->forceFill(['plan' => $locked->plan, 'plan_expires_at' => now()->addMonth()])->save();
            UserNotification::notify($user->id, $admin->id, 'plan_payment', __('Your plan payment was confirmed.'), '/payments');
            AdminNotification::notify('💳', "Manual plan payment {$locked->id} confirmed for {$user->name}");
        });
    }

    /**
     * Applies only a provider-verified success result. Returns false for an identical replay.
     * @throws \DomainException
     */
    public function settle(PlanPayment $payment, VerifiedGatewayPayment $confirmation): bool
    {
        if ($confirmation->status !== 'paid' || $confirmation->providerReference === '') {
            throw new \DomainException(__('The provider has not confirmed a successful payment.'));
        }

        return DB::transaction(function () use ($payment, $confirmation) {
            $locked = PlanPayment::whereKey($payment->id)->lockForUpdate()->firstOrFail();
            $reference = trim($confirmation->providerReference);
            $currency = strtoupper($confirmation->currency);

            if ($locked->status === 'paid') {
                if ($locked->provider_reference === $reference && (int) $locked->amount === $confirmation->amount && $locked->currency === $currency) {
                    return false;
                }
                throw new \DomainException(__('This payment has already been settled with different details.'));
            }
            if ($locked->status !== 'pending') throw new \DomainException(__('This checkout is no longer pending.'));
            if ($locked->provider !== $confirmation->provider || (int) $locked->amount !== $confirmation->amount || $locked->currency !== $currency) {
                throw new \DomainException(__('The verified payment does not match the pending checkout.'));
            }
            if (PlanPayment::where('provider_reference', $reference)->where('id', '!=', $locked->id)->exists()) {
                throw new \DomainException(__('This provider transaction was already used.'));
            }

            $locked->update(['status' => 'paid', 'provider_reference' => $reference, 'paid_at' => now()]);
            $user = User::whereKey($locked->user_id)->lockForUpdate()->firstOrFail();
            $user->forceFill(['plan' => $locked->plan, 'plan_expires_at' => now()->addMonth()])->save();
            UserNotification::notify($user->id, null, 'plan_payment', __('Your plan payment was confirmed.'), '/payments');
            AdminNotification::notify('💳', "Plan payment {$locked->id} confirmed for {$user->name}");

            return true;
        });
    }
}
