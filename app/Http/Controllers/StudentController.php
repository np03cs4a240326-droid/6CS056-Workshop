<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    // Display the student page
    public function index()
    {
        return view('student.list');
    }

    // Return student data with search and pagination
    public function data(Request $request)
    {
        $search = $request->query('search', '');
        $page = max(1, (int) $request->query('page', 1));

        $perPage = 10;

        $query = Student::query();

        // Search students by name, email or phone
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%')
                  ->orWhere('phone', 'like', '%' . $search . '%');
            });
        }

        $total = $query->count();

        $lastPage = max(1, (int) ceil($total / $perPage));

        $students = $query
            ->orderBy('id')
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
           ->get(['id', 'name', 'email', 'phone', 'date_of_birth']);

           $students->each->append('age');

        return response()->json([
            'students' => $students,
            'current_page' => $page,
            'last_page' => $lastPage,
        ]);
    }

    // Show create student form
    public function create()
    {
        return view('student.create');
    }

    // Show individual student details
    public function show(Student $student)
    {
        return view('student.detail', compact('student'));
    }

    // Store new student
    public function store(Request $request)
    {
        $student = Student::create(
            $request->validate($this->rules())
        );

        return redirect()
            ->route('students.index')
            ->with('success', "Student {$student->name} created successfully!");
    }

    // Show edit student form
    public function edit(Student $student)
    {
        return view('student.edit', compact('student'));
    }

    // Update student information
    public function update(Request $request, Student $student)
    {
        $student->update(
            $request->validate($this->rules($student))
        );

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student updated successfully!');
    }

    // Delete student
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully.');
    }

    // Validation rules
    private function rules(?Student $student = null): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students')->ignore($student?->id),
            ],
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
        ];
    }
}
