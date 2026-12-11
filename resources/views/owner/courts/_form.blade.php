@csrf
<div class="mb-3">
    <label class="form-label">Court name</label>
    <input type="text" name="name" value="{{ old('name', $court->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" required>
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label">Location inside your covered court</label>
    <input type="text" name="location" value="{{ old('location', $court->location ?? '') }}" class="form-control @error('location') is-invalid @enderror" required>
    @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" rows="3" class="form-control">{{ old('description', $court->description ?? '') }}</textarea>
</div>
<div class="mb-3">
    <label class="form-label">Hourly rate (₱)</label>
    <input type="number" step="0.01" min="0" name="hourly_rate" value="{{ old('hourly_rate', $court->hourly_rate ?? '') }}" class="form-control @error('hourly_rate') is-invalid @enderror" required>
    @error('hourly_rate') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label">Photo (optional, max 2 MB)</label>
    @if(!empty($court->photo_url))
        <div class="mb-2"><img src="{{ $court->photo_url }}" alt="" style="height: 100px; border-radius: 6px;"></div>
    @endif
    <input type="file" name="photo" accept="image/*" class="form-control @error('photo') is-invalid @enderror">
    @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
    @if(!empty($court->photo_path))
        <div class="form-check mt-1">
            <input type="checkbox" name="remove_photo" value="1" id="remove_photo" class="form-check-input">
            <label for="remove_photo" class="form-check-label">Remove current photo</label>
        </div>
    @endif
</div>
<div class="form-check mb-3">
    <input type="checkbox" name="is_active" value="1" id="is_active" class="form-check-input" @checked(old('is_active', $court->is_active ?? true))>
    <label for="is_active" class="form-check-label">Active (open for booking)</label>
</div>
<button class="btn btn-brand">Save</button>
<a href="{{ route('owner.courts.index') }}" class="btn btn-link">Cancel</a>
