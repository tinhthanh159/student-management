<?php

namespace App\Http\Controllers;

use App\Models\CourseClass;
use App\Models\Course;
use App\Models\Teacher;
use App\Models\ClassModel;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class CourseClassController extends Controller
{
    public function index(Request $request): View
    {
        $query = CourseClass::with(['course', 'teacher'])
            ->withCount('enrollments');

        if ($request->filled('q'))        $query->search($request->string('q'));
        if ($request->filled('status'))   $query->byStatus($request->string('status'));
        if ($request->filled('course_id')) $query->where('course_id', (int)$request->course_id);

        $courseClasses = $query->orderBy('academic_year', 'desc')
            ->orderBy('semester')
            ->paginate(10)->withQueryString();

        $courses  = Course::orderBy('name')->get();

        // view: resources/views/course_classes/index.blade.php
        return view('courses_classes.index', compact('courseClasses', 'courses'));
    }

    public function students(CourseClass $course_class): View
    {
        $enrollments = $course_class->enrollments()
            ->with('student')
            ->latest('enrolled_at')
            ->paginate(20)
            ->withQueryString();

        // view: resources/views/course_classes/enrollments.blade.php
        return view('courses_classes.enrollments', [
            'courseClass'  => $course_class->load(['course', 'teacher']),
            'enrollments'  => $enrollments,
        ]);
    }

    public function create(): View
    {
        $courses  = Course::orderBy('name')->get();
        $teachers = Teacher::orderBy('name')->get();

        // view: resources/views/course_classes/create.blade.php
        return view('courses_classes.create', compact('courses', 'teachers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'course_id'     => 'required|exists:courses,id',
            'teacher_id'    => 'nullable|exists:teachers,id',
            'section_code' => 'required|string|max:50|unique:course_classes,section_code',
            'section_name'  => 'nullable|string|max:255',
            'semester'      => 'required|string|max:10',
            'academic_year' => 'required|string|max:15',
            'schedule'      => 'nullable|string|max:255',
            'max_students'  => 'required|integer|min:1|max:500',
            'status'        => 'required|in:active,inactive',
        ]);

        CourseClass::create($validated);
        return redirect()->route('courses_classes.index')->with('success', 'Tạo lớp học phần thành công!');
    }

    public function edit(CourseClass $course_class): View
    {
        $courses  = Course::orderBy('name')->get();
        $teachers = Teacher::orderBy('name')->get();
        

        // view: resources/views/course_classes/edit.blade.php
        return view('courses_classes.edit', [
            'courseClass' => $course_class,
            'courses'     => $courses,
            'teachers'    => $teachers,
        ]);
    }

    public function update(Request $request, CourseClass $course_class): RedirectResponse
    {
        $validated = $request->validate([
            'course_id'     => 'required|exists:courses,id',
            'teacher_id'    => 'nullable|exists:teachers,id',
            'section_code' => 'required|string|max:50|unique:course_classes,section_code,' . $course_class->id,
            'section_name'  => 'nullable|string|max:255',
            'semester'      => 'required|string|max:10',
            'academic_year' => 'required|string|max:15',
            'schedule'      => 'nullable|string|max:255',
            'max_students'  => 'required|integer|min:1|max:500',
            'status'        => 'required|in:active,inactive',
        ]);

        $course_class->update($validated);
        return redirect()->route('courses_classes.index')->with('success', 'Cập nhật lớp học phần thành công!');
    }

    public function destroy(CourseClass $course_class): RedirectResponse
    {
        $course_class->delete();
        return redirect()->route('courses_classes.index')->with('success', 'Đã xóa lớp học phần.');
    }
}
