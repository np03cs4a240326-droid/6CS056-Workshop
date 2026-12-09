@extends('layouts.app')

@section('title', 'Course List')

@section('content')

<a href="{{ route('courses.create') }}">Add New Course</a>

<h2>All Courses</h2>

<div class="form-group">
    <label for="course-search">Search Courses</label>
    <input
        type="search"
        id="course-search"
        placeholder="Search by course name..."
    >
</div>

<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Duration (Weeks)</th>
            <th>Fee</th>
            <th>Difficulty</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody id="course-results">
        @forelse($courses as $course)
            <tr>
                <td>{{ $course->id }}</td>
                <td>{{ $course->name }}</td>
                <td>{{ $course->duration }}</td>
                <td>{{ $course->fee }}</td>
                <td>{{ $course->difficulty }}</td>
                <td>{{ $course->is_active ? 'Active' : 'Inactive' }}</td>
                <td>
                    <a href="{{ route('courses.show', $course->id) }}">View</a>
                    <a href="{{ route('courses.edit', $course->id) }}">Edit</a>
                    <x-delete-form :action="route('courses.destroy', $course->id)" />
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7">No courses found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('course-search');
    const results = document.getElementById('course-results');

    let debounceTimer;
    let controller = null;

    const searchUrl = @json(route('courses.search'));
    const csrfToken = @json(csrf_token());

    const showMessage = (message) => {
        results.innerHTML = `<tr><td colspan="7">${message}</td></tr>`;
    };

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

    function buildTableRow(course) {
        const showUrl = @json(route('courses.show', ['course' => '__ID__']));
        const editUrl = @json(route('courses.edit', ['course' => '__ID__']));
        const deleteUrl = @json(route('courses.destroy', ['course' => '__ID__']));

        return `
            <tr>
                <td>${escapeHtml(course.id)}</td>
                <td>${escapeHtml(course.name)}</td>
                <td>${escapeHtml(course.duration)}</td>
                <td>${escapeHtml(course.fee)}</td>
                <td>${escapeHtml(course.difficulty)}</td>
                <td>${course.is_active ? 'Active' : 'Inactive'}</td>
                <td>
                    <a href="${showUrl.replace('__ID__', course.id)}">View</a>
                    <a href="${editUrl.replace('__ID__', course.id)}">Edit</a>

                    <form method="POST"
                        action="${deleteUrl.replace('__ID__', course.id)}"
                        style="display:inline;"
                        onsubmit="return confirm('Are you sure you want to delete this course?')">

                        <input type="hidden" name="_token" value="${csrfToken}">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        `;
    }

    async function searchCourses() {
        const search = searchInput.value.trim();

        if (controller) {
            controller.abort();
        }

        controller = new AbortController();

        const params = new URLSearchParams({ search: search });

        try {
            const response = await fetch(`${searchUrl}?${params}`, {
                headers: {
                    'Accept': 'application/json'
                },
                signal: controller.signal
            });

            if (!response.ok) {
                throw new Error('Could not load courses.');
            }

            const courses = await response.json();

            if (courses.length === 0) {
                showMessage('No courses found.');
                return;
            }

            results.innerHTML = courses.map(buildTableRow).join('');

        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            showMessage('Something went wrong. Please try again.');
            console.error(error);
        }
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(debounceTimer);

        debounceTimer = setTimeout(function () {
            searchCourses();
        }, 300);
    });
});
</script>

@endsection
