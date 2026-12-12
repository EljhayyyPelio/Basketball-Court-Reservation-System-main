@extends('layouts.app')
@section('title', 'Covered Court Info')
@section('content')
<div class="row justify-content-center"><div class="col-md-7">
    <div class="card shadow-sm"><div class="card-body">
        <h4 class="mb-1">Covered court info</h4>
        <p class="text-muted">This is what players see when they browse covered courts. Your personal details are under <a href="{{ route('profile.edit') }}">My Profile</a>.</p>
        <form method="POST" action="{{ route('owner.gym.update') }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">Covered court / barangay name</label>
                <input type="text" name="name" value="{{ old('name', $gym->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Barangay (Tacloban City)</label>
                    @include('partials.barangay-select', ['selected' => old('barangay', $gym->barangay)])
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Street / landmark</label>
                    <input type="text" name="address" value="{{ old('address', $gym->address) }}" class="form-control @error('address') is-invalid @enderror" required>
                    @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Map pin (optional)</label>
                <input type="text" name="map_coordinates" value="{{ old('map_coordinates', $gym->latitude !== null ? $gym->latitude . ', ' . $gym->longitude : '') }}" class="form-control @error('map_coordinates') is-invalid @enderror" placeholder="11.2050993, 124.9994990">
                @error('map_coordinates') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <div class="form-text">For an exact pin: open Google Maps, right-click your covered court, click the numbers at the top of the menu to copy them, and paste here. Leave empty to use your address.</div>
            </div>
            <div class="mb-3">
                <label class="form-label">Contact number</label>
                <input type="text" name="contact_number" value="{{ old('contact_number', $gym->contact_number) }}" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" rows="3" class="form-control">{{ old('description', $gym->description) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Covered court photo (optional, max 2 MB)</label>
                @if($gym->photo_url)
                    <div class="mb-2"><img src="{{ $gym->photo_url }}" alt="" style="height: 120px; border-radius: 6px;"></div>
                @endif
                <input type="file" name="photo" accept="image/*" class="form-control @error('photo') is-invalid @enderror">
                @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                @if($gym->photo_path)
                    <div class="form-check mt-1">
                        <input type="checkbox" name="remove_photo" value="1" id="remove_photo" class="form-check-input">
                        <label for="remove_photo" class="form-check-label">Remove current photo</label>
                    </div>
                @endif
            </div>

            <div class="row">
                <div class="col mb-3">
                    <label class="form-label">Opens at</label>
                    <input type="time" name="opening_time" value="{{ old('opening_time', $gym->opening_time) }}" class="form-control @error('opening_time') is-invalid @enderror" required>
                    @error('opening_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col mb-3">
                    <label class="form-label">Closes at</label>
                    <input type="time" name="closing_time" value="{{ old('closing_time', $gym->closing_time) }}" class="form-control @error('closing_time') is-invalid @enderror" required>
                    @error('closing_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <h6 class="mt-2">GCash payments (optional)</h6>
            <p class="text-muted small">Leave empty if you only accept cash. Players will see these details when they choose GCash.</p>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">GCash number</label>
                    <input type="text" name="gcash_number" value="{{ old('gcash_number', $gym->gcash_number) }}" class="form-control @error('gcash_number') is-invalid @enderror">
                    @error('gcash_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Account name</label>
                    <input type="text" name="gcash_name" value="{{ old('gcash_name', $gym->gcash_name) }}" class="form-control @error('gcash_name') is-invalid @enderror">
                    @error('gcash_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <button class="btn btn-brand">Save</button>
            <a href="{{ route('owner.dashboard') }}" class="btn btn-link">Cancel</a>
        </form>
    </div></div>
</div></div>
@endsection
