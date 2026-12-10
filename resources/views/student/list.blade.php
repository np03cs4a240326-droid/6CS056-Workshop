@extends('layouts.app')

@section('title', 'Student List')

@section('content')

<!-- Page Heading -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

    <div>
        <h1 class="text-3xl font-bold text-gray-800">All Students</h1>
        <p class="text-gray-500 mt-1">Manage your student records.</p>
    </div>

    <a href="{{ route('students.create') }}"
       class="inline-block bg-blue-600 text-white px-5 py-2.5 rounded-lg hover:bg-blue-700 font-medium text-center">
        + Add New Student
    </a>

</div>


<!-- Search Box -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 mb-6">

    <label for="student-search"
           class="block text-sm font-medium text-gray-700 mb-2">
        Search Students
    </label>

    <input
        type="search"
        id="student-search"
        placeholder="Search by name, email or phone..."
        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
    >

</div>


<!-- Students Table -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

    <div class="overflow-x-auto">

        <table class="w-full text-sm text-left text-gray-600">

            <thead class="bg-gray-100 text-gray-700 uppercase text-xs">

                <tr>
                    <th class="px-5 py-4">ID</th>
                    <th class="px-5 py-4">Name</th>
                    <th class="px-5 py-4">Email</th>
                    <th class="px-5 py-4">Phone</th>
                    <th class="px-5 py-4">Date of Birth</th>
                    <th class="px-5 py-4">Age</th>
                    <th class="px-5 py-4">Actions</th>
                </tr>

            </thead>

            <tbody id="student-table-body" class="divide-y divide-gray-200">

                <tr>
                    <td colspan="7" class="px-5 py-6 text-center text-gray-500">
                        Loading students...
                    </td>
                </tr>

            </tbody>

        </table>

    </div>


    <!-- Pagination -->
    <div class="flex flex-col sm:flex-row items-center justify-between gap-3 p-4 border-t border-gray-200">

        <button id="student-previous"
                type="button"
                disabled
                class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg disabled:opacity-50 hover:bg-gray-300">
            Previous
        </button>

        <span id="student-page" class="text-sm text-gray-600">
            Page 1
        </span>

        <button id="student-next"
                type="button"
                disabled
                class="px-4 py-2 bg-blue-600 text-white rounded-lg disabled:opacity-50 hover:bg-blue-700">
            Next
        </button>

    </div>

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
            tableBody.innerHTML = `
                <tr>
                    <td colspan="7" class="px-5 py-8 text-center text-gray-500">
                        No students found.
                    </td>
                </tr>
            `;
            return;
        }

        tableBody.innerHTML = students.map(function (student) {

            const dateOfBirth = student.date_of_birth
                ? escapeHtml(student.date_of_birth.substring(0, 10))
                : 'Not provided';

            const age = student.age ?? 'N/A';

            return `
                <tr class="hover:bg-gray-50">

                    <td class="px-5 py-4">
                        ${escapeHtml(student.id)}
                    </td>

                    <td class="px-5 py-4 font-medium text-gray-800">
                        ${escapeHtml(student.name)}
                    </td>

                    <td class="px-5 py-4">
                        ${escapeHtml(student.email)}
                    </td>

                    <td class="px-5 py-4">
                        ${escapeHtml(student.phone)}
                    </td>

                    <td class="px-5 py-4">
                        ${dateOfBirth}
                    </td>

                    <td class="px-5 py-4">
                        ${escapeHtml(age)}
                    </td>

                    <td class="px-5 py-4">

                        <div class="flex flex-wrap items-center gap-2">

                            <a href="${showUrl.replace('__ID__', encodeURIComponent(student.id))}"
                               class="text-blue-600 hover:text-blue-800 font-medium">
                                View
                            </a>

                            <a href="${editUrl.replace('__ID__', encodeURIComponent(student.id))}"
                               class="text-indigo-600 hover:text-indigo-800 font-medium">
                                Edit
                            </a>

                            <form method="POST"
                                action="${deleteUrl.replace('__ID__', encodeURIComponent(student.id))}"
                                class="inline"
                                onsubmit="return confirm('Are you sure you want to delete this student?')">

                                <input type="hidden" name="_token" value="${csrfToken}">
                                <input type="hidden" name="_method" value="DELETE">

                                <button type="submit"
                                    class="text-red-600 hover:text-red-800 font-medium">
                                    Delete
                                </button>

                            </form>

                        </div>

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

            tableBody.innerHTML = `
                <tr>
                    <td colspan="7" class="px-5 py-8 text-center text-red-500">
                        Something went wrong. Please try again.
                    </td>
                </tr>
            `;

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
