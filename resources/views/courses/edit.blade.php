<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course</title>
</head>
<body>
    @includeIf('components.navbar')

    <h1>Edit Course</h1>

    <form method="POST" action="{{ route('courses.update', $course) }}">
        @csrf
        @method('PUT')

        <div>
            <label for="title">Title</label>
            <input id="title" type="text" name="title" value="{{ old('title', $course->title) }}" required>
            @error('title')
                <div>{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label for="description">Description</label>
            <textarea id="description" name="description">{{ old('description', $course->description) }}</textarea>
            @error('description')
                <div>{{ $message }}</div>
            @enderror
        </div>

        <button type="submit">Update Course</button>
    </form>
</body>
</html>