@extends('layouts.app')
@section('title', 'Find a Covered Court')
@section('content')
<section class="hero p-4 p-md-5 mb-4">
    <div class="row">
        <div class="col-lg-10">
            <span class="badge rounded-pill text-bg-warning mb-3">Tacloban City covered courts</span>
            <h1 class="display-6 fw-bold">Book a covered court in your barangay</h1>
            <p class="lead opacity-75 mb-4">Choose a covered court, pick your time, and send your reservation in minutes. No more long lines or phone calls.</p>
            <form method="GET" action="{{ route('home') }}" class="row g-2">
                <div class="col-md-5">
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-white border-0"><i class="bi bi-search"></i></span>
                        <input type="text" name="q" value="{{ $q }}" class="form-control border-0" placeholder="Search by name or address">
                    </div>
                </div>
                <div class="col-md-5">
                    <select name="barangay" class="form-select form-select-lg border-0">
                        <option value="">All barangays</option>
                        @foreach($barangays as $b)
                            <option value="{{ $b }}" @selected($barangay === $b)>{{ $b }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-grid"><button class="btn btn-brand btn-lg">Search</button></div>
            </form>
        </div>
    </div>
</section>

@if($q === '' && ! $barangay)
<div class="row g-3 mb-5">
    <div class="col-md-4">
        <div class="card h-100"><div class="card-body d-flex gap-3">
            <span class="icon-circle flex-shrink-0"><i class="bi bi-geo-alt"></i></span>
            <div><h6 class="mb-1">1. Choose a covered court</h6><p class="text-muted small mb-0">Find a covered court in your barangay and see its map, hours and rates.</p></div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card h-100"><div class="card-body d-flex gap-3">
            <span class="icon-circle flex-shrink-0"><i class="bi bi-calendar-check"></i></span>
            <div><h6 class="mb-1">2. Pick a date and time</h6><p class="text-muted small mb-0">Check the free slots and reserve the hours you need.</p></div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card h-100"><div class="card-body d-flex gap-3">
            <span class="icon-circle flex-shrink-0"><i class="bi bi-wallet2"></i></span>
            <div><h6 class="mb-1">3. Pay and play</h6><p class="text-muted small mb-0">Pay by cash or GCash. You get an email once it is approved.</p></div>
        </div></div>
    </div>
</div>
@endif

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="section-title mb-0">
        @if($q !== '' || $barangay)
            Results{{ $barangay ? ' in ' . $barangay : '' }}{{ $q !== '' ? ' for "' . $q . '"' : '' }}
        @else
            Available covered courts
        @endif
        <span class="text-muted fs-6 fw-normal">({{ $gyms->count() }})</span>
    </h4>
    @if($q !== '' || $barangay)<a href="{{ route('home') }}" class="btn btn-sm btn-outline-secondary">Clear filters</a>@endif
</div>

<div class="row g-4">
    @forelse($gyms as $gym)
        @php $rate = $gym->courts->min('hourly_rate'); @endphp
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 card-hover overflow-hidden">
                <div class="position-relative">
                    @include('partials.photo', ['url' => $gym->photo_url, 'height' => 180])
                    @if($rate !== null)
                        <span class="badge text-bg-dark position-absolute bottom-0 start-0 m-2">From ₱{{ number_format($rate, 0) }}/hr</span>
                    @endif
                </div>
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title mb-1">{{ $gym->name }}</h5>
                    @if($gym->barangay)<div class="mb-1"><span class="badge text-bg-warning-subtle border border-warning-subtle text-warning-emphasis"><i class="bi bi-pin-map"></i> {{ $gym->barangay }}</span></div>@endif
                    <div class="text-muted small mb-1"><i class="bi bi-geo-alt-fill text-brand"></i> {{ $gym->address }}</div>
                    <div class="text-muted small mb-1"><i class="bi bi-clock"></i> Open {{ $gym->opening_time }} – {{ $gym->closing_time }}</div>
                    @if($gym->contact_number)<div class="text-muted small mb-1"><i class="bi bi-telephone"></i> {{ $gym->contact_number }}</div>@endif
                    <p class="small mt-2 mb-3">{{ \Illuminate\Support\Str::limit($gym->description, 90) }}</p>
                    <div class="mt-auto">
                        <div class="mb-3">
                            <span class="badge text-bg-light border"><i class="bi bi-grid-3x3-gap"></i> {{ $gym->courts->count() }} {{ \Illuminate\Support\Str::plural('court', $gym->courts->count()) }}</span>
                            <span class="badge text-bg-light border"><i class="bi bi-cash"></i> Cash</span>
                            @if($gym->accepts_gcash)<span class="badge text-bg-primary-subtle border border-primary-subtle text-primary">GCash</span>@endif
                        </div>
                        <a href="{{ route('gyms.show', $gym) }}" class="btn btn-brand w-100">View courts <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card"><div class="card-body text-center py-5">
                <div style="font-size: 48px;">🏀</div>
                <h5 class="mt-2">No covered courts found</h5>
                <p class="text-muted">Try a different search or barangay, or list your own covered court so players can book it.</p>
                <a href="{{ route('register.gym') }}" class="btn btn-outline-brand">List your covered court</a>
            </div></div>
        </div>
    @endforelse
</div>
@endsection
