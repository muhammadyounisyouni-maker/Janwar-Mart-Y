<?php

namespace App\Http\Controllers;

use App\Models\{PlanPayment, Setting};
use App\Services\PlanPaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PlanPaymentController extends Controller
{
    public function checkout(Request $request)
    {
        $data = $request->validate(['plan' => 'required|in:silver,gold']);
        $accounts = Setting::payAccounts();
        $methods = [];
        if (filled(data_get($accounts, 'jazz.no'))) {
            $methods[] = ['value' => 'jazzcash', 'label' => 'JazzCash', 'details' => trim(data_get($accounts, 'jazz.title').' · '.data_get($accounts, 'jazz.no'), ' ·')];
        }
        if (filled(data_get($accounts, 'easy.no'))) {
            $methods[] = ['value' => 'easypaisa', 'label' => 'Easypaisa', 'details' => trim(data_get($accounts, 'easy.title').' · '.data_get($accounts, 'easy.no'), ' ·')];
        }
        if (filled(data_get($accounts, 'bank.iban'))) {
            $methods[] = ['value' => 'bank', 'label' => __('Bank transfer'), 'details' => trim(data_get($accounts, 'bank.bank').' · '.data_get($accounts, 'bank.title').' · '.data_get($accounts, 'bank.iban'), ' ·')];
        }

        return view('pages.plan-checkout', [
            'plan' => $data['plan'],
            'amount' => (int) config('janwar.plan_prices.'.$data['plan']),
            'methods' => $methods,
            'idempotencyKey' => (string) Str::uuid(),
        ]);
    }

    public function start(Request $request, PlanPaymentService $payments)
    {
        $data = $request->validate([
            'plan' => 'required|in:silver,gold',
            'payment_method' => 'required|in:jazzcash,easypaisa,bank',
            'transaction_id' => 'required|string|min:3|max:120',
            'idempotency_key' => 'required|uuid',
        ]);

        try {
            $payments->submitManual($request->user(), $data['plan'], $data['payment_method'], $data['transaction_id'], $data['idempotency_key']);
        } catch (\DomainException $e) {
            return back()->withInput()->withErrors(['payment' => $e->getMessage()]);
        }

        return redirect()->route('payments')->with('ok', __('Your plan payment request was sent for admin verification.'));
    }

    public function history(Request $request)
    {
        return view('pages.payments', [
            'payments' => $request->user()->planPayments()->latest('id')->paginate(20, ['*'], 'plan_page'),
            'orders' => $request->user()->orders()->with('listings')->latest('id')->paginate(20, ['*'], 'order_page'),
        ]);
    }

    public function invoice(Request $request, PlanPayment $payment)
    {
        abort_unless((int) $payment->user_id === (int) $request->user()->id && $payment->status === 'paid', 404);
        return view('pages.invoice', ['payment' => $payment->load('user')]);
    }
}
