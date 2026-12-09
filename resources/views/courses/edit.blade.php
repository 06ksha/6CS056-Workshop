{{-- resources/views/courses/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <h1 class="page-title">Edit Course</h1>

    <div class="card">
        <form action="{{ route('courses.update', $course) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $course->name) }}" required>
            </div>

            <div class="form-group">
                <label for="duration">Duration</label>
                <input type="number" id="duration" name="duration" class="form-control" value="{{ old('duration', $course->duration) }}" required>
            </div>

            <div class="form-group">
                <label for="fee">Fee</label>
                <input type="number" step="0.01" id="fee" name="fee" class="form-control" value="{{ old('fee', $course->fee) }}" required>
            </div>

            <div class="form-group">
                <label for="difficulty">Difficulty</label>
                <input type="text" id="difficulty" name="difficulty" class="form-control" value="{{ old('difficulty', $course->difficulty) }}" required>
            </div>

            <div class="form-group">
                <label>
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $course->is_active) ? 'checked' : '' }}>
                    Active
                </label>
            </div>

            <button type="submit" class="btn btn-primary">Update Course</button>
            <a href="{{ route('courses.index') }}" class="btn btn-secondary">Back to Courses</a>
        </form>
    </div>
@endsection