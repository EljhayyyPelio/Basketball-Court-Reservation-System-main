@extends('layouts.app')
@section('title', 'Manage Covered Courts')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Covered courts</h3>
    <form method="GET">
        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">All statuses</option>
            @foreach(['pending','approved','suspended'] as $s)
                <option value="{{ $s }}" @selected($status === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
    </form>
</div>
<div class="card shadow-sm"><div class="table-responsive">
<table class="table table-hover mb-0 align-middle">
    <thead class="table-light"><tr><th>Covered court</th><th>Owner</th><th>Address</th><th>Courts</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse($gyms as $g)
        <tr>
            <td>{{ $g->name }}</td>
            <td>{{ $g->owner->name }}<br><small class="text-muted">{{ $g->owner->email }}</small></td>
            <td>{{ $g->address }}<br><small class="text-muted">{{ $g->barangay }}</small></td>
            <td>{{ $g->courts_count }}</td>
            <td><span class="badge text-bg-{{ $g->status_badge }}">{{ ucfirst($g->status) }}</span></td>
            <td class="text-end">
                @if($g->status !== 'approved')
                    <form method="POST" action="{{ route('admin.gyms.update', $g) }}" class="d-inline">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="approved">
                        <button class="btn btn-success btn-sm">Approve</button>
                    </form>
                @endif
                @if($g->status !== 'suspended')
                    <form method="POST" action="{{ route('admin.gyms.update', $g) }}" class="d-inline" onsubmit="return confirm('Hide this covered court from players?')">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="suspended">
                        <button class="btn btn-outline-danger btn-sm">Suspend</button>
                    </form>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-muted py-4">No covered courts found.</td></tr>
    @endforelse
    </tbody>
</table>
</div></div>
@endsection
