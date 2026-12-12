@extends('layouts.app')
@section('title', 'Notifications')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Notifications</h3>
    @if(auth()->user()->unreadNotifications()->count() > 0)
        <form method="POST" action="{{ route('notifications.readAll') }}">
            @csrf
            <button class="btn btn-outline-brand btn-sm"><i class="bi bi-check2-all"></i> Mark all as read</button>
        </form>
    @endif
</div>

<div class="card">
    <div class="list-group list-group-flush rounded-3">
        @forelse($notifications as $n)
            <form method="POST" action="{{ route('notifications.read', $n->id) }}">
                @csrf
                <button class="list-group-item list-group-item-action d-flex gap-3 align-items-start py-3 text-start {{ $n->read_at ? '' : 'bg-warning-subtle' }}">
                    <span class="icon-circle flex-shrink-0" style="width: 42px; height: 42px; font-size: 1.2rem;"><i class="bi bi-{{ $n->data['icon'] ?? 'bell' }}"></i></span>
                    <span class="flex-grow-1">
                        <span class="d-block fw-semibold">{{ $n->data['title'] ?? 'Notification' }} @unless($n->read_at)<span class="badge text-bg-danger ms-1">New</span>@endunless</span>
                        <span class="d-block text-muted">{{ $n->data['message'] ?? '' }}</span>
                        <span class="d-block text-muted small mt-1">{{ $n->created_at->diffForHumans() }} · {{ $n->created_at->format('M d, Y h:i A') }}</span>
                    </span>
                </button>
            </form>
        @empty
            <div class="text-center text-muted py-5">
                <div style="font-size: 40px;">🔔</div>
                You have no notifications yet.
            </div>
        @endforelse
    </div>
</div>
<div class="mt-3">{{ $notifications->links('pagination::bootstrap-5') }}</div>
@endsection
