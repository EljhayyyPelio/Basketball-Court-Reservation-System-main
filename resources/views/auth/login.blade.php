@extends('layouts.app')
@section('title', 'Login')
@section('content')
<div class="row justify-content-center py-3">
    <div class="col-md-6 col-lg-5">
        <div class="text-center mb-4">
            <span class="icon-circle mb-2"><i class="bi bi-person"></i></span>
            <h3 class="mb-1">Welcome back</h3>
            <p class="text-muted">Log in to manage your reservations.</p>
        </div>
        <div class="card"><div class="card-body p-4">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control form-control-lg @error('email') is-invalid @enderror" required autofocus>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control form-control-lg" required>
                </div>
                <div class="form-check mb-3">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember">
                    <label for="remember" class="form-check-label">Remember me</label>
                </div>
                <button class="btn btn-brand btn-lg w-100">Login</button>
            </form>
        </div></div>
        <p class="text-center text-muted mt-3 mb-0">New here? <a href="{{ route('register') }}">Create an account</a><br>
        Own a covered court? <a href="{{ route('register.gym') }}">List it here</a></p>
    </div>
</div>
@endsection
