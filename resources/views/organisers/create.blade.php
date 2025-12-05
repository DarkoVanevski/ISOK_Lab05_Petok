@extends('layout')
@section('content')
    <div class="container mt-4">
        <h2>Create an organiser</h2>
        <a href="{{route('organisers.index')}}" class="btn-primary btn my-5">Go back</a>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{route('organisers.store')}}" method="post">
        @csrf
        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="fullName" class="form-control" value="{{ old('fullName') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email *</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Phgone Number *</label>
            <input type="text" name="phoneNumber" class="form-control" value="{{ old('phoneNumber') }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Create</button>
    </form>
    </div>
@endsection
