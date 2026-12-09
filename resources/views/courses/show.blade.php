{{-- resources/views/courses/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <h1 class="page-title">Course Details</h1>

    <div class="card">
        <div class="detail-row"><strong>ID:</strong> {{ $course->id }}</div>
        <div class="detail-row"><strong>Name:</strong> {{ $course->name }}</div>
        <div class="detail-row"><strong>Duration:</strong> {{ $course->duration }}</div>
        <div class="detail-row"><strong>Fee:</strong> Rs. {{ number_format((float) $course->fee, 2) }}</div>
        <div class="detail-row"><strong>Difficulty:</strong> {{ $course->difficulty }}</div>
        <div class="detail-row"><strong>Active:</strong> {{ $course->is_active ? 'Yes' : 'No' }}</div>

        <div style="margin-top: 18px;">
            <a href="{{ route('courses.edit', $course) }}" class="btn btn-primary">Edit Course</a>
            <a href="{{ route('courses.index') }}" class="btn btn-secondary">Back to Courses</a>
        </div>
    </div>
@endsection