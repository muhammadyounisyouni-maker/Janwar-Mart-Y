@extends('layouts.app')
@section('title', __('Seller profile').' — '.$seller->name)
@section('description', __('Active livestock listings from').' '.$seller->name.' — '.city_name($seller->city))
@section('content')
<section class="panel" style="margin:16px 0">
    <h1>{{ $seller->name }}</h1>
    <p>📍 {{ city_name($seller->city) }} · {{ __('Member since') }} {{ $seller->created_at?->format('Y') }}</p>
</section>
<section class="sec">
    <h2>{{ __('Active animal listings') }}</h2>
    @if($list->count())
        <div class="grid">@foreach($list as $l)@include('partials.card')@endforeach</div>
        {{ $list->links() }}
    @else
        <div class="panel">{{ __('This seller has no active listings right now.') }}</div>
    @endif
</section>
@endsection
