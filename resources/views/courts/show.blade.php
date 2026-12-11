@extends('layouts.app')
@section('title', $court->name)
@section('content')
<a href="{{ route('gyms.show', $court->gym) }}" class="btn btn-link px-0 mb-2"><i class="bi bi-arrow-left"></i> {{ $court->gym->name }}</a>
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card overflow-hidden">
            @include('partials.photo', ['url' => $court->photo_url ?? $court->gym->photo_url, 'height' => 260])
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start gap-3">
                    <div>
                        <h3 class="mb-1">{{ $court->name }}</h3>
                        <div class="text-muted">{{ $court->gym->name }}</div>
                    </div>
                    <div class="text-end"><div class="fs-4 fw-bold">₱{{ number_format($court->hourly_rate, 2) }}</div><div class="text-muted small">per hour</div></div>
                </div>
                <hr>
                <div class="mb-2"><i class="bi bi-geo-alt-fill text-brand"></i> {{ $court->gym->address }}</div>
                @if($court->location)<div class="mb-2"><i class="bi bi-signpost-split text-brand"></i> {{ $court->location }}</div>@endif
                <div class="mb-2"><i class="bi bi-clock text-brand"></i> Open {{ $court->gym->opening_time }} – {{ $court->gym->closing_time }}</div>
                @if($court->description)<p class="text-muted mt-3 mb-0">{{ $court->description }}</p>@endif
            </div>
        </div>

        <div class="card mt-4"><div class="card-body p-4">
            <h5 class="mb-3"><i class="bi bi-calendar3 text-brand"></i> Booked slots</h5>
            <form method="GET" class="d-flex gap-2 mb-3">
                <input type="date" name="date" value="{{ $date }}" class="form-control">
                <button class="btn btn-outline-brand">Check</button>
            </form>
            @forelse($booked as $b)
                <span class="badge text-bg-{{ $b->status_badge }} fs-6 me-1 mb-1">{{ $b->time_range }} · {{ $b->status }}</span>
            @empty
                <div class="text-success"><i class="bi bi-check-circle-fill"></i> The whole day is free on {{ \Carbon\Carbon::parse($date)->format('M d, Y') }}.</div>
            @endforelse
        </div></div>
    </div>

    <div class="col-lg-5">
        <div class="card sticky-card"><div class="card-body p-4">
            <h5 class="mb-3">Reserve this court</h5>
            @guest
                <div class="text-center py-3">
                    <p class="text-muted">Please log in or create a free account to make a reservation.</p>
                    <a href="{{ route('login') }}" class="btn btn-brand">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-outline-brand">Register</a>
                </div>
            @elseif(! auth()->user()->isClient())
                <p class="text-muted mb-0">Only client accounts can make reservations.</p>
            @else
                <form method="POST" action="{{ route('reservations.store', $court) }}" id="booking-form" data-rate="{{ $court->hourly_rate }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" name="date" min="{{ now()->toDateString() }}" value="{{ old('date', $date) }}" class="form-control @error('date') is-invalid @enderror" required>
                        @error('date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="row">
                        <div class="col mb-3">
                            <label class="form-label">Start time</label>
                            <input type="time" step="3600" id="start_time" name="start_time" value="{{ old('start_time') }}" class="form-control @error('start_time') is-invalid @enderror" required>
                            @error('start_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col mb-3">
                            <label class="form-label">End time</label>
                            <input type="time" step="3600" id="end_time" name="end_time" value="{{ old('end_time') }}" class="form-control @error('end_time') is-invalid @enderror" required>
                            @error('end_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Payment method</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_method" id="pm_cash" value="cash" @checked(old('payment_method', 'cash') === 'cash')>
                            <label class="form-check-label" for="pm_cash">Cash (pay at the court)</label>
                        </div>
                        @if($court->gym->accepts_gcash)
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="pm_gcash" value="gcash" @checked(old('payment_method') === 'gcash')>
                                <label class="form-check-label" for="pm_gcash">GCash</label>
                            </div>
                            <div id="gcash-box" class="border rounded-3 p-3 mt-2 small bg-light" style="display: none;">
                                Send payment to <strong>{{ $court->gym->gcash_name }}</strong> &middot; <strong>{{ $court->gym->gcash_number }}</strong>.<br>
                                Enter the GCash reference number below. You can also add it later in My Reservations.
                                <input type="text" name="payment_reference" value="{{ old('payment_reference') }}" maxlength="100" class="form-control form-control-sm mt-2" placeholder="GCash reference no. (optional now)">
                                @error('payment_reference') <div class="text-danger">{{ $message }}</div> @enderror
                            </div>
                        @endif
                        @error('payment_method') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Notes (optional)</label>
                        <textarea name="notes" rows="2" class="form-control" placeholder="Example: birthday league game, 10 players">{{ old('notes') }}</textarea>
                    </div>

                    <div class="rounded-3 p-3 mb-3 d-flex justify-content-between align-items-center" style="background: #fff1e6;">
                        <div>
                            <div class="small text-muted">Estimated total</div>
                            <div class="small" id="duration-text">Choose your start and end time</div>
                        </div>
                        <div class="fs-4 fw-bold text-brand" id="total-text">₱0.00</div>
                    </div>

                    <button class="btn btn-brand btn-lg w-100">Submit reservation</button>
                    <p class="text-muted small text-center mt-2 mb-0">The covered court will review your request. You'll get an email once it is approved.</p>
                </form>
            @endguest
        </div></div>
    </div>
</div>

<script>
    (function () {
        function toggleGcash() {
            var g = document.getElementById('pm_gcash');
            var box = document.getElementById('gcash-box');
            if (box) box.style.display = (g && g.checked) ? 'block' : 'none';
        }
        document.querySelectorAll('input[name=payment_method]').forEach(function (r) {
            r.addEventListener('change', toggleGcash);
        });
        toggleGcash();

        var form = document.getElementById('booking-form');
        if (!form) return;
        var rate = parseFloat(form.dataset.rate) || 0;
        var start = document.getElementById('start_time');
        var end = document.getElementById('end_time');

        function minutes(v) {
            if (!v) return null;
            var p = v.split(':');
            return parseInt(p[0], 10) * 60 + parseInt(p[1], 10);
        }
        function update() {
            var s = minutes(start.value), e = minutes(end.value);
            var dur = document.getElementById('duration-text');
            var total = document.getElementById('total-text');
            if (s === null || e === null || e <= s) {
                dur.textContent = 'Choose your start and end time';
                total.textContent = '₱0.00';
                return;
            }
            var hours = (e - s) / 60;
            dur.textContent = hours + (hours === 1 ? ' hour' : ' hours');
            total.textContent = '₱' + (hours * rate).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }
        start.addEventListener('input', update);
        end.addEventListener('input', update);
        update();
    })();
</script>
@endsection
