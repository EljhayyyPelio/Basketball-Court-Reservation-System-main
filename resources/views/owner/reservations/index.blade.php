@extends('layouts.app')
@section('title', 'Reservations')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Reservations</h3>
    <form method="GET">
        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">All statuses</option>
            @foreach(['pending','approved','rejected','cancelled'] as $s)
                <option value="{{ $s }}" @selected($status === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
    </form>
</div>
<div class="card shadow-sm"><div class="table-responsive">
<table class="table table-hover mb-0 align-middle">
    <thead class="table-light"><tr><th>Customer</th><th>Court</th><th>Date</th><th>Time</th><th>Total</th><th>Payment</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse($reservations as $r)
        <tr>
            <td>{{ $r->user->name }}<br><small class="text-muted">{{ $r->user->email }}</small></td>
            <td>{{ $r->court->name }}</td>
            <td>{{ $r->date->format('M d, Y') }}</td>
            <td>{{ $r->time_range }}</td>
            <td>₱{{ number_format($r->total_price, 2) }}</td>
            <td>
                <span class="badge text-bg-light border">{{ $r->payment_label }}</span>
                <span class="badge text-bg-{{ $r->is_paid ? 'success' : 'secondary' }}">{{ ucfirst($r->payment_status) }}</span>
                @if($r->payment_reference)<div class="small text-muted">Ref: {{ $r->payment_reference }}</div>@endif
                @if(in_array($r->status, ['pending', 'approved']))
                    <form method="POST" action="{{ route('owner.reservations.payment', $r) }}" class="mt-1">
                        @csrf @method('PATCH')
                        @if($r->is_paid)
                            <input type="hidden" name="payment_status" value="unpaid">
                            <button class="btn btn-outline-secondary btn-sm">Mark unpaid</button>
                        @else
                            <input type="hidden" name="payment_status" value="paid">
                            <button class="btn btn-outline-success btn-sm">Mark paid</button>
                        @endif
                    </form>
                @endif
            </td>
            <td><span class="badge text-bg-{{ $r->status_badge }}">{{ ucfirst($r->status) }}</span></td>
            <td class="text-end">
                @if($r->status === 'approved')
                    <a href="{{ route('reservations.receipt', $r) }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-receipt"></i> Receipt</a>
                @endif
                @if($r->status === 'pending')
                    <form method="POST" action="{{ route('owner.reservations.update', $r) }}" class="d-inline">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="approved">
                        <button class="btn btn-success btn-sm">Approve</button>
                    </form>
                    <form method="POST" action="{{ route('owner.reservations.update', $r) }}" class="d-inline">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="rejected">
                        <button class="btn btn-outline-danger btn-sm">Reject</button>
                    </form>
                @elseif($r->status === 'approved')
                    <form method="POST" action="{{ route('owner.reservations.update', $r) }}" class="d-inline" onsubmit="return confirm('Cancel this approved reservation?')">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="cancelled">
                        <button class="btn btn-outline-secondary btn-sm">Cancel</button>
                    </form>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="8" class="text-center text-muted py-4">No reservations found.</td></tr>
    @endforelse
    </tbody>
</table>
</div></div>
<div class="mt-3">{{ $reservations->links('pagination::bootstrap-5') }}</div>
@endsection
