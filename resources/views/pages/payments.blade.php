@extends('layouts.app')
@section('title', __('Payment history'))
@section('robots', 'noindex,nofollow')
@section('content')
<h1>💳 {{ __('Payment history') }}</h1>
<h2>{{ __('Marketplace orders') }}</h2>
<div class="panel" style="overflow-x:auto">
    <table class="compare-table" style="min-width:640px">
        <thead><tr><th>{{ __('Date') }}</th><th>{{ __('Order reference') }}</th><th>{{ __('Payment method') }}</th><th>{{ __('Payment status') }}</th><th>{{ __('Total') }}</th><th>{{ __('Invoice') }}</th></tr></thead>
        <tbody>@forelse($orders as $order)
            <tr><td>{{ $order->created_at?->format('Y-m-d H:i') }}</td><td>{{ $order->ref }}</td><td>{{ $order->pay_method === 'cod' ? __('Cash on delivery') : strtoupper($order->pay_method) }}</td><td>{{ __('p_'.$order->pay_status) }}</td><td>{{ __('PKR') }} {{ pkr($order->total) }}</td><td>@if($order->status === 'completed' && $order->pay_status === 'confirmed')<a href="{{ route('orders.invoice', $order) }}">{{ __('View invoice') }}</a>@else—@endif</td></tr>
        @empty<tr><td colspan="6">{{ __('No marketplace orders yet.') }}</td></tr>@endforelse</tbody>
    </table>
</div>
{{ $orders->links() }}
<h2>{{ __('Plan payments') }}</h2>
<div class="panel" style="overflow-x:auto">
    <table class="compare-table" style="min-width:640px">
        <thead><tr><th>{{ __('Date') }}</th><th>{{ __('Plan') }}</th><th>{{ __('Amount') }}</th><th>{{ __('Method') }}</th><th>{{ __('Transaction ID / reference') }}</th><th>{{ __('Status') }}</th><th>{{ __('Admin note') }}</th><th>{{ __('Invoice') }}</th></tr></thead>
        <tbody>@forelse($payments as $payment)
            <tr><td>{{ $payment->created_at?->format('Y-m-d H:i') }}</td><td>{{ ucfirst($payment->plan) }}</td><td>{{ $payment->currency }} {{ pkr($payment->amount) }}</td><td>{{ $payment->payment_method === 'jazzcash' ? __('JazzCash') : ($payment->payment_method === 'easypaisa' ? __('Easypaisa') : __('Bank transfer')) }}</td><td dir="ltr">{{ $payment->provider_reference ?: '—' }}</td><td>{{ __('plan_payment_'.$payment->status) }}</td><td>{{ $payment->review_note ?: '—' }}</td><td>@if($payment->status === 'paid')<a href="/payments/{{ $payment->id }}/invoice">{{ __('View invoice') }}</a>@else—@endif</td></tr>
        @empty<tr><td colspan="8">{{ __('No plan payments yet.') }}</td></tr>@endforelse</tbody>
    </table>
</div>
{{ $payments->links() }}
@endsection
