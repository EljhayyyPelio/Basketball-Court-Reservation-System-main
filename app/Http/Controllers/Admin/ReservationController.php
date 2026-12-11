<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $reservations = Reservation::with(['user', 'court'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderByDesc('date')
            ->orderByDesc('start_time')
            ->paginate(15)
            ->withQueryString();

        return view('admin.reservations.index', compact('reservations', 'status'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in([Reservation::APPROVED, Reservation::REJECTED, Reservation::CANCELLED])],
        ]);

        $reservation->update($data);

        return back()->with('success', 'Reservation marked as ' . $data['status'] . '.');
    }
}
