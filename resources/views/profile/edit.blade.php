@extends('layouts.app')
@section('title', 'My Profile')
@section('content')
@php
    $roleLabel = match (true) {
        $user->isOwner() => 'Covered court owner',
        $user->isSuperAdmin() => 'Platform admin',
        default => 'Player',
    };
@endphp
<div class="d-flex align-items-center gap-3 mb-4">
    @include('partials.avatar', ['user' => $user, 'size' => 72])
    <div>
        <h3 class="mb-0">{{ $user->name }}</h3>
        <span class="badge text-bg-warning">{{ $roleLabel }}</span>
        <span class="text-muted small ms-1">{{ $user->email }}</span>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card"><div class="card-body p-4">
            <h5 class="mb-3"><i class="bi bi-person-lines-fill text-brand"></i> Account details</h5>
            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Full name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Mobile number</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control @error('phone') is-invalid @enderror" placeholder="09xx xxx xxxx">
                        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Profile photo (optional, max 2 MB)</label>
                    <input type="file" name="photo" accept="image/*" class="form-control @error('photo') is-invalid @enderror">
                    @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    @if($user->photo_path)
                        <div class="form-check mt-2">
                            <input type="checkbox" name="remove_photo" value="1" id="remove_photo" class="form-check-input">
                            <label for="remove_photo" class="form-check-label">Remove current photo</label>
                        </div>
                    @endif
                </div>
                <button class="btn btn-brand">Save changes</button>
            </form>
        </div></div>
    </div>

    <div class="col-lg-5">
        <div class="card mb-4"><div class="card-body p-4">
            <h5 class="mb-3"><i class="bi bi-shield-lock text-brand"></i> Change password</h5>
            <form method="POST" action="{{ route('profile.password') }}">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Current password</label>
                    <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                    @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">New password</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Confirm new password</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
                <button class="btn btn-outline-brand">Update password</button>
            </form>
        </div></div>

        @if($user->isOwner())
            <div class="card"><div class="card-body p-4">
                <h6 class="mb-1">Your covered court</h6>
                <p class="text-muted small">Name, address, opening hours, photo and GCash details are managed on a separate page.</p>
                <a href="{{ route('owner.gym.edit') }}" class="btn btn-outline-secondary btn-sm">Edit covered court info</a>
            </div></div>
        @endif
    </div>
</div>
@endsection
