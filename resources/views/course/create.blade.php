<!DOCTYPE html>
<html>
<head>
    <title>Add Course</title>
</head>
<body>

    <h1>Add New Course</h1>

    <form action="{{ route('courses.store') }}" method="POST">
        @csrf

        <label>Course Name:</label>
        <input type="text" name="name" value="{{ old('name') }}">
        @error('name') <p style="color:red">{{ $message }}</p> @enderror
        <br><br>

        <label>Description:</label>
        <textarea name="description">{{ old('description') }}</textarea>
        @error('description') <p style="color:red">{{ $message }}</p> @enderror
        <br><br>

        <label>Duration (Weeks):</label>
        <input type="number" name="duration" value="{{ old('duration') }}">
        @error('duration') <p style="color:red">{{ $message }}</p> @enderror
        <br><br>

        <label>Fee:</label>
        <input type="number" step="0.01" name="fee" value="{{ old('fee') }}">
        @error('fee') <p style="color:red">{{ $message }}</p> @enderror
        <br><br>

        <label>Difficulty:</label>
        <select name="difficulty">
            <option value="">Select Difficulty</option>
            <option value="Easy">Easy</option>
            <option value="Medium">Medium</option>
            <option value="Hard">Hard</option>
        </select>
        @error('difficulty') <p style="color:red">{{ $message }}</p> @enderror
        <br><br>

        <label>Status:</label>
        <select name="is_active">
            <option value="1">Active</option>
            <option value="0">Inactive</option>
        </select>
        @error('is_active') <p style="color:red">{{ $message }}</p> @enderror
        <br><br>

        <button type="submit">Save Course</button>
    </form>

    <br>
    <a href="{{ route('courses.index') }}">Back to Courses</a>

</body>
</html>
