<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $course->title }}</title>
</head>
<body>
    @includeIf('components.navbar')

    <h1>{{ $course->title }}</h1>
    <p>{{ $course->description }}</p>

    <a href="{{ route('courses.index') }}">Back to Courses</a>
    <a href="{{ route('courses.edit', $course) }}">Edit</a>
</body>
</html>