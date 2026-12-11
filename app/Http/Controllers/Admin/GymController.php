<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gym;
use App\Notifications\GymAlert;
use App\Support\Notifier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GymController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $gyms = Gym::with('owner')
            ->withCount('courts')
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderByRaw("status = 'pending' desc")
            ->orderBy('name')
            ->get();

        return view('admin.gyms.index', compact('gyms', 'status'));
    }

    public function update(Request $request, Gym $gym)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in([Gym::APPROVED, Gym::SUSPENDED, Gym::PENDING])],
        ]);

        $gym->update($data);

        Notifier::send($gym->owner, new GymAlert(
            $gym,
            'Your covered court was ' . $data['status'],
            $data['status'] === Gym::APPROVED
                ? 'Good news! Your covered court is now visible to players and can receive reservations.'
                : 'The status of your covered court was changed to ' . $data['status'] . '. Please contact the platform admin if you have questions.',
            route('owner.dashboard'),
            'Open my dashboard'
        ));

        return back()->with('success', $gym->name . ' is now ' . $data['status'] . '.');
    }
}
