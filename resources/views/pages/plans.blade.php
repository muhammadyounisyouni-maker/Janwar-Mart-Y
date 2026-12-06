@extends('layouts.app')
@section('route', 'plans')
@section('content')
<h2>💎 {{ __('Plans') }}</h2>
<div class="plans">
  <div class="plan"><h3>Basic</h3><div class="pp2">{{ __('Free') }}</div><ul><li>✔ {{ config('janwar.plans.basic') }} {{ __('ads') }}</li><li>✔ {{ __('Admin verification') }}</li></ul><button class="ghost" disabled>{{ __('Current basic plan') }}</button></div>
  @foreach(['silver' => 10, 'gold' => 999] as $k => $n)
  <div class="plan {{ $k === 'gold' ? 'hot' : '' }}"><h3>{{ ucfirst($k) }}</h3><div class="pp2">Rs {{ pkr(config('janwar.plan_prices.'.$k)) }}<small>/{{ __('month') }}</small></div>
    <ul><li>✔ {{ $k === 'gold' ? __('Unlimited') : $n }} {{ __('ads') }}</li><li>✔ {{ __('Priority support') }}</li></ul>
    @auth<a class="btn" href="{{ route('plans.checkout', ['plan' => $k]) }}" @if(auth()->user()->effectivePlan() === $k) aria-disabled="true" onclick="return false" @endif>{{ auth()->user()->effectivePlan() === $k ? __('Your plan') : __('Continue to secure checkout') }}</a>
    @else<a class="btn" href="/login">{{ __('Log in to request') }}</a>@endauth</div>
  @endforeach
</div><p class="note" style="margin-top:12px">{{ __('Transfer payment manually; your selected plan activates after admin verification.') }}</p>
@endsection
