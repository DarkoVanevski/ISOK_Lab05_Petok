@extends('layout')

@section('content')
    <div class="container mt-4">

        <h2>Create New Event</h2>
        <a href="{{ route('events.index') }}" class="btn btn-secondary mb-3">Back</a>


        <form action="{{ route('events.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Title *</label>
                <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description *</label>
                <textarea name="description" class="form-control" rows="4" required>{{ old('description') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Type *</label>
                <select name="type" class="form-select" required>
                    <option value="">-- Select Type --</option>
                    @foreach($types as $type)
                        <option value="{{ $type->value }}" {{ old('type') == $type->value ? 'selected' : '' }}>
                            {{ ucfirst($type->value) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Organiser *</label>
                <select name="organiser_id" class="form-select" required>
                    <option value="">-- Select Organiser --</option>
                    @foreach($organisers as $organiser)
                        <option value="{{ $organiser->id }}" {{ old('organiser_id') == $organiser->id ? 'selected' : '' }}>
                            {{ $organiser->fullName }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Date *</label>
                <input type="date" name="date" class="form-control" value="{{ old('date') }}" required>
            </div>

            <button type="submit" class="btn btn-primary">Create Event</button>
        </form>
    </div>
@endsection
