@extends('layout')

@section('content')
    <div class="container mt-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Organisers</h2>
            <a href="{{ route('organisers.create') }}" class="btn btn-primary">Create</a>
        </div>

        <table class="table table-bordered table-striped">
            <thead>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th width="200px">Actions</th>
            </tr>
            </thead>
            <tbody>
            @forelse($organisers as $organiser)
                <tr>
                    <td>{{ $organiser->id }}</td>
                    <td>{{ $organiser->fullName }}</td>
                    <td>{{ $organiser->email }}</td>
                    <td>{{ $organiser->phoneNumber }}</td>
                    <td>
                        <a href="{{ route('organisers.show', $organiser) }}" class="btn btn-info btn-sm">Show</a>
                        <a href="{{ route('organisers.edit', $organiser) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('organisers.destroy', $organiser) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Sure??');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">No organisers.</td></tr>
            @endforelse
            </tbody>
        </table>

        <div class="mt-3">
            {{ $organisers->links() }}
        </div>

    </div>
@endsection
