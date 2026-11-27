
@extends('layouts.app')

@section('title', 'Add Course')

@section('content')

<h2>Add New Course</h2>

<form action="{{ route('courses.store') }}" method="POST">
    @csrf

    @include('course.partials.form')

    <button type="submit">Save Course</button>
</form>

<br>

<a href="{{ route('courses.index') }}">Back to Courses</a>

@endsection
