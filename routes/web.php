<?php

use App\Models\Student;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// ---------- STUDENT ROUTES ----------
Route::get('/students', function () {
    $students = Student::all();
    return view('student.list', ['students' => $students]);
})->name('students.index');

Route::get('/students/create', function () {
    return view('student.create');
})->name('students.create');

Route::post('/students', function (Request $request) {
    $validated = $request->validate([
        'name'          => 'required|string|max:255',
        'email'         => 'required|email|max:255|unique:students,email',
        'phone'         => 'required|string|max:20',
        'address'       => 'nullable|string|max:500',
        'date_of_birth' => 'nullable|date',
    ]);
    $student = Student::create($validated);
    return redirect()->route('students.index')->with('success', "Student {$student->name} created successfully!");
})->name('students.store');

Route::get('/students/{student}', function (Student $student) {
    return view('student.detail', ['student' => $student]);
})->name('students.show');

Route::get('/students/{student}/edit', function (Student $student) {
    return view('student.edit', ['student' => $student]);
})->name('students.edit');

Route::put('/students/{student}', function (Request $request, Student $student) {
    $validated = $request->validate([
        'name'          => 'required|string|max:255',
        'email'         => 'required|email|max:255|unique:students,email,' . $student->id,
        'phone'         => 'required|string|max:20',
        'address'       => 'nullable|string|max:500',
        'date_of_birth' => 'nullable|date',
    ]);
    $student->update($validated);
    return redirect()->route('students.index')->with('success', "Student {$student->name} updated successfully!");
})->name('students.update');

Route::delete('/students/{student}', function (Student $student) {
    $name = $student->name;
    $student->delete();
    return redirect()->route('students.index')->with('success', "Student {$name} deleted successfully!");
})->name('students.destroy');

// ---------- COURSE ROUTES ----------
Route::get('/courses', function () {
    $courses = Course::all();
    return view('course.list', ['courses' => $courses]);
})->name('courses.index');

Route::get('/courses/create', function () {
    return view('course.create');
})->name('courses.create');

Route::post('/courses', function (Request $request) {
    $validated = $request->validate([
        'name'        => 'required|string|max:255',
        'description' => 'nullable|string|max:1000',
        'duration'    => 'required|integer|min:1',
        'fee'         => 'required|numeric|min:0',
        'difficulty'  => 'required|in:Easy,Medium,Hard',
        'is_active'   => 'boolean',
    ]);
    $validated['is_active'] = $request->boolean('is_active');
    $course = Course::create($validated);
    return redirect()->route('courses.index')->with('success', "Course {$course->name} created successfully!");
})->name('courses.store');

Route::get('/courses/{course}', function (Course $course) {
    return view('course.detail', ['course' => $course]);
})->name('courses.show');

Route::get('/courses/{course}/edit', function (Course $course) {
    return view('course.edit', ['course' => $course]);
})->name('courses.edit');

Route::put('/courses/{course}', function (Request $request, Course $course) {
    $validated = $request->validate([
        'name'        => 'required|string|max:255',
        'description' => 'nullable|string|max:1000',
        'duration'    => 'required|integer|min:1',
        'fee'         => 'required|numeric|min:0',
        'difficulty'  => 'required|in:Easy,Medium,Hard',
        'is_active'   => 'boolean',
    ]);
    $validated['is_active'] = $request->boolean('is_active');
    $course->update($validated);
    return redirect()->route('courses.index')->with('success', "Course {$course->name} updated successfully!");
})->name('courses.update');

Route::delete('/courses/{course}', function (Course $course) {
    $name = $course->name;
    $course->delete();
    return redirect()->route('courses.index')->with('success', "Course {$name} deleted successfully!");
})->name('courses.destroy');

// ---------- HOMEPAGE REDIRECT ----------
Route::get('/', function () {
    return redirect('/students');
});