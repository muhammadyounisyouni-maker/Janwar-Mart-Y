@extends('layouts.app')
@section('title', __('Plan checkout'))
@section('robots', 'noindex,nofollow')
@section('content')
<section class="panel" style="max-width:620px;margin:20px auto">
    <h1>{{ __('Plan checkout') }} — {{ ucfirst($plan) }}</h1>
    <p>{{ __('Amount') }}: <b>{{ __('PKR') }} {{ pkr($amount) }}</b> / {{ __('month') }}</p>
    <p>{{ __('Transfer the exact amount to one of the accounts below, then enter the transaction ID. Admin approval activates your plan.') }}</p>
    @if($methods)
        <form method="post" action="{{ route('plans.checkout.start') }}" style="display:grid;gap:12px;margin-top:16px">
            @csrf
            <input type="hidden" name="plan" value="{{ $plan }}">
            <input type="hidden" name="idempotency_key" value="{{ old('idempotency_key', $idempotencyKey) }}">
            @foreach($methods as $method)
                <label class="pmo">
                    <input type="radio" name="payment_method" value="{{ $method['value'] }}" @checked(old('payment_method', $loop->first ? $method['value'] : null) === $method['value']) required>
                    <span><b>{{ __($method['label']) }}</b><br><small dir="ltr">{{ $method['details'] }}</small></span>
                </label>
            @endforeach
            <label for="transaction_id">{{ __('Transaction ID / reference') }}</label>
            <input id="transaction_id" name="transaction_id" value="{{ old('transaction_id') }}" required minlength="3" maxlength="120" autocomplete="off">
            <small>{{ __('Your plan remains unchanged until an admin verifies this transfer.') }}</small>
            <button type="submit">{{ __('Submit payment for admin approval') }}</button>
            <a class="btn ghost" href="/plans">{{ __('Cancel') }}</a>
        </form>
    @else
        <div class="note" role="status">{{ __('Plan payment accounts have not been configured yet. Please contact the admin.') }}</div>
        <a class="btn" href="{{ route('contact') }}">{{ __('Contact admin') }}</a>
    @endif
</section>
@endsection
