@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <h1 class="page-title">Students</h1>

    <a href="{{ route('students.create') }}" class="btn btn-primary">Create Student</a>

    <div class="search-box">
        <label for="student-search">Search Students</label>
        <input
            type="search"
            id="student-search"
            class="form-control"
            placeholder="Search by name, email, or phone..."
        >
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="students-tbody">
                <tr><td colspan="5">Loading students...</td></tr>
            </tbody>
        </table>
    </div>

    <div class="pagination">
        <button type="button" id="prev-page" class="btn btn-secondary btn-sm">Previous</button>
        <span id="page-info">Page 1</span>
        <button type="button" id="next-page" class="btn btn-secondary btn-sm">Next</button>
    </div>

    <script>
        const searchInput = document.getElementById('student-search');
        const tbody = document.getElementById('students-tbody');
        const prevBtn = document.getElementById('prev-page');
        const nextBtn = document.getElementById('next-page');
        const pageInfo = document.getElementById('page-info');

        let currentPage = 1;
        let lastPage = 1;

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text ?? '';
            return div.innerHTML;
        }

        async function loadStudents(page = 1) {
            const search = encodeURIComponent(searchInput.value.trim());
            const res = await fetch(`{{ route('students.data') }}?page=${page}&search=${search}`);
            if (!res.ok) return;

            const data = await res.json();
            currentPage = data.current_page || 1;
            lastPage = data.last_page || 1;
            const students = data.students || [];

            pageInfo.textContent = `Page ${currentPage}`;
            prevBtn.disabled = currentPage <= 1;
            nextBtn.disabled = currentPage >= lastPage;

            if (!students.length) {
                tbody.innerHTML = '<tr><td colspan="5">No students found.</td></tr>';
                return;
            }

            tbody.innerHTML = students.map(student => `
                <tr>
                    <td>${escapeHtml(student.id)}</td>
                    <td>${escapeHtml(student.name)}</td>
                    <td>${escapeHtml(student.email)}</td>
                    <td>${escapeHtml(student.phone ?? '')}</td>
                    <td>
                        <div class="action-links">
                            <a href="/students/${student.id}">View</a>
                            <a href="/students/${student.id}/edit">Edit</a>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        let timer;
        searchInput.addEventListener('input', () => {
            clearTimeout(timer);
            timer = setTimeout(() => loadStudents(1), 200);
        });

        prevBtn.addEventListener('click', () => {
            if (currentPage > 1) loadStudents(currentPage - 1);
        });

        nextBtn.addEventListener('click', () => {
            if (currentPage < lastPage) loadStudents(currentPage + 1);
        });

        loadStudents(1);
    </script>
@endsection