@extends('layouts.app')
@section('title', 'Courts')
@section('content')
<h3 class="mb-3">Available Courts</h3>
<div class="row g-3">
    @forelse($courts as $court)
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $court->name }}</h5>
                    <p class="text-muted mb-1">📍 {{ $court->location }}</p>
                    <p class="card-text">{{ $court->description }}</p>
                    <div class="mt-auto d-flex justify-content-between align-items-center">
                        <strong>₱{{ number_format($court->hourly_rate, 2) }} / hour</strong>
                        <a href="{{ route('courts.show', $court) }}" class="btn btn-dark btn-sm">View &amp; Reserve</a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <p class="text-muted">No courts available yet.</p>
    @endforelse
</div>
@endsection
