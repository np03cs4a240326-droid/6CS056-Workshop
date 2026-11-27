<!DOCTYPE html>
<html>
<head>
    <title>Edit Course</title>
</head>
<body>

    <h1>Edit Course</h1>

    <form action="{{ route('courses.update', $course->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Course Name:</label>
        <input type="text" name="name" value="{{ old('name', $course->name) }}">
        @error('name') <p style="color:red">{{ $message }}</p> @enderror
        <br><br>

        <label>Description:</label>
        <textarea name="description">{{ old('description', $course->description) }}</textarea>
        @error('description') <p style="color:red">{{ $message }}</p> @enderror
        <br><br>

        <label>Duration (Weeks):</label>
        <input type="number" name="duration" value="{{ old('duration', $course->duration) }}">
        @error('duration') <p style="color:red">{{ $message }}</p> @enderror
        <br><br>

        <label>Fee:</label>
        <input type="number" step="0.01" name="fee" value="{{ old('fee', $course->fee) }}">
        @error('fee') <p style="color:red">{{ $message }}</p> @enderror
        <br><br>

        <label>Difficulty:</label>
        <select name="difficulty">
            <option value="Easy" {{ old('difficulty', $course->difficulty) == 'Easy' ? 'selected' : '' }}>Easy</option>
            <option value="Medium" {{ old('difficulty', $course->difficulty) == 'Medium' ? 'selected' : '' }}>Medium</option>
            <option value="Hard" {{ old('difficulty', $course->difficulty) == 'Hard' ? 'selected' : '' }}>Hard</option>
        </select>
        @error('difficulty') <p style="color:red">{{ $message }}</p> @enderror
        <br><br>

        <label>Status:</label>
        <select name="is_active">
            <option value="1" {{ old('is_active', $course->is_active) == 1 ? 'selected' : '' }}>Active</option>
            <option value="0" {{ old('is_active', $course->is_active) == 0 ? 'selected' : '' }}>Inactive</option>
        </select>
        @error('is_active') <p style="color:red">{{ $message }}</p> @enderror
        <br><br>

        <button type="submit">Update Course</button>
    </form>

    <br>
    <a href="{{ route('courses.index') }}">Back to Courses</a>

</body>
</html>
