<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Notifications\ReservationAlert;
use App\Support\Notifier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $gym = $request->user()->gym ?? abort(403);
        $status = $request->query('status');

        $reservations = $gym->reservations()
            ->with(['user', 'court'])
            ->when($status, fn ($q) => $q->where('reservations.status', $status))
            ->orderByDesc('reservations.date')
            ->orderByDesc('reservations.start_time')
            ->paginate(15)
            ->withQueryString();

        return view('owner.reservations.index', compact('reservations', 'status'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        $gym = $request->user()->gym ?? abort(403);
        abort_unless($reservation->court->gym_id === $gym->id, 403);

        $data = $request->validate([
            'status' => ['required', Rule::in([Reservation::APPROVED, Reservation::REJECTED, Reservation::CANCELLED])],
        ]);

        $approved = $data['status'] === Reservation::APPROVED;

        $reservation->update($data + ($approved ? ['approved_at' => now()] : []));
        $reservation->load('court.gym', 'user');

        // The customer gets an email and a bell notification. When approved it links to the e-receipt.
        Notifier::send($reservation->user, new ReservationAlert(
            $reservation,
            'Your reservation was ' . $data['status'],
            $approved
                ? $gym->name . ' approved your reservation. Your e-receipt is ready.'
                : $gym->name . ' marked your reservation as ' . $data['status'] . '.',
            $approved ? route('reservations.receipt', $reservation) : route('reservations.index'),
            $approved ? 'View e-receipt' : 'View my reservations'
        ));

        return back()->with('success', 'Reservation marked as ' . $data['status'] . '.');
    }

    /** Owner confirms (or undoes) that the customer paid. */
    public function payment(Request $request, Reservation $reservation)
    {
        $gym = $request->user()->gym ?? abort(403);
        abort_unless($reservation->court->gym_id === $gym->id, 403);

        if (! in_array($reservation->status, [Reservation::PENDING, Reservation::APPROVED], true)) {
            return back()->with('error', 'Payment can only be changed for pending or approved reservations.');
        }

        $data = $request->validate([
            'payment_status' => ['required', Rule::in([Reservation::PAID, Reservation::UNPAID])],
        ]);

        $reservation->update([
            'payment_status' => $data['payment_status'],
            'paid_at' => $data['payment_status'] === Reservation::PAID ? now() : null,
        ]);

        if ($reservation->is_paid) {
            $reservation->load('court.gym', 'user');
            $hasReceipt = $reservation->status === Reservation::APPROVED;

            Notifier::send($reservation->user, new ReservationAlert(
                $reservation,
                'Payment received',
                $gym->name . ' confirmed your payment. Thank you!',
                $hasReceipt ? route('reservations.receipt', $reservation) : route('reservations.index'),
                $hasReceipt ? 'View e-receipt' : 'View my reservations'
            ));
        }

        return back()->with('success', 'Payment marked as ' . $data['payment_status'] . '.');
    }
}
