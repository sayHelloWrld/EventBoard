@extends('layouts.main')

@section('content')

<div class="card shadow-sm h-100">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="card-title mb-0">{{ $event->name }}</h5>

            <div class="d-flex">
                <a href="/" class="btn btn-primary btn-sm mr-2">Edit</a>
                <a href="/" class="btn btn-danger btn-sm">Delete</a>
            </div>
        </div>
        <hr>
        <p class="card-text mb-2">
            <strong>Location:</strong> {{ $event->location }}
        </p>
        <p class="card-text mb-2">
            <strong>Capacity:</strong> {{ $event->capacity }} attendees
        </p>
        <p class="card-text mb-2">
            <strong>Date:</strong> {{ $event->date }}
        </p>
        <p class="card-text mb-0">
            <strong>Time:</strong> {{ $event->time }}
        </p>
    </div>
</div>

<div class="card shadow-sm mt-2">
    <div class="card-body">
        <h5 class="mb-3">Reserved Participants</h5>
        <ul class="list-group mb-4">
            @foreach ($event->reservations as $reservation)
                <li class="list-group-item">{{ $reservation->reservation_holder }}</li>
            @endforeach
        </ul>
        <hr>
        <h5 class="mb-3">Create a Reservation</h5>
        <form action="{{ route('reservations.create') }}" method="POST">
            @csrf
            <div class="form-row align-items-end">
                <div class="col">
                    <label for="reservationHolderName">Reservation Holder</label>
                    <input
                        type="text"
                        id="reservationHolderName"
                        name="reservation_holder"
                        class="form-control @error('reservation_holder') is-invalid @enderror"
                        placeholder="Enter your name"
                        aria-label="Your name"
                        value="{{ old('reservation_holder') }}"
                    >
                    @error('reservation_holder')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                    <input
                        type="number"
                        name="event_id"
                        value="{{ $event->id }}"
                        hidden
                    >
                    <button type="submit" class="btn btn-primary mt-2" @if(count($event->reservations) >= $event->capacity) disabled @endif>Create reservation</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm mt-2">
    <div class="card-body">
        <form action="{{ route('events.details', $event->id) }}" method="GET" class="mb-4">
            <div class="form-row align-items-end">
                <div class="col-md-5 mb-2">
                    <label for="filterRating">Filter by Rating</label>
                    <select class="form-control" id="filterRating" name="filterRating">
                        <option value="">All Ratings</option>
                        <option value="5">5 Stars</option>
                        <option value="4">4 Stars</option>
                        <option value="3">3 Stars</option>
                        <option value="2">2 Stars</option>
                        <option value="1">1 Star</option>
                    </select>
                </div>

                <div class="col-md-5 mb-2">
                    <label for="sortRating">Sort by Rating</label>
                    <select class="form-control" id="sortRating" name="sortRating">
                        <option value="">None</option>
                        <option value="desc">Highest to Lowest</option>
                        <option value="asc">Lowest to Highest</option>
                    </select>
                </div>

                <div class="col-md-2 mb-2">
                    <button type="submit" class="btn btn-primary btn-block w-content">Apply</button>
                </div>
            </div>
        </form>
        <hr>
        <h5 class="mb-3">Reviews</h5>

        <div class="mb-4">
            @foreach ($event->reviews as $review)
                <div class="card mb-3">
                    <div class="card-body">
                        <h6 class="card-title">{{ $review->reviewer_name }}</h6>
                        <p class="mb-2">
                            <strong>Rating:</strong> {{ $review->rating }} / 5
                        </p>
                        <p class="card-text mb-0">{{ $review->comment }}</p>
                    </div>
                </div>
            @endforeach
        </div>
        <hr>
        <h5 class="mb-3">Write a Review</h5>

        <form action="{{ route('reviews.create') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="reviewerName">Reviewer Name</label>
                <input
                    type="text"
                    class="form-control @error('reviewer_name') is-invalid @enderror"
                    id="reviewerName"
                    name="reviewer_name"
                    placeholder="Enter your name"
                    value="{{ old('reviewer_name') }}"
                >
                @error('reviewer_name')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="form-group">
                <label class="d-block">Rating</label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="rating" id="rating1" value="1" @if(old('rating') == '1') checked @endif>
                    <label class="form-check-label" for="rating1">1</label>
                </div>

                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="rating" id="rating2" value="2" @if(old('rating') == '2') checked @endif>
                    <label class="form-check-label" for="rating2">2</label>
                </div>

                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="rating" id="rating3" value="3" @if(old('rating') == '3') checked @endif>
                    <label class="form-check-label" for="rating3">3</label>
                </div>

                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="rating" id="rating4" value="4" @if(old('rating') == '4') checked @endif>
                    <label class="form-check-label" for="rating4">4</label>
                </div>

                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="rating" id="rating5" value="5" @if(old('rating') == null || old('rating') == '5') checked @endif>
                    <label class="form-check-label" for="rating5">5</label>
                </div>
            </div>
            @error('rating')
                <div class="invalid-feedback" style="display: block">
                    {{ $message }}
                </div>
            @enderror

            <div class="form-group">
                <label for="reviewComment">Comment</label>
                <textarea
                    class="form-control @error('comment') is-invalid @enderror"
                    id="reviewComment"
                    name="comment"
                    rows="3"
                    placeholder="Write your review..."
                >{{ old('comment') }}</textarea>
                @error('comment')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            <input
                type="number"
                name="event_id"
                value="{{ $event->id }}"
                hidden
            >
            <button type="submit" class="btn btn-primary">Submit review</button>
        </form>
    </div>
</div>
@endsection