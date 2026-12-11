@extends('layouts.app')
@section('title', $gym->name)
@section('content')
<a href="{{ route('home') }}" class="btn btn-link px-0 mb-2"><i class="bi bi-arrow-left"></i> All covered courts</a>

<div class="card overflow-hidden mb-5">
    <div class="row g-0">
        <div class="col-md-5">@include('partials.photo', ['url' => $gym->photo_url, 'height' => 300])</div>
        <div class="col-md-7">
            <div class="card-body p-4">
                <h3 class="mb-3">{{ $gym->name }}</h3>
                <div class="mb-2"><i class="bi bi-geo-alt-fill text-brand"></i> {{ $gym->address }}</div>
                <div class="mb-2"><i class="bi bi-clock text-brand"></i> Open {{ $gym->opening_time }} – {{ $gym->closing_time }}</div>
                @if($gym->contact_number)<div class="mb-2"><i class="bi bi-telephone text-brand"></i> {{ $gym->contact_number }}</div>@endif
                <div class="mb-3"><i class="bi bi-wallet2 text-brand"></i> Accepts cash{{ $gym->accepts_gcash ? ' and GCash' : '' }}</div>
                @if($gym->description)<p class="text-muted">{{ $gym->description }}</p>@endif
                <div class="d-flex align-items-center gap-2 border-top pt-3 mt-3">
                    @include('partials.avatar', ['user' => $gym->owner, 'size' => 40])
                    <div class="small lh-sm"><div class="text-muted">Managed by</div><strong>{{ $gym->owner->name }}</strong></div>
                </div>
            </div>
        </div>
    </div>
</div>

<h4 class="section-title mb-3">Choose a court</h4>
<div class="row g-4">
    @forelse($courts as $court)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 card-hover overflow-hidden">
                @include('partials.photo', ['url' => $court->photo_url, 'height' => 150])
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title mb-1">{{ $court->name }}</h5>
                    <div class="text-muted small mb-2">{{ $court->location }}</div>
                    <p class="small mb-3">{{ \Illuminate\Support\Str::limit($court->description, 90) }}</p>
                    <div class="mt-auto d-flex justify-content-between align-items-center">
                        <div><span class="fs-5 fw-bold">₱{{ number_format($court->hourly_rate, 2) }}</span> <span class="text-muted small">/ hour</span></div>
                        <a href="{{ route('courts.show', $court) }}" class="btn btn-brand btn-sm">Reserve</a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="card"><div class="card-body text-center text-muted py-5">This covered court has no courts open for booking yet.</div></div></div>
    @endforelse
</div>
@endsection
