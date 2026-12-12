@php $selected = $selected ?? old('barangay'); @endphp
<select name="barangay" class="form-select @error('barangay') is-invalid @enderror" required>
    <option value="">Select barangay…</option>
    @foreach(\App\Support\TaclobanBarangays::all() as $b)
        <option value="{{ $b }}" @selected($selected === $b)>{{ $b }}</option>
    @endforeach
</select>
@error('barangay') <div class="invalid-feedback">{{ $message }}</div> @enderror
