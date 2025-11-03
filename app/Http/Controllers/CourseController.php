<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Major;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $query = Course::with(['major', 'teacher']); // eager load

        if ($request->filled('q')) {
            $query->search($request->string('q'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('major_id')) {
            $query->byMajor($request->integer('major_id'));
        }

        $courses = $query->orderBy('name')->paginate(10)->withQueryString();
        $majors  = Major::orderBy('name')->get(); // dùng cho bộ lọc

        return view('courses.index', compact('courses', 'majors'));
    }

    public function create(): View
    {
        $majors = Major::orderBy('name')->get();
        return view('courses.create', compact('majors'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'code'        => 'required|string|max:20|unique:courses,code',
            'description' => 'nullable|string|max:2000',
            'credits'     => 'required|integer|min:1|max:10',
            'status'      => 'nullable|in:active,inactive',
            'major_id'    => 'nullable|exists:majors,id',   // <-- thêm
            // 'teacher_id'   => 'nullable|exists:teachers,id', // nếu muốn set luôn GV
        ]);

        Course::create($validated);

        return redirect()->route('courses.index')->with('success', 'Course created successfully');
    }

    public function edit(Course $course): View
    {
        $majors = Major::orderBy('name')->get();
        return view('courses.edit', compact('course', 'majors'));
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'code'        => 'required|string|max:20|unique:courses,code,' . $course->id,
            'description' => 'nullable|string|max:2000',
            'credits'     => 'required|integer|min:1|max:10',
            'status'      => 'nullable|in:active,inactive',
            'major_id'    => 'nullable|exists:majors,id',   // <-- thêm
            // 'teacher_id'   => 'nullable|exists:teachers,id',
        ]);

        $course->update($validated);

        return redirect()->route('courses.index')->with('success', 'Course updated successfully');
    }

    public function show(Course $course): View
    {
        $course->load(['major', 'teacher']);
        return view('courses.show', compact('course'));
    }

    public function destroy(Course $course): RedirectResponse
    {
        $course->delete();
        return redirect()->route('courses.index')->with('success', 'Course deleted successfully');
    }
}
