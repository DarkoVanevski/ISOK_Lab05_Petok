@extends('layout')

@section('content')
    <div class="container mt-4">

        <h2>Event Details</h2>
        <a href="{{ route('events.index') }}" class="btn btn-secondary mb-3">Back</a>

        <div class="card">
            <div class="card-body">
                <h4 class="card-title">{{ $event->title }}</h4>
                <p><strong>Type:</strong> {{ ucfirst($event->type) }}</p>
                <p><strong>Description:</strong> {{ $event->description }}</p>
                <p><strong>Date:</strong> {{ $event->date }}</p>
                <p><strong>Organiser:</strong> {{ $event->organiser->fullName }}</p>
            </div>
        </div>

    </div>
@endsection
