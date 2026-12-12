<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Support\Photo;
use App\Support\TaclobanBarangays;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

class GymController extends Controller
{
    public function edit(Request $request)
    {
        $gym = $request->user()->gym ?? abort(403);

        return view('owner.gym.edit', compact('gym'));
    }

    public function update(Request $request)
    {
        $gym = $request->user()->gym ?? abort(403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'barangay' => ['required', Rule::in(TaclobanBarangays::all())],
            'map_coordinates' => ['nullable', 'regex:/^\s*-?\d{1,3}(\.\d+)?\s*,\s*-?\d{1,3}(\.\d+)?\s*$/'],
            'contact_number' => ['nullable', 'string', 'max:50'],
            'gcash_number' => ['nullable', 'string', 'max:30'],
            'gcash_name' => ['nullable', 'required_with:gcash_number', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'opening_time' => ['required', 'date_format:H:i'],
            'closing_time' => ['required', 'date_format:H:i', 'after:opening_time'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_photo' => ['nullable', 'boolean'],
        ]);

        $fields = Arr::except($data, ['photo', 'remove_photo', 'map_coordinates']);

        // "11.2050993, 124.9994990" (pasted from Google Maps) -> latitude + longitude
        $fields['latitude'] = null;
        $fields['longitude'] = null;
        if (! empty($data['map_coordinates'])) {
            [$lat, $lng] = array_map('floatval', explode(',', $data['map_coordinates']));
            if (abs($lat) > 90 || abs($lng) > 180) {
                return back()->withInput()->withErrors(['map_coordinates' => 'These coordinates are not valid.']);
            }
            $fields['latitude'] = $lat;
            $fields['longitude'] = $lng;
        }

        if ($request->hasFile('photo')) {
            Photo::delete($gym->photo_path);
            $fields['photo_path'] = Photo::store($request->file('photo'), 'gyms');
        } elseif ($request->boolean('remove_photo')) {
            Photo::delete($gym->photo_path);
            $fields['photo_path'] = null;
        }

        $gym->update($fields);

        return redirect()->route('owner.dashboard')->with('success', 'Covered court info updated.');
    }
}
