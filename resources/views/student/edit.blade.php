@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')

<div class="max-w-3xl mx-auto bg-white p-6 sm:p-8 rounded-xl shadow-md">

    <h2 class="text-2xl font-bold text-gray-800 mb-6">
        Edit Student
    </h2>

    <form action="{{ route('students.update', $student->id) }}" method="POST">

        @csrf
        @method('PUT')

        @include('student.partials.form')

        <div class="flex flex-wrap items-center gap-3 mt-6">

            <button
                type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-2 rounded-lg transition"
            >
                Update Student
            </button>

            <a
                href="{{ route('students.index') }}"
                class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium px-5 py-2 rounded-lg transition"
            >
                Back to Students
            </a>

        </div>

    </form>

</div>

@endsection
