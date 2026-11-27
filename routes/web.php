
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;

Route::get('/', function () {
    return redirect()->route('students.index');
});

// Student Routes
Route::get('/students', [StudentController::class, 'index'])
    ->name('students.index');

Route::get('/students/create', [StudentController::class, 'create'])
    ->name('students.create');

Route::post('/students', [StudentController::class, 'store'])
    ->name('students.store');

Route::get('/students/{student}', [StudentController::class, 'show'])
    ->name('students.show');
    // Edit student
Route::get('/students/{student}/edit', [StudentController::class, 'edit'])
    ->name('students.edit');

// Update student
Route::put('/students/{student}', [StudentController::class, 'update'])
    ->name('students.update');

    // Delete student
Route::delete('/students/{student}', [StudentController::class, 'destroy'])
    ->name('students.destroy');

// Course Routes
Route::get('/courses', [CourseController::class, 'index'])
    ->name('courses.index');

Route::get('/courses/create', [CourseController::class, 'create'])
    ->name('courses.create');

Route::post('/courses', [CourseController::class, 'store'])
    ->name('courses.store');

Route::get('/courses/{course}', [CourseController::class, 'show'])
    ->name('courses.show');

Route::get('/courses/{course}/edit', [CourseController::class, 'edit'])
    ->name('courses.edit');

Route::put('/courses/{course}', [CourseController::class, 'update'])
    ->name('courses.update');

Route::delete('/courses/{course}', [CourseController::class, 'destroy'])
    ->name('courses.destroy');
