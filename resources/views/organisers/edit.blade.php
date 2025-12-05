@extends('layout')
@section('content')
    <div class="container mt-4">
        <h2>Edit an organiser</h2>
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
        <form action="{{route('organisers.update',$organiser)}}" method="post">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="fullName" class="form-control" value="{{ old('fullName',$organiser->fullName) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email *</label>
                <input type="email" name="email" class="form-control" value="{{ old('email',$organiser->email) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Phgone Number *</label>
                <input type="text" name="phoneNumber" class="form-control" value="{{ old('phoneNumber',$organiser->phoneNumber) }}" required>
            </div>

            <button type="submit" class="btn btn-primary">Edit</button>
        </form>
    </div>
@endsection
