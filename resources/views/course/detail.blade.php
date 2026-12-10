@extends('layouts.app')

@section('title', 'Course Details')

@section('content')

<div class="max-w-3xl mx-auto bg-white p-6 sm:p-8 rounded-xl shadow-md">

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">
            Course Details
        </h2>

        <p class="text-gray-500 mt-1">
            View complete course information.
        </p>
    </div>

    <div class="divide-y divide-gray-200">

        <div class="py-4">
            <p class="text-sm text-gray-500">Course ID</p>
            <p class="font-medium text-gray-800">{{ $course->id }}</p>
        </div>

        <div class="py-4">
            <p class="text-sm text-gray-500">Course Name</p>
            <p class="font-medium text-gray-800">{{ $course->name }}</p>
        </div>

        <div class="py-4">
            <p class="text-sm text-gray-500">Description</p>
            <p class="font-medium text-gray-800">{{ $course->description }}</p>
        </div>

        <div class="py-4">
            <p class="text-sm text-gray-500">Duration</p>
            <p class="font-medium text-gray-800">{{ $course->duration }} weeks</p>
        </div>

        <div class="py-4">
            <p class="text-sm text-gray-500">Fee</p>
            <p class="font-medium text-gray-800">{{ $course->fee }}</p>
        </div>

        <div class="py-4">
            <p class="text-sm text-gray-500">Difficulty</p>
            <p class="font-medium text-gray-800">{{ $course->difficulty }}</p>
        </div>

        <div class="py-4">
            <p class="text-sm text-gray-500">Status</p>

            @if($course->is_active)
                <span class="inline-block bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-medium">
                    Active
                </span>
            @else
                <span class="inline-block bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-medium">
                    Inactive
                </span>
            @endif
        </div>

    </div>

    <div class="flex flex-wrap gap-3 mt-6">

        <a href="{{ route('courses.edit', $course->id) }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg font-medium transition">
            Edit Course
        </a>

        <a href="{{ route('courses.index') }}"
           class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-5 py-2 rounded-lg font-medium transition">
            Back to Courses
        </a>

    </div>

</div>

@endsection
