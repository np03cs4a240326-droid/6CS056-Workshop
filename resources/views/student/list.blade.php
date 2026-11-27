
@extends('layouts.app')

@section('title', 'Student List')

@section('content')

<a href="{{ route('students.create') }}">Add New Student</a>

<h2>All Students</h2>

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

    <tbody>
        @forelse($students as $student)
            <tr>
                <td>{{ $student->id }}</td>
                <td>{{ $student->name }}</td>
                <td>{{ $student->email }}</td>
                <td>{{ $student->phone }}</td>
                <td>{{ $student->date_of_birth?->format('d M Y') ?? 'Not provided' }}</td>
                <td>{{ $student->age ?? 'N/A' }}</td>

                <td>
                    <a href="{{ route('students.show', $student->id) }}">View</a>

                    <a href="{{ route('students.edit', $student->id) }}">Edit</a>
<x-delete-form :action="route('students.destroy', $student->id)" />
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7">No students found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection
