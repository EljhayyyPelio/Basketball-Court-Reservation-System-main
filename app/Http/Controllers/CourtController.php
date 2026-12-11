<?php

namespace App\Http\Controllers;

use App\Models\Court;
use App\Models\Reservation;
use Illuminate\Http\Request;

class CourtController extends Controller
{
    /** Step 3: court details + booking form. */
    public function show(Request $request, Court $court)
    {
        $court->load('gym');
        abort_unless($court->is_active && $court->gym?->is_approved, 404);

        $date = $request->validate(['date' => ['nullable', 'date']])['date'] ?? now()->toDateString();

        $booked = Reservation::active()
            ->where('court_id', $court->id)
            ->whereDate('date', $date)
            ->orderBy('start_time')
            ->get();

        return view('courts.show', compact('court', 'date', 'booked'));
    }
}
