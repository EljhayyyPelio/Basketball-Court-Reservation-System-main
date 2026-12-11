<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Support\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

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
            'contact_number' => ['nullable', 'string', 'max:50'],
            'gcash_number' => ['nullable', 'string', 'max:30'],
            'gcash_name' => ['nullable', 'required_with:gcash_number', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'opening_time' => ['required', 'date_format:H:i'],
            'closing_time' => ['required', 'date_format:H:i', 'after:opening_time'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_photo' => ['nullable', 'boolean'],
        ]);

        $fields = Arr::except($data, ['photo', 'remove_photo']);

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
