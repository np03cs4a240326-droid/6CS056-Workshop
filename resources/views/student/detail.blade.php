
@extends('layouts.app')

@section('title', 'Student Details')

@section('content')

<h2>Student Details</h2>

<p><strong>ID:</strong> {{ $student->id }}</p>

<p><strong>Name:</strong> {{ $student->name }}</p>

<p><strong>Email:</strong> {{ $student->email }}</p>

<p><strong>Phone:</strong> {{ $student->phone }}</p>

<p><strong>Address:</strong> {{ $student->address }}</p>

<p>
    <strong>Date of Birth:</strong>
    {{ $student->date_of_birth?->format('d M Y') ?? 'Not provided' }}
</p>

<p>
    <strong>Age:</strong>
    {{ $student->age ?? 'Not available' }}
</p>

<br>

<a href="{{ route('students.edit', $student->id) }}">
    Edit Student
</a>

<br><br>

<a href="{{ route('students.index') }}">
    Back to Students
</a>

@endsection
