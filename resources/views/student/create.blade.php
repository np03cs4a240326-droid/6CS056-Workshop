
@extends('layouts.app')

@section('title', 'Add New Student')

@section('content')

<h2>Add New Student</h2>

<form action="{{ route('students.store') }}" method="POST">

    @csrf

    @include('student.partials.form')

    <button type="submit">Save Student</button>

</form>

<br>

<a href="{{ route('students.index') }}">Back to Students</a>

@endsection
