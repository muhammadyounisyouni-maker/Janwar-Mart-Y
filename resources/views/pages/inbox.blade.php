@extends('layouts.app')
@section('title', __('Inbox'))
@section('robots', 'noindex,nofollow')
@section('content')
<h1>💬 {{ __('Inbox') }}</h1>
@forelse($items as $conversation)
    @php $other = $conversation->buyer_id === $userId ? $conversation->seller : $conversation->buyer; @endphp
    <a class="panel" href="/inbox/{{ $conversation->id }}" style="display:flex;gap:12px;align-items:center;margin-bottom:10px;text-decoration:none;color:inherit">
        @if($conversation->listing?->cover())<img src="{{ $conversation->listing->cover() }}" alt="" style="width:64px;height:64px;object-fit:cover;border-radius:10px">@endif
        <span style="flex:1"><b>{{ $other?->name }}</b> · {{ $conversation->listing?->displayTitle() }}<br><small>{{ $conversation->latestMessage?->body }}</small></span>
        @if($conversation->unread_messages_count)<span class="bdg">{{ $conversation->unread_messages_count }}</span>@endif
    </a>
@empty
    <div class="panel">{{ __('No conversations yet. Message a seller from an animal listing.') }}</div>
@endforelse
{{ $items->links() }}
@endsection
