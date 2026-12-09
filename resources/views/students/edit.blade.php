{{-- resources/views/students/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
    <h1 class="page-title">Edit Student</h1>

    <div class="card">
        <form action="{{ route('students.update', $student) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $student->name) }}" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $student->email) }}" required>
            </div>

            <div class="form-group">
                <label for="phone">Phone</label>
                <input type="text" id="phone" name="phone" class="form-control" value="{{ old('phone', $student->phone) }}">
            </div>

            <div class="form-group">
                <label for="address">Address</label>
                <input type="text" id="address" name="address" class="form-control" value="{{ old('address', $student->address) }}">
            </div>

            <div class="form-group">
                <label for="date_of_birth">Date of Birth</label>
                <input type="date" id="date_of_birth" name="date_of_birth" class="form-control" value="{{ old('date_of_birth', optional($student->date_of_birth)->format('Y-m-d') ?? $student->date_of_birth) }}">
            </div>

            <button type="submit" class="btn btn-primary">Update Student</button>
            <a href="{{ route('students.show', $student) }}" class="btn btn-secondary">Back to Details</a>
        </form>
    </div>
@endsection