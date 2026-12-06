@extends('layouts.app')
@section('title', __('Notifications'))
@section('robots', 'noindex,nofollow')
@section('content')
<h1>🔔 {{ __('Notifications') }}</h1>
@forelse($items as $item)
    <a class="panel" href="{{ $item->target_url }}" style="display:block;margin-bottom:10px;text-decoration:none;color:inherit">
        <b>{{ $item->actor?->name ?: __('Janwar Mart') }}</b> · {{ $item->text }}
        <br><small>{{ $item->created_at?->format('Y-m-d H:i') }}</small>
    </a>
@empty
    <div class="panel">{{ __('No notifications yet.') }}</div>
@endforelse
{{ $items->links() }}
@endsection
