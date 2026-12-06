@extends('layouts.admin')
@section('content')
<div class="card mb-3"><div class="card-header">Payment accounts for marketplace orders and manual plan payments (a method with an empty account cannot be chosen)</div><div class="card-body">
<form method="post" action="/admin/payments" class="row g-2">@csrf
  <div class="col-md-6"><label class="form-label">JazzCash — account title</label><input class="form-control" name="jazz_title" value="{{ $acc['jazz']['title'] ?? '' }}"></div><div class="col-md-6"><label class="form-label">JazzCash — number</label><input class="form-control" name="jazz_no" value="{{ $acc['jazz']['no'] ?? '' }}"></div>
  <div class="col-md-6"><label class="form-label">Easypaisa — account title</label><input class="form-control" name="easy_title" value="{{ $acc['easy']['title'] ?? '' }}"></div><div class="col-md-6"><label class="form-label">Easypaisa — number</label><input class="form-control" name="easy_no" value="{{ $acc['easy']['no'] ?? '' }}"></div>
  <div class="col-md-4"><label class="form-label">Bank name</label><input class="form-control" name="bank_name" value="{{ $acc['bank']['bank'] ?? '' }}"></div><div class="col-md-4"><label class="form-label">Bank — account title</label><input class="form-control" name="bank_title" value="{{ $acc['bank']['title'] ?? '' }}"></div><div class="col-md-4"><label class="form-label">IBAN</label><input class="form-control" name="bank_iban" value="{{ $acc['bank']['iban'] ?? '' }}"></div>
  <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="cod" value="1" id="cod" @checked(!empty($acc['cod']))><label class="form-check-label" for="cod">Cash on delivery enabled</label></div></div>
  <div class="col-12"><button class="btn btn-jm">Save</button></div></form></div></div>
<div class="card"><div class="card-header">Latest orders and payment state ({{ $orders->total() }})</div><table class="table table-sm mb-0"><tr><th>Ref</th><th>Method</th><th>TID</th><th>Pay status</th><th>Total</th></tr>@foreach($orders as $o)<tr><td>{{ $o->ref }}</td><td>{{ $o->pay_method }}</td><td>{{ $o->pay_tid }}</td><td>{{ $o->pay_status }}</td><td>{{ number_format($o->total) }}</td></tr>@endforeach</table><div class="p-3">{{ $orders->links() }}</div></div>
<div class="card mt-3">
  <div class="card-header">Manual plan payments awaiting verification ({{ $pendingPlanPayments->total() }})</div>
  <div class="table-responsive"><table class="table table-sm mb-0">
    <tr><th>Submitted</th><th>User</th><th>Plan / amount</th><th>Method</th><th>Transaction reference</th><th>Actions</th></tr>
    @forelse($pendingPlanPayments as $payment)
      <tr>
        <td>{{ $payment->created_at?->format('Y-m-d H:i') }}</td>
        <td>{{ $payment->user?->name }}<br><small>{{ $payment->user?->phone }}</small></td>
        <td>{{ ucfirst($payment->plan) }}<br>{{ $payment->currency }} {{ number_format($payment->amount) }}</td>
        <td>{{ $payment->payment_method }}</td>
        <td dir="ltr">{{ $payment->provider_reference }}</td>
        <td>
          <form method="post" action="/admin/plan-payments/{{ $payment->id }}/approve" class="mb-1">@csrf<button class="btn btn-sm btn-jm">Verify &amp; activate</button></form>
          <form method="post" action="/admin/plan-payments/{{ $payment->id }}/reject" class="d-flex gap-1">@csrf<input class="form-control form-control-sm" name="note" placeholder="Reason" required minlength="3" maxlength="300"><button class="btn btn-sm btn-outline-danger">Reject</button></form>
        </td>
      </tr>
    @empty<tr><td colspan="6" class="text-muted">No manual plan payments are waiting.</td></tr>@endforelse
  </table></div><div class="p-3">{{ $pendingPlanPayments->links() }}</div>
</div>
<div class="card mt-3"><div class="card-header">All plan payment records ({{ $planPayments->total() }})</div><div class="table-responsive"><table class="table table-sm mb-0"><tr><th>Date</th><th>User</th><th>Plan</th><th>Method</th><th>Provider</th><th>Reference</th><th>Status</th><th>Admin note</th><th>Amount</th></tr>@forelse($planPayments as $payment)<tr><td>{{ $payment->created_at?->format('Y-m-d H:i') }}</td><td>{{ $payment->user?->name }}<br><small>{{ $payment->user?->phone }}</small></td><td>{{ $payment->plan }}</td><td>{{ $payment->payment_method }}</td><td>{{ $payment->provider ?: '—' }}</td><td dir="ltr">{{ $payment->provider_reference ?: '—' }}</td><td>{{ $payment->status }}@if($payment->reviewed_at)<br><small>{{ $payment->reviewed_at->format('Y-m-d H:i') }} · {{ $payment->reviewer?->name }}</small>@endif</td><td>{{ $payment->review_note ?: '—' }}</td><td>{{ $payment->currency }} {{ number_format($payment->amount) }}</td></tr>@empty<tr><td colspan="9">No plan payment records.</td></tr>@endforelse</table></div><div class="p-3">{{ $planPayments->links() }}</div></div>
@endsection
