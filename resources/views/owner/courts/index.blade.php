@extends('layouts.app')
@section('title', 'My Courts')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Courts of {{ $gym->name }}</h3>
    <a href="{{ route('owner.courts.create') }}" class="btn btn-brand">+ Add court</a>
</div>
<div class="card shadow-sm"><div class="table-responsive">
<table class="table mb-0 align-middle">
    <thead class="table-light"><tr><th>Name</th><th>Location</th><th>Rate</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse($courts as $c)
        <tr>
            <td>@if($c->photo_url)<img src="{{ $c->photo_url }}" alt="" class="me-2" style="height: 36px; width: 48px; object-fit: cover; border-radius: 4px;">@endif{{ $c->name }}</td>
            <td>{{ $c->location }}</td>
            <td>₱{{ number_format($c->hourly_rate, 2) }}</td>
            <td><span class="badge text-bg-{{ $c->is_active ? 'success' : 'secondary' }}">{{ $c->is_active ? 'Active' : 'Hidden' }}</span></td>
            <td class="text-end">
                <a href="{{ route('owner.courts.edit', $c) }}" class="btn btn-outline-brand btn-sm">Edit</a>
                <form method="POST" action="{{ route('owner.courts.destroy', $c) }}" class="d-inline" onsubmit="return confirm('Delete this court and all its reservations?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-center text-muted py-4">No courts yet. Add your first court.</td></tr>
    @endforelse
    </tbody>
</table>
</div></div>
@endsection
