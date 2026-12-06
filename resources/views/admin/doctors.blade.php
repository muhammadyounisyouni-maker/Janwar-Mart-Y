@extends('layouts.admin')
@section('content')
<div class="card">
<div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
  <div><b>Veterinary doctor verification</b><div class="small text-secondary">Review each registration and its private documents before approving a public profile.</div></div>
  <div class="d-flex gap-2"><span class="badge text-bg-warning">{{ $pendingDoctorCount }} pending</span><span class="badge text-bg-info">{{ $reviewDoctorCount }} need review</span><span class="badge text-bg-secondary">{{ $docs->total() }} total</span></div>
</div>
<div class="table-responsive"><table class="table table-sm mb-0">
<tr><th></th><th>Doctor</th><th>Qualification</th><th>Clinic</th><th>Contact</th><th>Documents</th><th>Status</th><th>Actions</th></tr>
@foreach($docs as $d)<tr><td>@if($d->photo)<img class="thumb" src="{{ asset('storage/'.$d->photo) }}" alt="">@endif</td><td>{{ $d->name }}<br><small>{{ $d->ref }} · Reg: {{ $d->reg }}</small></td><td>{{ $d->qual }}<br><small>{{ $d->uni }} · {{ $d->exp }} yr</small></td><td>{{ $d->clinic }}<br><small>{{ city_name($d->city) }} {{ $d->addr }}</small></td><td>{{ $d->phone }}<br><small>{{ $d->email }}</small></td>
<td>
@if($d->cert_path)<a class="btn btn-sm btn-outline-secondary" target="_blank" href="/admin/doctors/{{ $d->id }}/file/cert">Certificate</a>@else<span class="text-muted">Certificate not uploaded</span>@endif
@if($d->lic_path)<a class="btn btn-sm btn-outline-secondary" target="_blank" href="/admin/doctors/{{ $d->id }}/file/lic">Licence</a>@else<span class="text-muted d-block">Licence not uploaded</span>@endif
</td>
<td><span class="badge text-bg-{{ $d->status === 'verified' ? 'success' : (in_array($d->status, ['pending', 'review']) ? 'warning' : 'danger') }}">{{ $d->status }}</span>@if($d->note)<br><small>{{ $d->note }}</small>@endif</td>
<td>
@if(in_array($d->status, ['pending', 'review'], true))
  <form method="post" action="/admin/doctors/{{ $d->id }}/approve" class="mb-1">@csrf<button class="btn btn-sm btn-jm">Approve & publish</button></form>
  <form method="post" class="d-flex gap-1 mt-1" onsubmit="this.action='/admin/doctors/{{ $d->id }}/'+this.act.value">@csrf<input name="note" class="form-control form-control-sm" placeholder="Reason (needed)"><select name="act" class="form-select form-select-sm"><option value="moreinfo">Ask for documents</option><option value="reject">Reject</option><option value="review">Keep under review</option></select><button class="btn btn-sm btn-outline-dark">Go</button></form>
@elseif($d->status === 'verified')
  <form method="post" class="d-flex gap-1" onsubmit="this.action='/admin/doctors/{{ $d->id }}/'+this.act.value">@csrf<input name="note" class="form-control form-control-sm" placeholder="Reason (needed)"><input type="hidden" name="act" value="suspend"><button class="btn btn-sm btn-outline-danger">Suspend</button></form>
@elseif($d->status === 'suspended')
  <form method="post" action="/admin/doctors/{{ $d->id }}/reinstate">@csrf<button class="btn btn-sm btn-outline-success">Reinstate</button></form>
@else
  <span class="text-muted small">Waiting for doctor to resubmit.</span>
@endif
</td></tr>@endforeach</table></div><div class="p-3">{{ $docs->links() }}</div></div>
@endsection
