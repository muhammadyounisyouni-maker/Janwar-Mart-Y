@extends('layouts.app')
@section('title', __('Payment invoice'))
@section('robots', 'noindex,nofollow')
@section('content')
<article class="panel" style="max-width:720px;margin:24px auto">
    <div class="acts" style="justify-content:space-between"><h1>{{ __('Payment invoice') }}</h1><button type="button" class="ghost" onclick="window.print()">{{ __('Print / save as PDF') }}</button></div>
    <p><b>{{ __('Invoice') }}:</b> JM-PLAN-{{ $payment->id }}</p>
    <p><b>{{ __('Customer') }}:</b> {{ $payment->user->name }} · {{ $payment->user->phone }}</p>
    <p><b>{{ __('Plan') }}:</b> {{ ucfirst($payment->plan) }}</p>
    <p><b>{{ __('Payment method') }}:</b> {{ $payment->payment_method }}</p>
    <p><b>{{ __('Provider reference') }}:</b> {{ $payment->provider_reference }}</p>
    <p><b>{{ __('Paid at') }}:</b> {{ $payment->paid_at?->format('Y-m-d H:i:s') }}</p>
    <p><b>{{ __('Total') }}:</b> {{ $payment->currency }} {{ pkr($payment->amount) }}</p>
    <p class="tag">{{ __('Paid') }}</p>
</article>
@endsection
