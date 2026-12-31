@extends('layouts.main')

@section('content')
<h2 class="mb-4">Events</h2>
<div class="row">
    @foreach ($events as $event)
        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $event->name }}</h5>
                    <p class="card-text mb-2">
                        <strong>Date:</strong> {{ $event->date }}
                    </p>
                    <p class="card-text mb-3">
                        <strong>Time:</strong> {{ $event->time }}
                    </p>
                    <a href="{{ route('events.details', $event->id) }}" class="btn btn-primary mt-auto">More details</a>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection