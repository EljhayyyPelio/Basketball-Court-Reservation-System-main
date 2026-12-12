<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;

class ReceiptController extends Controller
{
    /** E-receipt of an approved reservation. Shown to the customer, the covered court owner and the platform admin. */
    public function show(Request $request, Reservation $reservation)
    {
        $reservation->load('court.gym.owner', 'user');
        $user = $request->user();

        abort_unless(
            $reservation->user_id === $user->id
                || $reservation->court->gym->user_id === $user->id
                || $user->isSuperAdmin(),
            403
        );

        if ($reservation->status !== Reservation::APPROVED) {
            $back = $user->isOwner() ? 'owner.reservations.index' : ($user->isClient() ? 'reservations.index' : 'home');

            return redirect()->route($back)->with('error', 'An e-receipt is only available for approved reservations.');
        }

        return view('receipts.show', ['r' => $reservation]);
    }
}
