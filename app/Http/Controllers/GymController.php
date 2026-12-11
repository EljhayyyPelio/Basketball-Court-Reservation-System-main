<?php

namespace App\Http\Controllers;

use App\Models\Gym;
use Illuminate\Http\Request;

class GymController extends Controller
{
    /** Step 1 for players: choose a gym / barangay. */
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $gyms = Gym::approved()
            ->with(['courts' => fn ($c) => $c->where('is_active', true)])
            ->when($q !== '', fn ($query) => $query->where(
                fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('address', 'like', "%{$q}%")
            ))
            ->orderBy('name')
            ->get();

        return view('gyms.index', compact('gyms', 'q'));
    }

    /** Step 2: see the courts of that gym. */
    public function show(Gym $gym)
    {
        abort_unless($gym->is_approved, 404);

        $courts = $gym->courts()->where('is_active', true)->orderBy('name')->get();

        return view('gyms.show', compact('gym', 'courts'));
    }
}
