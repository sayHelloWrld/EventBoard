<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;

class EventsController extends Controller
{
    public function index() {
        $events = Event::all();

        return view('events.index', compact('events'));
    }

    public function details(Request $request, Event $event) {
        $validated = $request->validate([
            'filterRating' => [
                'nullable',
                'numeric',
                'in:1,2,3,4,5'
            ],
            'sortRating' => [
                'nullable',
                'string',
                'in:asc,desc'
            ]
        ]);

        $reviews = $event->reviews();

        if (isset($validated['filterRating'])) {
            $reviews = $reviews->where('rating', $validated['filterRating']);
        }

        if (isset($validated['sortRating'])) {
            $reviews = $reviews->orderBy('rating', $validated['sortRating']);
        }

        $event->reviews = $reviews->get();

        return view('events.details', compact('event'));
    }
}
