<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $gym = $request->user()->gym ?? abort(403);

        $approved = fn () => $gym->reservations()->where('reservations.status', Reservation::APPROVED);

        $stats = [
            'courts' => $gym->courts()->count(),
            'pending' => $gym->reservations()->where('reservations.status', Reservation::PENDING)->count(),
            'approved' => $approved()->count(),
            // money already received vs money still to collect on approved bookings
            'collected' => $approved()->where('reservations.payment_status', Reservation::PAID)->sum('reservations.total_price'),
            'to_collect' => $approved()->where('reservations.payment_status', Reservation::UNPAID)->sum('reservations.total_price'),
        ];

        return view('owner.dashboard', compact('gym', 'stats'));
    }
}
