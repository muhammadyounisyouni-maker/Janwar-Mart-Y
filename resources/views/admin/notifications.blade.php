
@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <strong>Notifications</strong>

        <form method="POST" action="/admin/notifications/read">
            @csrf
            <button class="btn btn-sm btn-outline-secondary">
                Mark all read
            </button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <tbody>
                @forelse($items as $n)
                    <tr>
                        <td>{{ $n->icon }}</td>

                        <td>
                            <a href="{{ route('admin.notifications.show', $n->id) }}"
                               class="text-decoration-none text-reset d-block">
                                @unless($n->is_read)
                                    <strong class="text-primary">● </strong>
                                @endunless

                                {{ $n->text }}
                            </a>
                        </td>

                        <td>
                            <small class="text-secondary">
                                {{ $n->created_at?->format('Y-m-d H:i') }}
                            </small>
                        </td>

                        <td>
                            <a href="{{ route('admin.notifications.show', $n->id) }}"
                               class="btn btn-sm btn-outline-primary">
                                View Details
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-secondary py-4">
                            No notifications available
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3">{{ $items->links() }}</div>
</div>
@endsection
