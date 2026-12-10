@extends('layouts.app')

@section('title', 'Student Details')

@section('content')

<div class="max-w-3xl mx-auto bg-white p-6 sm:p-8 rounded-xl shadow-md">

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">
            Student Details
        </h2>
        <p class="text-gray-500 mt-1">
            View complete student information.
        </p>
    </div>

    <div class="divide-y divide-gray-200">

        <div class="py-4">
            <p class="text-sm text-gray-500">Student ID</p>
            <p class="font-medium text-gray-800">{{ $student->id }}</p>
        </div>

        <div class="py-4">
            <p class="text-sm text-gray-500">Name</p>
            <p class="font-medium text-gray-800">{{ $student->name }}</p>
        </div>

        <div class="py-4">
            <p class="text-sm text-gray-500">Email</p>
            <p class="font-medium text-gray-800">{{ $student->email }}</p>
        </div>

        <div class="py-4">
            <p class="text-sm text-gray-500">Phone</p>
            <p class="font-medium text-gray-800">{{ $student->phone }}</p>
        </div>

        <div class="py-4">
            <p class="text-sm text-gray-500">Address</p>
            <p class="font-medium text-gray-800">{{ $student->address }}</p>
        </div>

        <div class="py-4">
            <p class="text-sm text-gray-500">Date of Birth</p>
            <p class="font-medium text-gray-800">
                {{ $student->date_of_birth?->format('d M Y') ?? 'Not provided' }}
            </p>
        </div>

        <div class="py-4">
            <p class="text-sm text-gray-500">Age</p>
            <p class="font-medium text-gray-800">
                {{ $student->age ?? 'Not available' }}
            </p>
        </div>

    </div>

    <div class="flex flex-wrap gap-3 mt-6">

        <a href="{{ route('students.edit', $student->id) }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg font-medium transition">
            Edit Student
        </a>

        <a href="{{ route('students.index') }}"
           class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-5 py-2 rounded-lg font-medium transition">
            Back to Students
        </a>

    </div>

</div>

@endsection
