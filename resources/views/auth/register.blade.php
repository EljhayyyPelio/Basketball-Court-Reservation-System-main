@extends('layouts.app')
@section('title', 'Register')
@section('content')
<div class="row justify-content-center py-3">
    <div class="col-md-6 col-lg-5">
        <div class="text-center mb-4">
            <span class="icon-circle mb-2"><i class="bi bi-person-plus"></i></span>
            <h3 class="mb-1">Create your account</h3>
            <p class="text-muted">Register as a player to reserve covered courts.</p>
        </div>
        <div class="card"><div class="card-body p-4">
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Full name</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-control form-control-lg @error('name') is-invalid @enderror" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control form-control-lg @error('email') is-invalid @enderror" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control form-control-lg @error('password') is-invalid @enderror" required>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <div class="form-text">At least 8 characters.</div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Confirm password</label>
                    <input type="password" name="password_confirmation" class="form-control form-control-lg" required>
                </div>
                <button class="btn btn-brand btn-lg w-100">Create account</button>
            </form>
        </div></div>
        <p class="text-center text-muted mt-3 mb-0">Already have an account? <a href="{{ route('login') }}">Login</a><br>
        Own a covered court? <a href="{{ route('register.gym') }}">List it here</a></p>
    </div>
</div>
@endsection
