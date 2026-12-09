@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <h1 class="page-title">Courses</h1>

    <a href="{{ route('courses.create') }}" class="btn btn-primary">Create Course</a>

    <div class="search-box">
        <label for="course-search">Search Courses</label>
        <input
            type="search"
            id="course-search"
            class="form-control"
            placeholder="Search by course name..."
            value="{{ $search ?? '' }}"
        >
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Duration</th>
                    <th>Fee</th>
                    <th>Difficulty</th>
                    <th>Active</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="courses-tbody">
                @forelse ($courses as $course)
                    <tr>
                        <td>{{ $course->id }}</td>
                        <td>{{ $course->name ?? $course->title }}</td>
                        <td>{{ $course->duration }}</td>
                        <td>Rs. {{ number_format((float) ($course->fee ?? 0), 2) }}</td>
                        <td>{{ $course->difficulty }}</td>
                        <td>{{ !empty($course->is_active) ? 'Yes' : 'No' }}</td>
                        <td>
                            <div class="action-links">
                                <a href="{{ route('courses.show', $course) }}">View</a>
                                <a href="{{ route('courses.edit', $course) }}">Edit</a>
                                <form action="{{ route('courses.destroy', $course) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Delete this course?')">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">No courses found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <script>
        const searchInput = document.getElementById('course-search');
        const tbody = document.getElementById('courses-tbody');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';

        function formatFee(value) {
            return 'Rs. ' + Number(value || 0).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text ?? '';
            return div.innerHTML;
        }

        function renderCourses(courses) {
            if (!courses.length) {
                tbody.innerHTML = '<tr><td colspan="7">No courses found.</td></tr>';
                return;
            }

            tbody.innerHTML = courses.map(course => `
                <tr>
                    <td>${escapeHtml(course.id)}</td>
                    <td>${escapeHtml(course.name ?? course.title ?? '')}</td>
                    <td>${escapeHtml(course.duration ?? '')}</td>
                    <td>${formatFee(course.fee)}</td>
                    <td>${escapeHtml(course.difficulty ?? '')}</td>
                    <td>${course.is_active ? 'Yes' : 'No'}</td>
                    <td>
                        <div class="action-links">
                            <a href="/courses/${course.id}">View</a>
                            <a href="/courses/${course.id}/edit">Edit</a>
                            <form action="/courses/${course.id}" method="POST" style="display:inline;">
                                <input type="hidden" name="_token" value="${csrfToken}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Delete this course?')">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        let timer;
        searchInput.addEventListener('input', () => {
            clearTimeout(timer);
            timer = setTimeout(async () => {
                const q = encodeURIComponent(searchInput.value.trim());
                const res = await fetch(`{{ route('courses.search') }}?search=${q}`);
                if (!res.ok) return;
                const data = await res.json();
                renderCourses(data.courses || []);
            }, 200);
        });
    </script>
@endsection