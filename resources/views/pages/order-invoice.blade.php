@extends('layouts.app')
@section('title', __('Order invoice'))
@section('robots', 'noindex,nofollow')
@section('content')
<article class="panel" style="max-width:760px;margin:24px auto">
    <div class="acts" style="justify-content:space-between"><h1>{{ __('Order invoice') }}</h1><button type="button" class="ghost" onclick="window.print()">{{ __('Print / save as PDF') }}</button></div>
    <p><b>{{ __('Invoice') }}:</b> {{ $order->ref }}</p>
    <p><b>{{ __('Order reference') }}:</b> {{ $order->ref }}</p>
    <p><b>{{ __('Customer') }}:</b> {{ $order->name }} · {{ $order->phone }}</p>
    <p><b>{{ __('Date') }}:</b> {{ $order->completed_at?->format('Y-m-d H:i:s') ?? $order->updated_at?->format('Y-m-d H:i:s') }}</p>
    <hr>
    <h2>{{ __('Items') }}</h2>
    <ul>@foreach($order->listings as $listing)<li>{{ $listing->displayTitle() }} ({{ $listing->ref }}) — {{ __('PKR') }} {{ pkr($listing->pivot->price) }}</li>@endforeach</ul>
    <p><b>{{ __('Payment method') }}:</b> {{ $order->pay_method === 'cod' ? __('Cash on delivery') : strtoupper($order->pay_method) }}</p>
    <p><b>{{ __('Payment status') }}:</b> {{ __('p_'.$order->pay_status) }}</p>
    <p><b>{{ __('Total') }}:</b> {{ __('PKR') }} {{ pkr($order->total) }}</p>
    <p class="tag">{{ __('Paid') }}</p>
</article>
@endsection
