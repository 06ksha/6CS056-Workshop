@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <h1 class="page-title">Student Details</h1>

    <div class="card">
        <div class="detail-row"><strong>ID:</strong> {{ $student->id }}</div>
        <div class="detail-row"><strong>Name:</strong> {{ $student->name }}</div>
        <div class="detail-row"><strong>Email:</strong> {{ $student->email }}</div>
        <div class="detail-row"><strong>Phone:</strong> {{ $student->phone }}</div>
        <div class="detail-row"><strong>Address:</strong> {{ $student->address }}</div>
        <div class="detail-row">
            <strong>Date of Birth:</strong>
            {{ $student->date_of_birth ? \Carbon\Carbon::parse($student->date_of_birth)->format('d M Y') : '' }}
        </div>
        <div class="detail-row">
            <strong>Age:</strong>
            {{ $student->date_of_birth ? \Carbon\Carbon::parse($student->date_of_birth)->age : '' }}
        </div>

        <div style="margin-top: 18px;">
            <a href="{{ route('students.edit', $student) }}" class="btn btn-primary">Edit Student</a>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">Back to Students</a>
        </div>
    </div>
@endsection