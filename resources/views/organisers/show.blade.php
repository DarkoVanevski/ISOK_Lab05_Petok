@extends('layout')

@section('content')
    <div class="container mt-4">
        <a href="{{route('organisers.index')}}" class="btn-primary btn my-5">Go back</a>
        <div class="card mb-4">
            <div class="card-body">
                <h4 class="card-title">{{$organiser->fullName}}</h4>
                <p>Email : {{$organiser->email}}</p>
                <p>Phone : {{$organiser->phoneNumber}}</p>
            </div>
        </div>

        <h4>Events:</h4>

        @if($events->count())
            <table class="table table-bordered table-striped">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Date</th>
                    <th width="150px">Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach($events as $event)
                    <tr>
                        <td>{{ $event->id }}</td>
                        <td>{{ $event->title }}</td>
                        <td>{{ ucfirst($event->type) }}</td>
                        <td>{{ $event->date }}</td>
                        <td>
                            <a href="{{ route('events.show', $event) }}" class="btn btn-info btn-sm">Show</a>
                            <a href="{{ route('events.edit', $event) }}" class="btn btn-warning btn-sm">Edit</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
        <div class="mt-3">
            {{ $events->links() }}
        </div>
    </div>
@endsection
