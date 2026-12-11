<?php

namespace App\Http\Controllers;

use App\Support\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_photo' => ['nullable', 'boolean'],
        ]);

        $fields = Arr::only($data, ['name', 'email', 'phone']);

        if ($request->hasFile('photo')) {
            Photo::delete($user->photo_path);
            $fields['photo_path'] = Photo::store($request->file('photo'), 'avatars');
        } elseif ($request->boolean('remove_photo')) {
            Photo::delete($user->photo_path);
            $fields['photo_path'] = null;
        }

        $user->forceFill($fields)->save();

        return back()->with('success', 'Your profile was updated.');
    }

    public function password(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $request->user()->forceFill(['password' => $data['password']])->save();

        return back()->with('success', 'Your password was changed.');
    }
}
