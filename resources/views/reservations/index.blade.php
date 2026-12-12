@extends('layouts.app')
@section('title', 'My Reservations')
@section('content')
<h3 class="mb-3">My Reservations</h3>
@if($errors->any())
    <div class="alert alert-danger">@foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach</div>
@endif
<div class="card shadow-sm"><div class="table-responsive">
<table class="table table-hover mb-0 align-middle">
    <thead class="table-light"><tr><th>Covered court</th><th>Court</th><th>Date</th><th>Time</th><th>Total</th><th>Payment</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse($reservations as $r)
        <tr>
            <td>{{ $r->court->gym->name ?? '—' }}</td>
            <td>{{ $r->court->name }}</td>
            <td>{{ $r->date->format('M d, Y') }}</td>
            <td>{{ $r->time_range }}</td>
            <td>₱{{ number_format($r->total_price, 2) }}</td>
            <td style="min-width: 200px;">
                <span class="badge text-bg-light border">{{ $r->payment_label }}</span>
                <span class="badge text-bg-{{ $r->is_paid ? 'success' : 'secondary' }}">{{ ucfirst($r->payment_status) }}</span>
                @if($r->payment_method === 'gcash')
                    @if($r->payment_reference)<div class="small text-muted">Ref: {{ $r->payment_reference }}</div>@endif
                    @if(! $r->is_paid && in_array($r->status, ['pending', 'approved']))
                        <div class="small text-muted">Pay to {{ $r->court->gym->gcash_name }} · {{ $r->court->gym->gcash_number }}</div>
                        <form method="POST" action="{{ route('reservations.reference', $r) }}" class="d-flex gap-1 mt-1">
                            @csrf @method('PATCH')
                            <input type="text" name="payment_reference" value="{{ $r->payment_reference }}" maxlength="100" class="form-control form-control-sm" placeholder="GCash ref no." required>
                            <button class="btn btn-outline-brand btn-sm">Save</button>
                        </form>
                    @endif
                @endif
            </td>
            <td><span class="badge text-bg-{{ $r->status_badge }}">{{ ucfirst($r->status) }}</span></td>
            <td class="text-end">
                @if($r->status === 'approved')
                    <a href="{{ route('reservations.receipt', $r) }}" class="btn btn-outline-brand btn-sm mb-1"><i class="bi bi-receipt"></i> E-receipt</a>
                @endif
                @if(in_array($r->status, ['pending', 'approved']))
                    <form method="POST" action="{{ route('reservations.cancel', $r) }}" onsubmit="return confirm('Cancel this reservation?')">
                        @csrf @method('PATCH')
                        <button class="btn btn-outline-danger btn-sm">Cancel</button>
                    </form>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="8" class="text-center text-muted py-4">No reservations yet. <a href="{{ route('home') }}">Find a court</a>.</td></tr>
    @endforelse
    </tbody>
</table>
</div></div>
<div class="mt-3">{{ $reservations->links('pagination::bootstrap-5') }}</div>
@endsection
