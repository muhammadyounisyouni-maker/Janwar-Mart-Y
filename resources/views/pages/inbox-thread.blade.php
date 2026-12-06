@extends('layouts.app')
@section('title', __('Conversation').' — '.$conversation->listing->displayTitle())
@section('robots', 'noindex,nofollow')
@section('content')
<section class="panel">
    <a href="/inbox">← {{ __('Inbox') }}</a>
    <h1>{{ $conversation->listing->displayTitle() }}</h1>
    <p><a href="{{ route('sellers.show', $conversation->seller) }}">{{ $conversation->seller->name }}</a> · {{ $conversation->listing->ref }}</p>
    <div style="display:grid;gap:10px;margin:18px 0">
        @forelse($messages as $message)
            <article class="panel" style="max-width:min(680px,90%);margin-inline-start:{{ $message->sender_id === auth()->id() ? 'auto' : '0' }}">
                <b>{{ $message->sender?->name }}</b><small> · {{ $message->created_at?->format('Y-m-d H:i') }}</small>
                <p style="white-space:pre-wrap;margin-bottom:0">{{ $message->body }}</p>
            </article>
        @empty
            <p>{{ __('No messages yet.') }}</p>
        @endforelse
    </div>
    <form method="post" action="/inbox/{{ $conversation->id }}" style="display:grid;gap:8px">
        @csrf
        <label for="message">{{ __('Reply') }}</label>
        <textarea id="message" name="message" rows="3" maxlength="2000" required></textarea>
        <button type="submit">{{ __('Send message') }}</button>
    </form>
</section>
@endsection
