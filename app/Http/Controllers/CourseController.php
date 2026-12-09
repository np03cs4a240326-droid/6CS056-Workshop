<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    // Display courses
    public function index(Request $request)
    {
        if ($request->user()->role === 'admin') {
            $courses = Course::all();
        } else {
            $courses = $request->user()->courses;
        }

        return view('course.list', compact('courses'));
    }

    // Show create form
    public function create()
    {
        return view('course.create');
    }

    // Store new course under logged-in user
    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        $request->user()->courses()->create($validated);

        return redirect()->route('courses.index')
            ->with('success', 'Course added successfully!');
    }

    // Display one course
    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', compact('course'));
    }

    // Show edit form
    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', compact('course'));
    }

    // Update course
    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $validated = $request->validate($this->rules());

        $course->update($validated);

        return redirect()->route('courses.index')
            ->with('success', 'Course updated successfully!');
    }

    // Delete course
    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }
    // Search courses
public function search(Request $request)
{
    $search = $request->query('search', '');

    $query = Course::query();

    // Admin can search all courses
    // Normal users can search only their own courses
    if ($request->user()->role !== 'admin') {
        $query->where('user_id', $request->user()->id);
    }

    $courses = $query
        ->where('name', 'like', '%' . $search . '%')
       ->get(['id', 'name', 'duration', 'fee', 'difficulty', 'is_active']);

    return response()->json($courses);
}
    // Validation rules
    private function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
            'difficulty' => 'required|in:Easy,Medium,Hard',
            'is_active' => 'required|boolean',
        ];
    }
}