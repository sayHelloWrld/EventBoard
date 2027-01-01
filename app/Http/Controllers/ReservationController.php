<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function create(Request $request) {
        $validated = $request->validate([
            'reservation_holder' => [
                'required',
                'string',
                'max:255'
            ],
            'event_id' => [
                'required',
                'exists:events,id'
            ]
        ]);

        $reservation = new Reservation($validated);
        $reservation->save();

        return redirect(route('events.details', $validated['event_id']));
    }
}
