@extends('layouts.app')
@section('title', __('Two-factor authentication'))
@section('content')
<section class="panel" style="max-width:520px;margin:24px auto">
    <h2>{{ __('Confirm your sign-in') }}</h2>
    <p>{{ __('Enter the current code from your authenticator app, or use one unused recovery code.') }}</p>
    <form method="post" action="/two-factor" style="display:grid;gap:12px">
        @csrf
        <label for="code">{{ __('Authenticator or recovery code') }}</label>
        <input id="code" name="code" inputmode="numeric" autocomplete="one-time-code" maxlength="20" required autofocus>
        @error('code')<small class="err">{{ $message }}</small>@enderror
        <button type="submit">{{ __('Verify and continue') }}</button>
    </form>
</section>
@endsection
