<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;

class ReviewsController extends Controller
{
    public function create(Request $request) {
        $validated = $request->validate([
            'reviewer_name' => [
                'required',
                'string',
                'max:255'
            ],
            'rating' => [
                'required',
                'numeric',
                'in:1,2,3,4,5'
            ],
            'comment' => [
                'required',
                'string',
                'max:255'
            ],
            'event_id' => [
                'required',
                'exists:events,id'
            ]
        ]);

        $review = new Review($validated);
        $review->save();

        return redirect(route('events.details', $validated['event_id']));
    }
}
