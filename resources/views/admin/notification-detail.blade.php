@extends('layouts.admin')
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <strong>{{ $notification->icon }} {{ __('Notification details') }}</strong>
        <a class="btn btn-sm btn-outline-secondary" href="/admin/tab/notifications">{{ __('Back to notifications') }}</a>
    </div>
    <div class="card-body">
        <p>{{ $notification->text }}</p>
        <small class="text-secondary">{{ $notification->created_at?->format('Y-m-d H:i') }}</small>
        @if($listing)
            <hr>
            <h2>{{ $listing->displayTitle() }} <small>{{ $listing->ref }}</small></h2>
            <p>{{ $listing->category?->label() }} · {{ city_name($listing->city) }} · {{ number_format($listing->price) }}</p>
            <p>{{ $listing->owner?->name }} · {{ $listing->contact }}</p>
            @foreach($listing->images as $image)
                <a href="{{ asset('storage/'.$image->path) }}" target="_blank" rel="noopener">
                    <img src="{{ asset('storage/'.$image->path) }}" alt="{{ $listing->displayTitle() }}" style="width:120px;height:90px;object-fit:cover;border-radius:8px;margin:4px">
                </a>
            @endforeach
            <p><a class="btn btn-sm btn-outline-primary" href="/animals/{{ $listing->ref }}" target="_blank" rel="noopener">{{ __('Open public listing') }}</a></p>
        @else
            <p class="text-secondary">{{ __('The linked listing is no longer available.') }}</p>
        @endif
    </div>
</div>
@endsection
