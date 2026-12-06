
@extends('layouts.app')
@section('route', 'home')
@section('description', __('Buy and sell livestock in Pakistan with seller profiles, animal details and safety information.'))

@section('content')
<div class="home jm-home">

    <section class="land bgimg bleed jm-landing">
        <div class="land-in">
            <div class="jm-landing-brand">
            </div>
            <div class="lt">
                <h1>{{ __('Buy or sell your animal') }}</h1>
                <p>{{ __('Livestock trading made easy') }}</p>
                <div class="row">
                    <a class="btn gold" href="/animals">🛒 {{ __('Buy animals') }}</a>
                    <a class="btn goldo" href="/sell">🤝 {{ __('Sell animal') }}</a>
                </div>
                <div class="mini">
                    <span>📞 {{ __('Call or WhatsApp') }}</span>
                    <span>🩺 {{ __('Verified doctors') }}</span>
                </div>
                <div class="stats">
                    <div class="panel"><b>{{ $nActive }}</b><span>{{ __('Active ads') }}</span></div>
                    <div class="panel"><b>{{ $nDoctors }}</b><span>{{ __('Verified doctors') }}</span></div>
                </div>
            </div>
        </div>
    </section>

    <section class="mq jm-cities bleed" aria-label="{{ __('City locations') }}">
        <div class="mq-in" aria-hidden="true">
            @foreach([0, 1] as $copy)
                <div class="jm-city-group">
                    @foreach(['Alipur', 'Muzaffargarh', 'Multan', 'Faisalabad', 'Lahore', 'Bahawalpur', 'Rawalpindi', 'Islamabad'] as $city)
                        <span>📍 {{ __($city) }}</span>
                    @endforeach
                </div>
                <div class="jm-city-group">
                    <span>📍 {{ __('Karachi') }}</span>
                </div>
            @endforeach
        </div>
    </section>

    {{-- CATEGORIES --}}
    <section class="jm-section">
        <div class="jm-section-heading">
            <h2>{{ __('Shop by animal') }}</h2>
            <a href="/animals">{{ __('View all') }} →</a>
        </div>
        <div class="jm-category-grid">
            @foreach($cats as $c)
                <a class="jm-category-card" href="/animals?cat={{ $c->key }}">
                    <span class="jm-category-image"><i class="pop3 pop-{{ $c->key }}"></i></span>
                    <b>{{ $c->label() }}</b>
                    <small>{{ $c->ads }} {{ __('ads') }}</small>
                </a>
            @endforeach
        </div>
    </section>

    {{-- BUDGET AND VET --}}
    <section class="jm-lower-grid">
        <div>
            <div class="jm-section-heading"><h2>{{ __('Shop by budget') }}</h2></div>
            <div class="jm-budget-grid">
                <a href="/animals?max=100000" class="jm-budget-card"><span>🏷️</span><b>{{ __('Under 100,000') }}</b></a>
                <a href="/animals?min=100000&amp;max=300000" class="jm-budget-card"><span>🏷️</span><b>100,000 – 300,000</b></a>
                <a href="/animals?min=300000" class="jm-budget-card"><span>🏷️</span><b>{{ __('Above 300,000') }}</b></a>
            </div>
        </div>
        <div class="jm-vet-card">
            <div class="jm-vet-content">
                <span>🩺</span>
                <h2>{{ __('Need animal health advice?') }}</h2>
                <p>{{ __('Ask an admin-verified doctor about your animal.') }}</p>
                <a href="/doctors" class="btn jm-vet-btn">{{ __('Consult a Vet') }} →</a>
            </div>
        </div>
    </section>

    {{-- RECENT LISTINGS --}}
    <section class="jm-section">
        <div class="jm-section-heading">
            <h2>{{ __('Recently added') }}</h2>
            <a href="/animals">{{ __('View all') }} →</a>
        </div>
        @if($recent->count())
            <div class="grid rv">
                @foreach($recent as $l)
                    @include('partials.card')
                @endforeach
            </div>
        @else
            <div class="panel" style="text-align:center">{{ __('No animals found yet.') }}</div>
        @endif
    </section>

    {{-- SELLER AND DOCTOR ACTIONS --}}
    <section class="jm-action-grid">
        <div class="jm-action-card jm-sell-card">
            <span>🤝</span>
            <h3>{{ __('Have an animal to sell?') }}</h3>
            <p>{{ __('Post a free ad in a few minutes.') }}</p>
            <a href="/sell" class="btn jm-action-btn">{{ __('Sell animal') }} →</a>
        </div>
        <div class="jm-action-card jm-doctor-card">
            <span>🩺</span>
            <h3>{{ __('Vet doctors') }}</h3>
            <p>{{ __('Get professional advice for your animal.') }}</p>
            <a href="/doctors" class="btn jm-action-btn">{{ __('Explore doctors') }} →</a>
        </div>
    </section>

    {{-- HOW IT WORKS --}}
    <section class="jm-section">
        <div class="jm-section-heading"><h2>{{ __('How it works') }}</h2></div>
        <div class="jm-how-grid">
            <div class="jm-how-card">
                <h3>🐄 {{ __('Buy animals') }}</h3>
                @foreach([__('Choose an animal'), __('Talk by phone or WhatsApp'), __('Buy the animal with the admin present')] as $i => $s)
                    <p><span>{{ $i + 1 }}</span>{{ $s }}</p>
                @endforeach
            </div>
            <div class="jm-how-card">
                <h3>🤝 {{ __('Sell animal') }}</h3>
                @foreach([__('Post an ad'), __('Add photo and price'), __('Buyers will call you')] as $i => $s)
                    <p><span>{{ $i + 1 }}</span>{{ $s }}</p>
                @endforeach
            </div>
        </div>
    </section>

    <div class="jm-safety-note">🛡 {{ __('Inspect the animal carefully and verify ownership, health and vaccination before paying.') }}</div>
</div>
@endsection
