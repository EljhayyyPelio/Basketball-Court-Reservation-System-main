<?php

namespace App\Http\Controllers;

use App\Models\Court;
use App\Models\Reservation;
use App\Notifications\ReservationAlert;
use App\Support\Notifier;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $reservations = $request->user()->reservations()
            ->with('court.gym')
            ->orderByDesc('date')
            ->orderByDesc('start_time')
            ->paginate(10);

        return view('reservations.index', compact('reservations'));
    }

    public function store(Request $request, Court $court)
    {
        $court->load('gym');
        abort_unless($court->is_active && $court->gym?->is_approved, 404);
        $gym = $court->gym;

        $data = $request->validate([
            'date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'notes' => ['nullable', 'string', 'max:500'],
            'payment_method' => ['required', Rule::in([Reservation::CASH, Reservation::GCASH])],
            'payment_reference' => ['nullable', 'string', 'max:100'],
        ]);

        if ($data['payment_method'] === Reservation::GCASH && ! $gym->accepts_gcash) {
            return back()->withInput()->withErrors(['payment_method' => 'This covered court does not accept GCash.']);
        }

        // Each gym sets its own opening hours.
        if ($data['start_time'] < $gym->opening_time || $data['end_time'] > $gym->closing_time) {
            return back()->withInput()->withErrors([
                'start_time' => "{$gym->name} is open from {$gym->opening_time} to {$gym->closing_time}.",
            ]);
        }

        $start = Carbon::parse($data['date'] . ' ' . $data['start_time']);
        if ($start->isPast()) {
            return back()->withInput()->withErrors(['start_time' => 'That time has already passed.']);
        }

        $hours = $start->diffInMinutes(Carbon::parse($data['date'] . ' ' . $data['end_time'])) / 60;
        $total = round($hours * (float) $court->hourly_rate, 2);

        $reservation = DB::transaction(function () use ($request, $court, $data, $total) {
            // Lock the court row so two people can't book the same slot at the same time.
            Court::whereKey($court->id)->lockForUpdate()->first();

            if (Reservation::overlapping($court->id, $data['date'], $data['start_time'], $data['end_time'])->exists()) {
                return null;
            }

            return Reservation::create([
                'user_id' => $request->user()->id,
                'court_id' => $court->id,
                'date' => $data['date'],
                'start_time' => $data['start_time'],
                'end_time' => $data['end_time'],
                'total_price' => $total,
                'status' => Reservation::PENDING,
                'notes' => $data['notes'] ?? null,
                'payment_method' => $data['payment_method'],
                'payment_status' => Reservation::UNPAID,
                'payment_reference' => $data['payment_method'] === Reservation::GCASH ? ($data['payment_reference'] ?? null) : null,
            ]);
        });

        if (! $reservation) {
            return back()->withInput()->withErrors([
                'start_time' => 'Sorry, that time slot is already booked. Please pick another.',
            ]);
        }

        $reservation->setRelation('court', $court);
        $reservation->setRelation('user', $request->user());

        // Emails: one to the gym owner, one confirmation to the client.
        Notifier::send($gym->owner, new ReservationAlert(
            $reservation,
            'New reservation request - ' . $gym->name,
            $request->user()->name . ' requested a reservation. Please review it.',
            route('owner.reservations.index'),
            'Review reservations'
        ));
        Notifier::send($request->user(), new ReservationAlert(
            $reservation,
            'We received your reservation',
            'Your request is pending approval by ' . $gym->name . '.',
            route('reservations.index'),
            'View my reservations'
        ));

        return redirect()->route('reservations.index')
            ->with('success', 'Reservation submitted! Please wait for ' . $gym->name . ' to approve it.');
    }

    public function cancel(Request $request, Reservation $reservation)
    {
        abort_unless($reservation->user_id === $request->user()->id, 403);

        if (! in_array($reservation->status, [Reservation::PENDING, Reservation::APPROVED], true)) {
            return back()->with('error', 'This reservation can no longer be cancelled.');
        }

        $reservation->update(['status' => Reservation::CANCELLED]);
        $reservation->load('court.gym');

        Notifier::send($reservation->court->gym->owner, new ReservationAlert(
            $reservation,
            'Reservation cancelled by the customer',
            $request->user()->name . ' cancelled a reservation.',
            route('owner.reservations.index'),
            'View reservations'
        ));

        return back()->with('success', 'Reservation cancelled.');
    }

    /** Client sends (or fixes) the GCash reference number after paying. */
    public function updateReference(Request $request, Reservation $reservation)
    {
        abort_unless($reservation->user_id === $request->user()->id, 403);

        if ($reservation->payment_method !== Reservation::GCASH
            || $reservation->is_paid
            || ! in_array($reservation->status, [Reservation::PENDING, Reservation::APPROVED], true)) {
            return back()->with('error', 'The payment reference can no longer be changed.');
        }

        $data = $request->validate(['payment_reference' => ['required', 'string', 'max:100']]);

        $reservation->update($data);
        $reservation->load('court.gym', 'user');

        Notifier::send($reservation->court->gym->owner, new ReservationAlert(
            $reservation,
            'GCash reference submitted',
            $request->user()->name . ' sent GCash reference ' . $data['payment_reference'] . '. Please verify it and mark the reservation as paid.',
            route('owner.reservations.index'),
            'View reservations'
        ));

        return back()->with('success', 'GCash reference saved. The covered court will verify your payment.');
    }
}
