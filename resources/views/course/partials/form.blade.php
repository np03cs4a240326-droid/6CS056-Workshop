<x-form-input
    name="name"
    label="Course Name"
    :value="$course->name ?? ''"
/>

<x-form-textarea
    name="description"
    label="Description"
    :value="$course->description ?? ''"
/>

<x-form-input
    name="duration"
    label="Duration (weeks)"
    type="number"
    :value="$course->duration ?? ''"
/>

<x-form-input
    name="fee"
    label="Fee"
    type="number"
    :value="$course->fee ?? ''"
/>

<div>
    <label for="difficulty">Difficulty</label>
    <select name="difficulty" id="difficulty">
        <option value="Easy" {{ old('difficulty', $course->difficulty ?? '') == 'Easy' ? 'selected' : '' }}>Easy</option>
        <option value="Medium" {{ old('difficulty', $course->difficulty ?? '') == 'Medium' ? 'selected' : '' }}>Medium</option>
        <option value="Hard" {{ old('difficulty', $course->difficulty ?? '') == 'Hard' ? 'selected' : '' }}>Hard</option>
    </select>

    @error('difficulty')
        <p style="color: red;">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="is_active">Status</label>
    <select name="is_active" id="is_active">
        <option value="1" {{ old('is_active', $course->is_active ?? 1) == 1 ? 'selected' : '' }}>Active</option>
        <option value="0" {{ old('is_active', $course->is_active ?? 1) == 0 ? 'selected' : '' }}>Inactive</option>
    </select>

    @error('is_active')
        <p style="color: red;">{{ $message }}</p>
    @enderror
</div>