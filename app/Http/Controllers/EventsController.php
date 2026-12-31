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

    public function details(Event $event) {
        return view('events.details', compact('event'));
    }
}
