@extends('layouts.app')

@section('title', 'Course List')

@section('content')

<!-- Page Heading -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

    <div>
        <h1 class="text-3xl font-bold text-gray-800">All Courses</h1>
        <p class="text-gray-500 mt-1">Manage your course records.</p>
    </div>

    <a href="{{ route('courses.create') }}"
       class="inline-block bg-blue-600 text-white px-5 py-2.5 rounded-lg hover:bg-blue-700 font-medium text-center transition">
        + Add New Course
    </a>

</div>

<!-- Search Box -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 mb-6">

    <label for="course-search"
           class="block text-sm font-medium text-gray-700 mb-2">
        Search Courses
    </label>

    <input
        type="search"
        id="course-search"
        placeholder="Search by course name..."
        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
    >

</div>

<!-- Courses Table -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

    <div class="overflow-x-auto">

        <table class="w-full text-sm text-left text-gray-600">

            <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                <tr>
                    <th class="px-5 py-4">ID</th>
                    <th class="px-5 py-4">Name</th>
                    <th class="px-5 py-4">Duration (Weeks)</th>
                    <th class="px-5 py-4">Fee</th>
                    <th class="px-5 py-4">Difficulty</th>
                    <th class="px-5 py-4">Status</th>
                    <th class="px-5 py-4">Actions</th>
                </tr>
            </thead>

            <tbody id="course-results" class="divide-y divide-gray-200">

                @forelse($courses as $course)
                    <tr class="hover:bg-gray-50">

                        <td class="px-5 py-4">{{ $course->id }}</td>

                        <td class="px-5 py-4 font-medium text-gray-800">
                            {{ $course->name }}
                        </td>

                        <td class="px-5 py-4">{{ $course->duration }}</td>

                        <td class="px-5 py-4">{{ $course->fee }}</td>

                        <td class="px-5 py-4">{{ $course->difficulty }}</td>

                        <td class="px-5 py-4">
                            @if($course->is_active)
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-medium">
                                    Active
                                </span>
                            @else
                                <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-medium">
                                    Inactive
                                </span>
                            @endif
                        </td>

                        <td class="px-5 py-4">
                            <div class="flex flex-wrap items-center gap-2">

                                <a href="{{ route('courses.show', $course->id) }}"
                                   class="text-blue-600 hover:text-blue-800 font-medium">
                                    View
                                </a>

                                <a href="{{ route('courses.edit', $course->id) }}"
                                   class="text-indigo-600 hover:text-indigo-800 font-medium">
                                    Edit
                                </a>

                                <x-delete-form :action="route('courses.destroy', $course->id)" />

                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-8 text-center text-gray-500">
                            No courses found.
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('course-search');
    const results = document.getElementById('course-results');

    let debounceTimer;
    let controller = null;

    const searchUrl = @json(route('courses.search'));
    const csrfToken = @json(csrf_token());

    const showMessage = (message) => {
        results.innerHTML = `
            <tr>
                <td colspan="7" class="px-5 py-8 text-center text-gray-500">
                    ${message}
                </td>
            </tr>
        `;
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
            <tr class="hover:bg-gray-50">

                <td class="px-5 py-4">${escapeHtml(course.id)}</td>

                <td class="px-5 py-4 font-medium text-gray-800">
                    ${escapeHtml(course.name)}
                </td>

                <td class="px-5 py-4">${escapeHtml(course.duration)}</td>

                <td class="px-5 py-4">${escapeHtml(course.fee)}</td>

                <td class="px-5 py-4">${escapeHtml(course.difficulty)}</td>

                <td class="px-5 py-4">
                    ${course.is_active
                        ? '<span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-medium">Active</span>'
                        : '<span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-medium">Inactive</span>'}
                </td>

                <td class="px-5 py-4">
                    <div class="flex flex-wrap items-center gap-2">

                        <a href="${showUrl.replace('__ID__', encodeURIComponent(course.id))}"
                           class="text-blue-600 hover:text-blue-800 font-medium">
                            View
                        </a>

                        <a href="${editUrl.replace('__ID__', encodeURIComponent(course.id))}"
                           class="text-indigo-600 hover:text-indigo-800 font-medium">
                            Edit
                        </a>

                        <form method="POST"
                            action="${deleteUrl.replace('__ID__', encodeURIComponent(course.id))}"
                            class="inline"
                            onsubmit="return confirm('Are you sure you want to delete this course?')">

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
