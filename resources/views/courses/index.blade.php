<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses</title>
</head>
<body>
    @includeIf('components.navbar')

    <h1>Courses</h1>

    <a href="{{ route('courses.create') }}">Create Course</a>

    @if ($courses->isEmpty())
        <p>No courses found.</p>
    @else
        <ul>
            @foreach ($courses as $course)
                <li>
                    <strong>{{ $course->title }}</strong>
                    @if ($course->description)
                        - {{ $course->description }}
                    @endif
                    <a href="{{ route('courses.show', $course) }}">View</a>
                    <a href="{{ route('courses.edit', $course) }}">Edit</a>

                    <form method="POST" action="{{ route('courses.destroy', $course) }}" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </li>
            @endforeach
        </ul>
    @endif
</body>
</html>