
@extends('layouts.app')

@section('title', 'Course List')

@section('content')

<a href="{{ route('courses.create') }}">Add New Course</a>

<h2>All Courses</h2>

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

    <tbody>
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

@endsection
