<h1>Students</h1>
<a href="{{ route('students.create') }}" class="btn">Add Student</a>

<div class="form-group">
    <label for="student-search">Search Students</label>
    <input
        type="search"
        id="student-search"
        placeholder="Search students..."
    >
</div>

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
    <tbody id="student-table-body">
        {{-- Students will be loaded using Fetch API --}}
    </tbody>
</table>

<div id="student-pagination">
    <button type="button" id="student-previous" disabled>Previous</button>
    <span id="student-page">Page 1</span>
    <button type="button" id="student-next">Next</button>
</div>

<script>
let currentStudentPage = 1;
let lastStudentPage = 1;
let studentController = null;
let studentSearchTimeout = null;

const studentSearchInput = document.querySelector("#student-search");
const studentTableBody = document.querySelector("#student-table-body");
const previousButton = document.querySelector("#student-previous");
const nextButton = document.querySelector("#student-next");
const pageLabel = document.querySelector("#student-page");

function renderStudents(data) {
    let studentTableRows = '';

    if (!data.students || data.students.length === 0) {
        studentTableRows = `
            <tr>
                <td colspan="5">No students found.</td>
            </tr>
        `;
        studentTableBody.innerHTML = studentTableRows;
        return;
    }

    data.students.forEach(student => {
        studentTableRows += `
            <tr>
                <td>${student.id}</td>
                <td>${student.name}</td>
                <td>${student.email}</td>
                <td>${student.phone}</td>
                <td>
                    <a href="/students/${student.id}">View</a>
                    <a href="/students/${student.id}/edit">Edit</a>
                </td>
            </tr>
        `;
    });

    studentTableBody.innerHTML = studentTableRows;
}

function updateStudentPagination(currentPage, lastPage) {
    previousButton.disabled = currentPage <= 1;
    nextButton.disabled = currentPage >= lastPage;
    pageLabel.textContent = `Page ${currentPage}`;
}

async function loadStudents(page = 1) {
    if (studentController) {
        studentController.abort();
    }
    studentController = new AbortController();

    const search = studentSearchInput ? studentSearchInput.value.trim() : '';
    const params = new URLSearchParams({
        page: String(page),
        search: search,
    });

    try {
        const response = await fetch(`/students/data?${params.toString()}`, {
            signal: studentController.signal,
            headers: {
                'Accept': 'application/json',
            },
        });

        if (!response.ok) {
            throw new Error(`HTTP error! Status: ${response.status}`);
        }

        const data = await response.json();

        currentStudentPage = data.current_page ?? 1;
        lastStudentPage = data.last_page ?? 1;

        renderStudents(data);
        updateStudentPagination(currentStudentPage, lastStudentPage);
    } catch (error) {
        if (error.name === "AbortError") {
            return;
        }
        console.error("Failed to load students:", error);
        studentTableBody.innerHTML = `
            <tr>
                <td colspan="5">Error loading students. Please try again.</td>
            </tr>
        `;
    }
}

document.addEventListener("DOMContentLoaded", function () {
    loadStudents(1);
});

nextButton.addEventListener("click", function () {
    if (currentStudentPage < lastStudentPage) {
        loadStudents(currentStudentPage + 1);
    }
});

previousButton.addEventListener("click", function () {
    if (currentStudentPage > 1) {
        loadStudents(currentStudentPage - 1);
    }
});

studentSearchInput.addEventListener("input", function () {
    clearTimeout(studentSearchTimeout);
    studentSearchTimeout = setTimeout(() => {
        loadStudents(1);
    }, 300);
});
</script>