@extends('layouts.app')
@section('title', __('Two-factor authentication'))
@section('content')
<section class="panel" style="max-width:620px;margin:24px auto">
    <h2>{{ __('Two-factor authentication') }}</h2>
    @if($enabled)
        <p class="note">{{ __('Two-factor login is enabled for your account.') }}</p>
        <form method="post" action="/two-factor/disable" style="display:grid;gap:12px">
            @csrf
            <label for="password">{{ __('Current password') }}</label>
            <input id="password" type="password" name="password" autocomplete="current-password" required>
            <label for="disable-code">{{ __('Authenticator code') }}</label>
            <input id="disable-code" name="code" inputmode="numeric" autocomplete="one-time-code" maxlength="10" required>
            <button class="ghost" type="submit">{{ __('Turn off two-factor authentication') }}</button>
        </form>
    @else
        <p>{{ __('Add this account to an authenticator app, then enter the code it displays.') }}</p>
        <p><b>{{ __('Account') }}:</b> {{ $u->phone }}</p>
        <p><b>{{ __('Setup key') }}:</b> <code dir="ltr">{{ $secret }}</code></p>
        <p><a href="{{ $uri }}">{{ __('Open authenticator setup link') }}</a></p>
        <form method="post" action="/two-factor/enable" style="display:grid;gap:12px">
            @csrf
            <label for="enable-code">{{ __('Authenticator code') }}</label>
            <input id="enable-code" name="code" inputmode="numeric" autocomplete="one-time-code" maxlength="10" required>
            <button type="submit">{{ __('Verify and enable') }}</button>
        </form>
    @endif
    @if(is_array($recovery) && count($recovery))
        <div class="note" role="status">
            <b>{{ __('Save these recovery codes now. Each code can only be used once.') }}</b>
            <ul>@foreach($recovery as $code)<li><code dir="ltr">{{ $code }}</code></li>@endforeach</ul>
        </div>
    @endif
</section>
@endsection
