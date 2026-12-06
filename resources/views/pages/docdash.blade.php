@extends('layouts.app')
@section('route', 'docdash')
@section('content')
@php
  $status = $doc?->status;
  $steps = [
    __('Registration submitted'),
    __('Documents received'),
    __('Admin review'),
    __('Public profile'),
  ];
  $completedSteps = match ($status) {
    'verified' => 4,
    'suspended' => 3,
    'pending', 'review', 'rejected' => 2,
    default => 0,
  };
  $statusCopy = [
    'pending' => __('Your application and documents are waiting for an admin to review them. Your profile will only appear publicly after approval.'),
    'review' => __('The admin needs to review your application or documents again. Check the note below, update your submission, and send it again.'),
    'verified' => __('Your documents have been approved by the admin. Your public doctor profile is now active.'),
    'rejected' => __('Your application was not approved. Review the admin note, correct your details or documents, and submit again.'),
    'suspended' => __('Your profile is currently suspended and is not visible publicly. Contact the admin for assistance.'),
  ];
@endphp
<style>
  #app[data-r=docdash]{max-width:1120px}
  .doctor-dashboard{--doctor-line:var(--bd);display:grid;gap:18px}
  .doctor-hero{position:relative;overflow:hidden;display:flex;align-items:center;justify-content:space-between;gap:20px;padding:clamp(20px,4vw,36px);border:1px solid color-mix(in srgb,var(--g) 20%,var(--bd));border-radius:24px;background:radial-gradient(circle at 100% 0,color-mix(in srgb,var(--g) 14%,transparent),transparent 40%),var(--card);box-shadow:0 12px 32px #0000000c}
  .doctor-identity{display:flex;align-items:center;gap:16px;min-width:0}
  .doctor-avatar{width:76px;height:76px;flex:none;display:grid;place-items:center;overflow:hidden;border-radius:22px;background:color-mix(in srgb,var(--g) 12%,var(--card));color:var(--g);font-size:30px;font-weight:800}
  .doctor-avatar img{width:100%;height:100%;object-fit:cover}
  .doctor-hero h1{margin:0 0 4px;font-size:clamp(21px,3vw,30px);line-height:1.5}
  .doctor-subtitle,.doctor-muted{color:var(--sub)}
  .doctor-meta{display:flex;gap:8px 14px;flex-wrap:wrap;margin-top:8px;font-size:14px}
  .doctor-status{display:inline-flex;align-items:center;gap:7px;padding:7px 12px;border:1px solid var(--doctor-line);border-radius:999px;background:var(--bg);font-weight:700;white-space:nowrap}
  .doctor-status::before{content:"";width:8px;height:8px;border-radius:50%;background:var(--warn)}
  .doctor-status.verified::before{background:var(--g)}
  .doctor-status.rejected::before,.doctor-status.suspended::before{background:var(--err)}
  .doctor-card{padding:clamp(16px,3vw,24px);border:1px solid var(--doctor-line);border-radius:20px;background:var(--card);box-shadow:0 5px 20px #00000008}
  .doctor-card h2,.doctor-card h3{margin:0 0 8px;padding:0}
  .doctor-card h2::before,.doctor-card h3::before{display:none}
  .doctor-section-head{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:16px}
  .doctor-section-head p{margin:2px 0 0;color:var(--sub)}
  .doctor-status-panel{display:grid;grid-template-columns:auto 1fr;gap:14px;align-items:start}
  .doctor-status-icon{width:46px;height:46px;display:grid;place-items:center;border-radius:15px;background:color-mix(in srgb,var(--warn) 14%,var(--card));font-size:22px}
  .doctor-status-panel.verified .doctor-status-icon{background:color-mix(in srgb,var(--g) 14%,var(--card))}
  .doctor-status-panel.rejected .doctor-status-icon,.doctor-status-panel.suspended .doctor-status-icon{background:color-mix(in srgb,var(--err) 12%,var(--card))}
  .doctor-status-panel p{margin:0;color:var(--sub)}
  .doctor-status-panel .note{margin-top:12px;color:var(--tx)}
  .doctor-actions{display:flex;flex-wrap:wrap;gap:9px;margin-top:16px}
  .doctor-actions .btn{min-height:44px}
  .doctor-progress{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px}
  .doctor-step{position:relative;min-width:0;padding:13px;border:1px solid var(--doctor-line);border-radius:14px;background:var(--bg);color:var(--sub);font-size:13px}
  .doctor-step b{display:block;margin-bottom:4px;color:var(--tx);font-size:14px}
  .doctor-step.done{border-color:color-mix(in srgb,var(--g) 35%,var(--doctor-line))}
  .doctor-step.done .step-mark{color:var(--g)}
  .doctor-step.current{border-color:var(--warn);background:color-mix(in srgb,var(--warn) 8%,var(--card))}
  .step-mark{display:block;margin-bottom:5px;font-weight:800}
  .doctor-checks,.doctor-stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px}
  .doctor-check,.doctor-stat{padding:14px;border:1px solid var(--doctor-line);border-radius:14px;background:var(--bg)}
  .doctor-check{display:flex;align-items:flex-start;gap:10px}
  .doctor-check-icon{font-size:18px;color:var(--g)}
  .doctor-check b,.doctor-stat b{display:block}
  .doctor-check small,.doctor-stat span{color:var(--sub)}
  .doctor-stat b{font-size:24px;color:var(--g);line-height:1.3}
  .doctor-questions{display:grid;gap:12px}
  .doctor-question{padding:18px;border:1px solid var(--doctor-line);border-radius:18px;background:var(--card)}
  .doctor-question-top{display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap}
  .doctor-question p{margin:10px 0}
  .doctor-photos{display:flex;gap:8px}
  .doctor-photos img{width:82px;height:82px;object-fit:cover;border-radius:12px}
  .doctor-history summary{cursor:pointer;font-weight:700}
  @media(max-width:680px){.doctor-hero{align-items:flex-start;flex-direction:column}.doctor-progress,.doctor-checks{grid-template-columns:repeat(2,minmax(0,1fr))}.doctor-stats{grid-template-columns:repeat(3,minmax(0,1fr))}}
  @media(max-width:420px){.doctor-identity{align-items:flex-start}.doctor-avatar{width:58px;height:58px;border-radius:17px}.doctor-stats{grid-template-columns:1fr}.doctor-step{padding:10px 8px;font-size:12px}.doctor-step b{font-size:12px}}
</style>

<div class="doctor-dashboard">
  <div class="doctor-section-head">
    <div><h2>🩺 {{ __('Doctor dashboard') }}</h2><p>{{ __('Your verification, profile and owner questions in one place.') }}</p></div>
    @if($doc)<span class="doctor-status {{ $status }}">{{ __('ds_'.$status) }}</span>@endif
  </div>

  @if(!$doc)
    <section class="doctor-card doctor-status-panel">
      <div class="doctor-status-icon">📝</div>
      <div><h3>{{ __('Start your doctor registration') }}</h3><p>{{ __('Submit your professional details and documents. The admin must approve your application before your profile becomes public.') }}</p>
        <div class="doctor-actions"><a class="btn" href="{{ route('doctor.register') }}">{{ __('Register as a doctor') }} <span aria-hidden="true">→</span></a></div>
      </div>
    </section>
  @else
    <section class="doctor-hero">
      <div class="doctor-identity">
        <div class="doctor-avatar">@if($doc->photo)<img src="{{ asset('storage/'.$doc->photo) }}" alt="{{ $doc->name }}">@else{{ mb_substr($doc->name, 0, 1) }}@endif</div>
        <div>
          <div class="doctor-subtitle">{{ __('Welcome to your professional workspace') }}</div>
          <h1>{{ $doc->name }}</h1>
          <div class="doctor-meta"><span dir="ltr">{{ $doc->ref }}</span><span>{{ $doc->qual }}</span><span>{{ city_name($doc->city) }}</span></div>
        </div>
      </div>
      @if($status === 'verified')<a class="btn" href="{{ route('doctors') }}">{{ __('View public doctor directory') }} <span aria-hidden="true">→</span></a>@endif
    </section>

    <section class="doctor-card doctor-status-panel {{ $status }}">
      <div class="doctor-status-icon">{{ $status === 'verified' ? '✓' : (in_array($status, ['rejected', 'suspended'], true) ? '!' : '⏳') }}</div>
      <div>
        <h3>{{ __('Verification status') }} · {{ __('ds_'.$status) }}</h3>
        <p>{{ $statusCopy[$status] ?? __('Your application status is being managed by the admin.') }}</p>
        @if($doc->note)<div class="note"><b>{{ __('Admin note') }}:</b> {{ $doc->note }}</div>@endif
        @if(in_array($status, ['rejected', 'review'], true))
          <div class="doctor-actions"><a class="btn" href="{{ route('doctor.register') }}">{{ __('Update and send again') }} <span aria-hidden="true">→</span></a></div>
        @endif
      </div>
    </section>

    <section class="doctor-card">
      <div class="doctor-section-head"><div><h3>{{ __('Verification progress') }}</h3><p>{{ __('Your profile is only published after admin approval.') }}</p></div></div>
      <div class="doctor-progress">
        @foreach($steps as $i => $step)
          @php
            $done = $i < $completedSteps;
            $current = !$done && (($i === 2 && in_array($status, ['pending', 'review'], true)) || ($i === 3 && $status === 'suspended'));
            $stepLabel = $step;
            if ($i === 2 && $status === 'rejected') $stepLabel = __('Admin decision: rejected');
            if ($i === 3 && $status === 'suspended') $stepLabel = __('Public profile: suspended');
          @endphp
          <div class="doctor-step {{ $done ? 'done' : '' }} {{ $current ? 'current' : '' }}">
            <span class="step-mark">{{ $done ? '✓' : ($current ? '●' : '○') }} {{ $i + 1 }}</span>
            <b>{{ $stepLabel }}</b>
            <span>{{ $done ? __('Complete') : ($current ? __('In progress') : __('Waiting')) }}</span>
          </div>
        @endforeach
      </div>
    </section>

    <section class="doctor-card">
      <div class="doctor-section-head"><div><h3>{{ __('Submitted verification details') }}</h3><p>{{ __('These documents are private and available only to the admin.') }}</p></div></div>
      <div class="doctor-checks">
        <div class="doctor-check"><span class="doctor-check-icon">✓</span><div><b>{{ __('Professional details') }}</b><small>{{ $doc->qual }} · {{ $doc->uni }}</small></div></div>
        <div class="doctor-check"><span class="doctor-check-icon">✓</span><div><b>{{ __('Veterinary registration') }}</b><small>{{ __('Registration number') }}: <span dir="ltr">{{ $doc->reg }}</span></small></div></div>
        <div class="doctor-check"><span class="doctor-check-icon">{{ $doc->cert_path ? '✓' : '!' }}</span><div><b>{{ __('Degree certificate') }}</b><small>{{ $doc->cert_path ? __('Received for admin review') : __('Not uploaded') }}</small></div></div>
        <div class="doctor-check"><span class="doctor-check-icon">{{ $doc->lic_path ? '✓' : '!' }}</span><div><b>{{ __('Registration / licence document') }}</b><small>{{ $doc->lic_path ? __('Received for admin review') : __('Not uploaded') }}</small></div></div>
      </div>
    </section>

    @if($status === 'verified')
      <section class="doctor-card">
        <div class="doctor-section-head"><div><h3>💬 {{ __('Questions from owners') }}</h3><p>{{ __('Reply to consultation requests from your dashboard.') }}</p></div></div>
        <div class="doctor-stats">
          <div class="doctor-stat"><b>{{ $consultationStats['total'] }}</b><span>{{ __('All questions') }}</span></div>
          <div class="doctor-stat"><b>{{ $consultationStats['new'] }}</b><span>{{ __('Waiting for your reply') }}</span></div>
          <div class="doctor-stat"><b>{{ $consultationStats['answered'] }}</b><span>{{ __('Answered') }}</span></div>
        </div>
      </section>
      <div class="doctor-questions">
        @forelse($cons as $c)
          <article class="doctor-question">
            <div class="doctor-question-top"><b dir="ltr">{{ $c->ref }}</b><span class="tag">{{ $c->status === 'new' ? __('New') : __('Answered') }}</span></div>
            @if($c->animal)<p><b>{{ $c->animal }}</b></p>@endif
            <p>{{ $c->text }}</p>
            @if($c->photo1 || $c->photo2)<div class="doctor-photos">@foreach([$c->photo1, $c->photo2] as $photo)@if($photo)<img src="{{ asset('storage/'.$photo) }}" alt="{{ __('Consultation photo') }}">@endif @endforeach</div>@endif
            <p class="doctor-muted"><small>{{ $c->name }} · <span dir="ltr">{{ $c->phone }}</span></small></p>
            @if($c->reply)<div class="note">{{ $c->reply }}</div>@else
              <form method="post" action="/doctor/consultations/{{ $c->id }}/reply" style="display:grid;gap:8px">@csrf<textarea name="reply" rows="3" required minlength="5" maxlength="2000" placeholder="{{ __('Your answer') }}"></textarea><button>{{ __('Send answer') }}</button></form>
            @endif
          </article>
        @empty<div class="doctor-card doctor-muted">{{ __('No questions yet.') }}</div>@endforelse
      </div>
    @else
      <section class="doctor-card doctor-muted">{{ __('Owner questions and replies will be available here after admin approval.') }}</section>
    @endif

    @if($doc->histories->count())
      <section class="doctor-card doctor-history"><details><summary>{{ __('Verification history') }}</summary>
        @foreach($doc->histories as $history)
          <p><b>{{ __('ds_'.$history->status) }}</b> · <small>{{ $history->created_at?->format('Y-m-d') }}</small>@if($history->note)<br><span class="doctor-muted">{{ $history->note }}</span>@endif</p>
        @endforeach
      </details></section>
    @endif
  @endif
</div>
@endsection
