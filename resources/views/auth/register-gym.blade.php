@extends('layouts.app')
@section('title', 'List your covered court')
@section('content')
<div class="row justify-content-center py-3">
    <div class="col-lg-8">
        <div class="text-center mb-4">
            <span class="icon-circle mb-2"><i class="bi bi-building"></i></span>
            <h3 class="mb-1">List your covered court</h3>
            <p class="text-muted">Create an owner account for your barangay or court. Players can book your courts once the platform admin approves your listing.</p>
        </div>
        <form method="POST" action="{{ route('register.gym') }}">
            @csrf
            <div class="card mb-3"><div class="card-body p-4">
                <h5 class="mb-3"><span class="badge text-bg-warning me-2">1</span>Your account</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Your full name</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Confirm password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                </div>
            </div></div>

            <div class="card mb-3"><div class="card-body p-4">
                <h5 class="mb-3"><span class="badge text-bg-warning me-2">2</span>Your covered court</h5>
                <div class="mb-3">
                    <label class="form-label">Covered court / barangay name</label>
                    <input type="text" name="gym_name" value="{{ old('gym_name') }}" class="form-control @error('gym_name') is-invalid @enderror" placeholder="Example: Barangay 42-A Covered Court" required>
                    @error('gym_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Barangay (Tacloban City)</label>
                        @include('partials.barangay-select', ['selected' => old('barangay')])
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Street / landmark</label>
                        <input type="text" name="address" value="{{ old('address') }}" class="form-control @error('address') is-invalid @enderror" placeholder="Example: Rizal Avenue Extension" required>
                        @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Contact number (optional)</label>
                    <input type="text" name="contact_number" value="{{ old('contact_number') }}" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Description (optional)</label>
                    <textarea name="description" rows="2" class="form-control" placeholder="Example: Covered court with lights and bleachers">{{ old('description') }}</textarea>
                </div>
                <div class="row">
                    <div class="col mb-1">
                        <label class="form-label">Opens at</label>
                        <input type="time" name="opening_time" value="{{ old('opening_time', '06:00') }}" class="form-control @error('opening_time') is-invalid @enderror" required>
                        @error('opening_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col mb-1">
                        <label class="form-label">Closes at</label>
                        <input type="time" name="closing_time" value="{{ old('closing_time', '22:00') }}" class="form-control @error('closing_time') is-invalid @enderror" required>
                        @error('closing_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div></div>

            <button class="btn btn-brand btn-lg w-100">Register my covered court</button>
        </form>
        <p class="text-center text-muted mt-3">Already registered? <a href="{{ route('login') }}">Login</a></p>
    </div>
</div>
@endsection
