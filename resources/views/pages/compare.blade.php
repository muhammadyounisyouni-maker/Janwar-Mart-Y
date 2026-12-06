@extends('layouts.app')
@section('title', __('Compare animals'))
@section('robots', 'noindex,nofollow')
@section('content')
<div class="jm-section-heading">
    <h1>{{ __('Compare animals') }}</h1>
    @if($list->isNotEmpty())<form method="post" action="/compare/clear">@csrf<button class="ghost">{{ __('Clear comparison') }}</button></form>@endif
</div>
@if($list->isEmpty())
    <div class="panel">{{ __('Add up to three active animal listings to compare them side by side.') }}</div>
@else
    <div class="table-responsive panel" style="overflow-x:auto">
        <table class="compare-table" style="min-width:640px">
            <tbody>
                <tr><th>{{ __('Animal') }}</th>@foreach($list as $l)<td><a href="/animals/{{ $l->ref }}">{{ $l->displayTitle() }}</a><br><small>{{ $l->ref }}</small></td>@endforeach</tr>
                <tr><th>{{ __('Photo') }}</th>@foreach($list as $l)<td>@if($l->cover())<img src="{{ $l->cover() }}" alt="{{ $l->displayTitle() }}" style="width:150px;height:110px;object-fit:cover;border-radius:8px">@else—@endif</td>@endforeach</tr>
                <tr><th>{{ __('Category') }}</th>@foreach($list as $l)<td>{{ $l->category?->label() }}</td>@endforeach</tr>
                <tr><th>{{ __('Price') }}</th>@foreach($list as $l)<td>{{ __('PKR') }} {{ pkr($l->price) }}</td>@endforeach</tr>
                <tr><th>{{ __('City') }}</th>@foreach($list as $l)<td>{{ city_name($l->city) }}</td>@endforeach</tr>
                <tr><th>{{ __('Breed') }}</th>@foreach($list as $l)<td>{{ $l->breed ?: '—' }}</td>@endforeach</tr>
                <tr><th>{{ __('Age (years)') }}</th>@foreach($list as $l)<td>{{ $l->age ?: '—' }}</td>@endforeach</tr>
                <tr><th>{{ __('Weight (kg)') }}</th>@foreach($list as $l)<td>{{ $l->weight ?: '—' }}</td>@endforeach</tr>
                <tr><th>{{ __('Seller') }}</th>@foreach($list as $l)<td><a href="{{ route('sellers.show', $l->owner) }}">{{ $l->owner?->name }}</a></td>@endforeach</tr>
                <tr><th>{{ __('Actions') }}</th>@foreach($list as $l)<td><a class="btn" href="/animals/{{ $l->ref }}">{{ __('View details') }}</a><form method="post" action="/compare/{{ $l->ref }}" style="margin-top:8px">@csrf<button class="ghost">{{ __('Remove') }}</button></form></td>@endforeach</tr>
            </tbody>
        </table>
    </div>
@endif
@endsection
