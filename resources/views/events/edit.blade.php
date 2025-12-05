@extends('layout')

@section('content')
    <div class="container mt-4">

        <h2>Edit Event</h2>
        <a href="{{ route('events.index') }}" class="btn btn-secondary mb-3">Back</a>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('events.update', $event) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Title *</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $event->title) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description *</label>
                <textarea name="description" class="form-control" rows="4" required>{{ old('description', $event->description) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Type *</label>
                <select name="type" class="form-select" required>
                    @foreach($types as $type)
                        <option value="{{ $type->value }}" {{ (old('type', $event->type) == $type) ? 'selected' : '' }}>
                            {{ ucfirst($type->value) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Organiser *</label>
                <select name="organiser_id" class="form-select" required>
                    @foreach($organisers as $organiser)
                        <option value="{{ $organiser->id }}" {{ (old('organiser_id', $event->organiser_id) == $organiser->id) ? 'selected' : '' }}>
                            {{ $organiser->fullName }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Date *</label>
                <input type="date" name="date" class="form-control" value="{{ old('date', $event->date) }}" required>
            </div>

            <button type="submit" class="btn btn-primary">Update Event</button>
        </form>
    </div>
@endsection
