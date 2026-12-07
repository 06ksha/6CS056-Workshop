<h1>Courses</h1>
<a href="{{ route('courses.create') }}" class="btn">Create Course</a>

<div class="form-group">
    <label for="course-search">Search Courses</label>
    <input
        type="search"
        id="course-search"
        placeholder="Search by course name..."
    >
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Duration</th>
            <th>Fee</th>
            <th>Difficulty</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody id="course-results">
        @forelse($courses as $course)
            <tr>
                <td>{{ $course->id }}</td>
                <td>{{ $course->name }}</td>
                <td>{{ $course->duration }}</td>
                <td>Rs. {{ number_format($course->fee, 2) }}</td>
                <td>{{ $course->difficulty }}</td>
                <td>
                    <a href="{{ route('courses.show', $course->id) }}">View</a>
                    <a href="{{ route('courses.edit', $course->id) }}">Edit</a>
                    <form action="{{ route('courses.destroy', $course->id) }}" method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this record?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">No courses found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<script>
const searchInput = document.querySelector('#course-search');
const courseResults = document.querySelector('#course-results');
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

let searchTimeout = null;
let courseController = null;

function buildTableRow(course) {
    return `
        <tr>
            <td>${course.id}</td>
            <td>${course.name}</td>
            <td>${course.duration}</td>
            <td>Rs. ${Number(course.fee).toFixed(2)}</td>
            <td>${course.difficulty}</td>
            <td>
                <a href="/courses/${course.id}">View</a>
                <a href="/courses/${course.id}/edit">Edit</a>
                <form action="/courses/${course.id}" method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this record?')">
                    <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="btn">Delete</button>
                </form>
            </td>
        </tr>
    `;
}

async function searchCourses(search) {
    if (courseController) {
        courseController.abort();
    }
    courseController = new AbortController();

    const params = new URLSearchParams({ search });

    try {
        const response = await fetch(`/courses/search?${params.toString()}`, {
            signal: courseController.signal,
            headers: {
                'Accept': 'application/json',
            },
        });

        if (!response.ok) {
            throw new Error(`HTTP error! Status: ${response.status}`);
        }

        const courses = await response.json();

        if (!Array.isArray(courses) || courses.length === 0) {
            courseResults.innerHTML = `
                <tr>
                    <td colspan="6">No courses found.</td>
                </tr>
            `;
            return;
        }

        courseResults.innerHTML = courses.map(buildTableRow).join('');
    } catch (error) {
        if (error.name === 'AbortError') {
            return;
        }
        console.error('Course search failed:', error);
        courseResults.innerHTML = `
            <tr>
                <td colspan="6">Failed to load courses. Please try again.</td>
            </tr>
        `;
    }
}

searchInput.addEventListener('input', function () {
    clearTimeout(searchTimeout);
    const value = this.value;
    searchTimeout = setTimeout(() => {
        searchCourses(value);
    }, 300);
});
</script>
```[cite: 2, 5, 6, 7]