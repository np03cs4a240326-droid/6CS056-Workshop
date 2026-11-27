
@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')

<h2>Edit Student</h2>

<form action="{{ route('students.update', $student->id) }}" method="POST">

    @csrf
    @method('PUT')

    @include('student.partials.form')

    <button type="submit">Update Student</button>

</form>

<br>

<a href="{{ route('students.index') }}">Back to Students</a>

@endsection
