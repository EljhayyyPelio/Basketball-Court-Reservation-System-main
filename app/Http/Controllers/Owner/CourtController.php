<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Court;
use App\Support\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class CourtController extends Controller
{
    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'hourly_rate' => ['required', 'numeric', 'min:0', 'max:99999'],
            'is_active' => ['nullable', 'boolean'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_photo' => ['nullable', 'boolean'],
        ];
    }

    /** An owner can only touch courts of their own gym. */
    private function ownCourt(Request $request, Court $court): Court
    {
        $gym = $request->user()->gym ?? abort(403);
        abort_unless($court->gym_id === $gym->id, 404);

        return $court;
    }

    public function index(Request $request)
    {
        $gym = $request->user()->gym ?? abort(403);
        $courts = $gym->courts()->orderBy('name')->get();

        return view('owner.courts.index', compact('gym', 'courts'));
    }

    public function create()
    {
        return view('owner.courts.create');
    }

    public function store(Request $request)
    {
        $gym = $request->user()->gym ?? abort(403);

        $data = $request->validate($this->rules());
        $fields = Arr::except($data, ['photo', 'remove_photo']);
        $fields['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('photo')) {
            $fields['photo_path'] = Photo::store($request->file('photo'), 'courts');
        }

        $gym->courts()->create($fields);

        return redirect()->route('owner.courts.index')->with('success', 'Court added.');
    }

    public function edit(Request $request, Court $court)
    {
        $court = $this->ownCourt($request, $court);

        return view('owner.courts.edit', compact('court'));
    }

    public function update(Request $request, Court $court)
    {
        $court = $this->ownCourt($request, $court);

        $data = $request->validate($this->rules());
        $fields = Arr::except($data, ['photo', 'remove_photo']);
        $fields['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('photo')) {
            Photo::delete($court->photo_path);
            $fields['photo_path'] = Photo::store($request->file('photo'), 'courts');
        } elseif ($request->boolean('remove_photo')) {
            Photo::delete($court->photo_path);
            $fields['photo_path'] = null;
        }

        $court->update($fields);

        return redirect()->route('owner.courts.index')->with('success', 'Court updated.');
    }

    public function destroy(Request $request, Court $court)
    {
        $court = $this->ownCourt($request, $court);
        Photo::delete($court->photo_path);
        $court->delete();

        return redirect()->route('owner.courts.index')->with('success', 'Court deleted.');
    }
}
