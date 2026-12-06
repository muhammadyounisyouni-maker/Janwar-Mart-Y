@extends('layouts.app')
@section('route', 'auth')
@section('content')
<style>
.auth{max-width:480px;margin:0 auto}
.auth-hero{text-align:center;padding:14px 0 4px}
.auth-logo{display:block;width:76px;height:76px;border-radius:22px;object-fit:cover;margin:0 auto 10px;box-shadow:0 10px 24px #0004,0 0 0 2px color-mix(in srgb,var(--gold,#F2B705) 55%,transparent)}
.auth-hero h2{margin:6px 0 2px}.auth-hero p{margin:0;color:var(--sub);font-size:14px}
.seg{display:grid;grid-template-columns:1fr 1fr;gap:4px;padding:4px;border:1px solid var(--bd);border-radius:16px;background:var(--card);margin:16px 0 12px}
.seg a{text-align:center;padding:10px 6px;border-radius:12px;text-decoration:none;color:var(--sub);font-weight:700;transition:background .2s,color .2s}
.seg a.on{background:var(--g);color:#fff;box-shadow:0 4px 12px color-mix(in srgb,var(--g) 35%,transparent)}
.auth form.panel{display:grid;gap:12px;padding:20px;box-shadow:0 12px 32px #0000001a}
.fld{position:relative}
.fld .ic{position:absolute;inset-inline-start:14px;top:50%;transform:translateY(-50%);pointer-events:none;font-size:18px;opacity:.75;line-height:1}
.fld input{padding-inline-start:44px}
.fld.pw input{padding-inline-end:52px}
.fld input:focus{border-color:var(--g);box-shadow:0 0 0 4px color-mix(in srgb,var(--g) 18%,transparent);outline:none}
.auth .eye{position:absolute;inset-inline-end:6px;top:50%;transform:translateY(-50%);width:42px;min-height:40px;height:40px;padding:0;background:transparent;color:var(--sub);box-shadow:none;border-radius:10px}
.auth .eye:hover{background:color-mix(in srgb,var(--g) 12%,transparent);transform:translateY(-50%);box-shadow:none}
.auth .eye svg{width:22px;height:22px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.auth .eye .off{display:none}.auth .eye.on .off{display:block}.auth .eye.on .see{display:none}
.caps{display:none;color:var(--warn);font-size:13px;margin-top:-6px}.caps.show{display:block}
.meter{display:none;gap:6px;align-items:center;margin-top:-4px}.meter.show{display:flex}
.meter i{flex:1;height:6px;border-radius:99px;background:var(--bd);transition:background .2s}
.meter small{min-width:64px;text-align:end;color:var(--sub)}
.meter[data-s="1"] i:nth-child(-n+1){background:var(--err)}
.meter[data-s="2"] i:nth-child(-n+2){background:var(--warn)}
.meter[data-s="3"] i:nth-child(-n+3){background:var(--g)}
.auth button[type=submit],.auth form>button:not([type]){min-height:52px;font-size:17px}
.auth button.busy{opacity:.75;pointer-events:none}
.auth button.busy::after{content:"";width:16px;height:16px;border:2px solid #fff6;border-top-color:#fff;border-radius:50%;animation:spin .7s linear infinite}
@keyframes spin{to{transform:rotate(360deg)}}
.auth .sub-links{display:flex;justify-content:space-between;gap:8px;flex-wrap:wrap;align-items:center}
.auth .sub-links a{color:var(--g);font-weight:600;text-decoration:none}
.sec-note{display:flex;gap:8px;align-items:flex-start;padding:10px 12px;border-radius:12px;background:color-mix(in srgb,var(--g) 8%,var(--card));color:var(--sub);font-size:13px}
</style>
<div class="auth">
<div class="auth-hero">
  <img class="auth-logo" src="/icons/icon-192.png" width="76" height="76" alt="{{ __('Janwar Mart') }}">
  <h2>@if($tab === 'signup'){{ __('Create your account') }}@elseif($tab === 'reset')🔑 {{ __('Reset password') }}@else{{ __('Welcome back') }}@endif</h2>
  <p>@if($tab === 'signup'){{ __('Buy and sell animals safely across Pakistan') }}@elseif($tab === 'reset'){{ __('We will send a code to your phone') }}@else{{ __('Log in to your Janwar Mart account') }}@endif</p>
</div>
@if($tab !== 'reset')
<nav class="seg" aria-label="{{ __('Account') }}"><a class="{{ $tab === 'login' ? 'on' : '' }}" href="/login">{{ __('Log in') }}</a><a class="{{ $tab === 'signup' ? 'on' : '' }}" href="/register">{{ __('Sign up') }}</a></nav>
@endif
@if($tab === 'signup')
<form class="panel" method="post" action="/register">@csrf
  <div class="fld"><span class="ic">👤</span><input name="name" value="{{ old('name') }}" autocomplete="name" placeholder="{{ __('Your name') }} *" required></div>
  <div class="fld"><span class="ic">📱</span><input id="phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" value="{{ old('phone') }}" placeholder="{{ __('Phone') }} (03XXXXXXXXX) *" required></div>
  <div style="display:grid;grid-template-columns:2fr 1fr;gap:8px"><div class="fld"><span class="ic">🔢</span><input name="otp" inputmode="numeric" maxlength="6" autocomplete="one-time-code" placeholder="{{ __('Verification code (6 digits)') }} *" required></div><button type="button" class="ghost" data-otp="signup" data-phone="#phone" data-sent="{{ __('Code sent by SMS') }}">{{ __('Send code') }}</button></div>
  <small id="otpmsg" role="status"></small>
  <div class="fld"><span class="ic">✉️</span><input name="email" type="email" autocomplete="email" value="{{ old('email') }}" placeholder="{{ __('Email (optional)') }}"></div>
  <div class="fld pw"><span class="ic">🔒</span><input name="password" type="password" autocomplete="new-password" minlength="8" maxlength="72" placeholder="{{ __('Password (at least 8 characters)') }} *" required></div>
  <div class="caps">⚠️ {{ __('Caps Lock is on') }}</div>
  <div class="meter" data-s="1" aria-live="polite"><i></i><i></i><i></i><small></small></div>
  <div class="roles"><b>{{ __('Who are you?') }} *</b>
    @foreach(['buyer' => '🛒 '.__('I want to buy animals'), 'seller' => '🐄 '.__('I want to sell animals'), 'doctor' => '🩺 '.__('I am a vet doctor')] as $v => $t)<label class="pmo"><input type="radio" name="role" value="{{ $v }}" @checked(old('role', 'buyer') === $v)> {{ $t }}</label>@endforeach</div>
  <label class="pmo"><input type="checkbox" name="enable_2fa" value="1" @checked(old('enable_2fa'))> 🔐 {{ __('Protect my account with Google Authenticator (two-factor login)') }}</label>
  <button>{{ __('Sign up') }}</button>
  <div class="sec-note"><span>🛡️</span><span>{{ __('Your signup and login are recorded for safety (admin can see them).') }}</span></div>
</form>
@elseif($tab === 'reset')
<form class="panel" method="post" action="/password/reset">@csrf
  <div class="fld"><span class="ic">📱</span><input id="phone" name="phone" type="tel" inputmode="tel" value="{{ old('phone') }}" placeholder="{{ __('Phone') }} (03XXXXXXXXX) *" required></div>
  <div style="display:grid;grid-template-columns:2fr 1fr;gap:8px"><div class="fld"><span class="ic">🔢</span><input name="otp" inputmode="numeric" maxlength="6" autocomplete="one-time-code" placeholder="{{ __('Verification code (6 digits)') }}" required></div><button type="button" class="ghost" data-otp="reset" data-phone="#phone" data-sent="{{ __('If this phone is registered, a code was sent') }}">{{ __('Send code') }}</button></div>
  <small id="otpmsg" role="status"></small>
  <div class="fld pw"><span class="ic">🔒</span><input name="password" type="password" minlength="8" maxlength="72" autocomplete="new-password" placeholder="{{ __('New password') }} *" required></div>
  <div class="caps">⚠️ {{ __('Caps Lock is on') }}</div>
  <button>{{ __('Reset password') }}</button>
  <div class="sub-links"><a href="/login">← {{ __('Log in') }}</a></div>
</form>
@else
<form class="panel" method="post" action="/login">@csrf
  <div class="fld"><span class="ic">📱</span><input name="login" value="{{ old('login') }}" autocomplete="username" inputmode="email" autocapitalize="none" placeholder="{{ __('Phone or email') }}" required></div>
  <div><div class="fld pw"><span class="ic">🔒</span><input name="password" type="password" autocomplete="current-password" placeholder="{{ __('Password') }}" required></div><div class="caps">⚠️ {{ __('Caps Lock is on') }}</div></div>
  <div class="sub-links"><label class="pmo" style="padding:8px 12px"><input type="checkbox" name="remember" value="1"> {{ __('Keep me logged in') }}</label><a href="/password/reset">{{ __('Forgot password?') }}</a></div>
  <button>{{ __('Log in') }}</button>
  <div class="sec-note"><span>🔐</span><span>{{ __('If you turned on two-factor login, you will be asked for the code from Google Authenticator next.') }}</span></div>
</form>
@endif
</div>
<script>
(function () {
  var SHOW = @json(__('Show password')), HIDE = @json(__('Hide password')), WEAK = @json(__('Weak')), MID = @json(__('Medium')), STRONG = @json(__('Strong'));
  var eyeSvg = '<svg class="see" viewBox="0 0 24 24" aria-hidden="true"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg><svg class="off" viewBox="0 0 24 24" aria-hidden="true"><path d="M17.9 17.9A10.9 10.9 0 0 1 12 19C5 19 1 12 1 12a18.5 18.5 0 0 1 5.1-5.9M9.9 5.1A10.7 10.7 0 0 1 12 5c7 0 11 7 11 7a18.6 18.6 0 0 1-2.2 3.2M1 1l22 22"/><path d="M14.1 14.1a3 3 0 1 1-4.2-4.2"/></svg>';
  document.querySelectorAll('.auth .fld.pw').forEach(function (box) {
    var inp = box.querySelector('input'), btn = document.createElement('button');
    btn.type = 'button'; btn.className = 'eye'; btn.innerHTML = eyeSvg;
    btn.setAttribute('aria-label', SHOW); btn.title = SHOW; btn.setAttribute('aria-pressed', 'false');
    btn.addEventListener('click', function () {
      var show = inp.type === 'password';
      inp.type = show ? 'text' : 'password';
      btn.classList.toggle('on', show);
      btn.setAttribute('aria-pressed', show ? 'true' : 'false');
      btn.setAttribute('aria-label', show ? HIDE : SHOW); btn.title = show ? HIDE : SHOW;
      inp.focus();
    });
    box.appendChild(btn);
    var caps = box.parentNode.querySelector('.caps');
    if (caps) {
      var chk = function (e) { caps.classList.toggle('show', !!(e.getModifierState && e.getModifierState('CapsLock'))); };
      inp.addEventListener('keydown', chk); inp.addEventListener('keyup', chk);
      inp.addEventListener('blur', function () { caps.classList.remove('show'); });
    }
  });
  var meter = document.querySelector('.meter');
  if (meter) {
    var pi = document.querySelector('input[name=password]'), lab = meter.querySelector('small');
    pi.addEventListener('input', function () {
      var v = pi.value, s = 0;
      if (!v) { meter.classList.remove('show'); return; }
      if (v.length >= 8) s++;
      if (v.length >= 9 && /[a-z]/.test(v) && /[A-Z0-9]/.test(v)) s++;
      if (v.length >= 10 && /[A-Za-z]/.test(v) && /\d/.test(v) && /[^A-Za-z0-9]/.test(v)) s++;
      s = Math.max(s, 1);
      meter.classList.add('show'); meter.dataset.s = s; lab.textContent = [WEAK, MID, STRONG][s - 1];
    });
  }
  var WAIT = @json(__('Please wait…'));
  document.querySelectorAll('.auth form').forEach(function (f) {
    f.addEventListener('submit', function () {
      var b = f.querySelector('button:not([type=button])');
      if (b && !b.classList.contains('busy')) { b.classList.add('busy'); b.dataset.t = b.textContent; b.textContent = WAIT; setTimeout(function () { b.classList.remove('busy'); b.textContent = b.dataset.t; }, 8000); }
    });
  });
  var first = document.querySelector('.auth form input:not([type=hidden]):not([type=checkbox]):not([type=radio])');
  if (first && window.matchMedia('(min-width:700px)').matches) first.focus();
})();
</script>
@endsection
