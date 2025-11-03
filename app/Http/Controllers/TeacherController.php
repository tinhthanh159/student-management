<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Department;
use App\Models\ClassModel;

class TeacherController extends Controller
{
    public function index(Request $request): View
    {
        $teachers = Teacher::with(['department', 'classRoom'])
            ->when($request->filled('q'), fn($q) => $q->search($request->string('q')))
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('department_id'), fn($q) => $q->where('department_id', $request->integer('department_id')))
            ->when($request->filled('class_id'), fn($q) => $q->where('class_id', $request->integer('class_id')))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $departments = Department::orderBy('name')->get();
        $classes     = ClassModel::orderBy('name')->get();

        return view('teachers.index', compact('teachers', 'departments', 'classes'));
    }

    public function create(): View
    {
        $departments = Department::orderBy('name')->get();
        $classes     = ClassModel::orderBy('name')->get();
        return view('teachers.create', compact('departments', 'classes'));
    }

    public function edit(Teacher $teacher): View
    {
        $departments = Department::orderBy('name')->get();
        $classes     = ClassModel::orderBy('name')->get();
        return view('teachers.edit', compact('teacher', 'departments', 'classes'));
    }


    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'teacher_code' => 'required|string|max:50|unique:teachers,teacher_code',
            'email'        => 'required|email:rfc,dns|max:255|unique:teachers,email',
            'phone'        => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s()]{8,20}$/'],
            'qualification' => 'nullable|string|max:255',
            'nationality'  => 'nullable|string|max:100',
            'status'       => 'nullable|in:active,inactive',
            'department_id' => 'nullable|exists:departments,id',
            'class_id'     => 'nullable|exists:classes,id',
        ]);

        Teacher::create($validated);
        return redirect()->route('teachers.index')->with('success', 'Teacher created successfully');
    }

    public function update(Request $request, Teacher $teacher): RedirectResponse
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'teacher_code' => 'required|string|max:50|unique:teachers,teacher_code,' . $teacher->id,
            'email'        => 'required|email:rfc,dns|max:255|unique:teachers,email,' . $teacher->id,
            'phone'        => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s()]{8,20}$/'],
            'qualification' => 'nullable|string|max:255',
            'nationality'  => 'nullable|string|max:100',
            'status'       => 'nullable|in:active,inactive',
            'department_id' => 'nullable|exists:departments,id',
            'class_id'     => 'nullable|exists:classes,id',
        ]);

        $teacher->update($validated);
        return redirect()->route('teachers.index')->with('success', 'Teacher updated successfully');
    }


    public function show(Teacher $teacher): View
    {
        return view('teachers.show', compact('teacher'));
    }

    public function destroy(Teacher $teacher): RedirectResponse
    {
        $teacher->delete();
        return redirect()->route('teachers.index')->with('success', 'Teacher deleted successfully');
    }
}
