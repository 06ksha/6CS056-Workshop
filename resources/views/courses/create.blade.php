@extends('layouts.app')

@section('title', 'Create Course')

@section('content')
    <h1 class="page-title">Create Course</h1>

    <div class="card">
        <form action="{{ route('courses.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>

            <div class="form-group">
                <label for="duration">Duration</label>
                <input type="number" id="duration" name="duration" class="form-control" value="{{ old('duration') }}" required>
            </div>

            <div class="form-group">
                <label for="fee">Fee</label>
                <input type="number" step="0.01" id="fee" name="fee" class="form-control" value="{{ old('fee') }}" required>
            </div>

            <div class="form-group">
                <label for="difficulty">Difficulty</label>
                <input type="text" id="difficulty" name="difficulty" class="form-control" value="{{ old('difficulty') }}" required>
            </div>

            <div class="form-group">
                <label>
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', 1) ? 'checked' : '' }}>
                    Active
                </label>
            </div>

            <button type="submit" class="btn btn-primary">Save Course</button>
            <a href="{{ route('courses.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection