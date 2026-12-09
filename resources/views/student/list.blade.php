
@extends('layouts.app')

@section('title', 'Student List')

@section('content')

<a href="{{ route('students.create') }}">Add New Student</a>

<h2>All Students</h2>

<div class="form-group">
    <label for="student-search">Search Students</label>
    <input
        type="search"
        id="student-search"
        placeholder="Search by name, email or phone..."
    >
</div>

<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Date of Birth</th>
            <th>Age</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody id="student-table-body">
        <tr>
            <td colspan="7">Loading students...</td>
        </tr>
    </tbody>
</table>

<div style="margin-top: 15px;">
    <button id="student-previous" type="button" disabled>
        Previous
    </button>

    <span id="student-page">Page 1</span>

    <button id="student-next" type="button" disabled>
        Next
    </button>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('student-search');
    const tableBody = document.getElementById('student-table-body');
    const previousButton = document.getElementById('student-previous');
    const nextButton = document.getElementById('student-next');
    const pageDisplay = document.getElementById('student-page');

    let currentStudentPage = 1;
    let lastStudentPage = 1;
    let studentController = null;
    let debounceTimer = null;

    const dataUrl = @json(route('students.data'));
    const showUrl = @json(route('students.show', ['student' => '__ID__']));
    const editUrl = @json(route('students.edit', ['student' => '__ID__']));
    const deleteUrl = @json(route('students.destroy', ['student' => '__ID__']));
    const csrfToken = @json(csrf_token());

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    }

    function renderStudents(students) {

        if (students.length === 0) {
            tableBody.innerHTML =
                '<tr><td colspan="7">No students found.</td></tr>';
            return;
        }

        tableBody.innerHTML = students.map(function (student) {

            const dateOfBirth = student.date_of_birth
                ? escapeHtml(student.date_of_birth.substring(0, 10))
                : 'Not provided';

            const age = student.age ?? 'N/A';

            return `
                <tr>
                    <td>${escapeHtml(student.id)}</td>
                    <td>${escapeHtml(student.name)}</td>
                    <td>${escapeHtml(student.email)}</td>
                    <td>${escapeHtml(student.phone)}</td>
                    <td>${dateOfBirth}</td>
                    <td>${escapeHtml(age)}</td>

                    <td>
                        <a href="${showUrl.replace('__ID__', encodeURIComponent(student.id))}">
                            View
                        </a>

                        <a href="${editUrl.replace('__ID__', encodeURIComponent(student.id))}">
                            Edit
                        </a>

                        <form method="POST"
                            action="${deleteUrl.replace('__ID__', encodeURIComponent(student.id))}"
                            style="display:inline;"
                            onsubmit="return confirm('Are you sure you want to delete this student?')">

                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="_method" value="DELETE">

                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }).join('');
    }

    function updateStudentPagination() {

        pageDisplay.textContent =
            `Page ${currentStudentPage} of ${lastStudentPage}`;

        previousButton.disabled = currentStudentPage <= 1;
        nextButton.disabled = currentStudentPage >= lastStudentPage;
    }

    async function loadStudents(page = 1) {

        if (studentController) {
            studentController.abort();
        }

        studentController = new AbortController();

        const params = new URLSearchParams({
            search: searchInput.value.trim(),
            page: page
        });

        try {

            const response = await fetch(`${dataUrl}?${params}`, {
                headers: {
                    'Accept': 'application/json'
                },
                signal: studentController.signal
            });

            if (!response.ok) {
                throw new Error('Could not load students.');
            }

            const data = await response.json();

            currentStudentPage = data.current_page;
            lastStudentPage = data.last_page;

            renderStudents(data.students);
            updateStudentPagination();

        } catch (error) {

            if (error.name === 'AbortError') {
                return;
            }

            tableBody.innerHTML =
                '<tr><td colspan="7">Something went wrong. Please try again.</td></tr>';

            console.error(error);
        }
    }

    // Next page
    nextButton.addEventListener('click', function () {

        if (currentStudentPage < lastStudentPage) {
            loadStudents(currentStudentPage + 1);
        }
    });

    // Previous page
    previousButton.addEventListener('click', function () {

        if (currentStudentPage > 1) {
            loadStudents(currentStudentPage - 1);
        }
    });

    // Search with debounce
    searchInput.addEventListener('input', function () {

        clearTimeout(debounceTimer);

        debounceTimer = setTimeout(function () {
            loadStudents(1);
        }, 300);
    });

    // Load first page
    loadStudents(1);

});

</script>

@endsection
