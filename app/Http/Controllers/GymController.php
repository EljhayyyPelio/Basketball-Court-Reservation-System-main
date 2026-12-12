<?php

namespace App\Http\Controllers;

use App\Models\Gym;
use App\Support\TaclobanBarangays;
use Illuminate\Http\Request;

class GymController extends Controller
{
    /** Step 1 for players: choose a covered court (search by name/address or filter by barangay). */
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $all = TaclobanBarangays::all();
        $barangay = in_array($request->query('barangay'), $all, true) ? $request->query('barangay') : null;

        $gyms = Gym::approved()
            ->with(['courts' => fn ($c) => $c->where('is_active', true)])
            ->when($barangay, fn ($query) => $query->where('barangay', $barangay))
            ->when($q !== '', fn ($query) => $query->where(
                fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('address', 'like', "%{$q}%")
            ))
            ->orderBy('name')
            ->get();

        // Only offer barangays that actually have a listed covered court, in natural order.
        $used = Gym::approved()->whereNotNull('barangay')->pluck('barangay')->all();
        $barangays = array_values(array_filter($all, fn ($b) => in_array($b, $used, true)));

        return view('gyms.index', compact('gyms', 'q', 'barangay', 'barangays'));
    }

    /** Step 2: see the courts of that gym. */
    public function show(Gym $gym)
    {
        abort_unless($gym->is_approved, 404);

        $courts = $gym->courts()->where('is_active', true)->orderBy('name')->get();

        return view('gyms.show', compact('gym', 'courts'));
    }
}
