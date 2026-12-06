@extends('layouts.admin')
@section('content')
@foreach([
    ['⏳ Waiting for approval', $pendingAds],
    ['✅ Live / reserved / sold', $liveAds],
    ['Rejected', $rejectedAds],
] as [$title, $ads])
<div class="card mb-3">
    <div class="card-header">{{ $title }} ({{ $ads->total() }})</div>
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <tr><th></th><th>Ref</th><th>Animal</th><th>Seller</th><th>Price</th><th>City</th><th>Status</th><th>Actions</th></tr>
            @forelse($ads as $a)
                <tr>
                    <td>@if($a->cover())<a href="{{ $a->cover() }}" target="_blank"><img class="thumb" src="{{ $a->cover() }}" alt=""></a>@endif</td>
                    <td>{{ $a->ref }}</td>
                    <td>{{ $a->displayTitle() }}<br><small>{{ $a->category?->name_en }} {{ $a->breed }} {{ $a->age ? $a->age.' yr' : '' }} {{ $a->weight ? $a->weight.' kg' : '' }}</small></td>
                    <td>{{ $a->owner?->name }}<br><small>{{ $a->contact }}</small></td>
                    <td>{{ number_format($a->price) }}</td><td>{{ city_name($a->city) }}</td>
                    <td><span class="badge text-bg-secondary">{{ $a->status }}</span></td>
                    <td><div class="d-flex flex-wrap gap-1">
                        @foreach(array_filter([in_array($a->status, ['pending', 'rejected']) ? ['approve', 'Publish', 'jm'] : null, $a->status === 'pending' ? ['reject', 'Reject', 'outline-danger'] : null, $a->status === 'active' ? ['hide', 'Hide', 'outline-secondary'] : null, ['remove', 'Remove', 'outline-danger']]) as [$act, $lbl, $cls])
                            <form method="post" action="/admin/listings/{{ $a->id }}/{{ $act }}">@csrf<button class="btn btn-sm btn-{{ $cls }}">{{ $lbl }}</button></form>
                        @endforeach
                    </div></td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center">No listings in this group.</td></tr>
            @endforelse
        </table>
    </div>
    <div class="p-3">{{ $ads->links() }}</div>
</div>
@endforeach
@endsection
