<?php

namespace App\Http\Controllers;

use App\Models\ClassModel;
use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Major;

class ClassController extends Controller
{
    public function index(Request $request)
    {
        $classes = ClassModel::query()
            ->with(['department', 'major']) // load quan hệ
            ->withCount('students')         // đếm số sinh viên
            ->when(
                $request->filled('q'),
                fn($q) =>
                $q->where('name', 'like', '%' . $request->q . '%')
                    ->orWhere('code', 'like', '%' . $request->q . '%')
                    ->orWhere('teacher_id', 'like', '%' . $request->q . '%')
            )
            ->when(
                $request->filled('department_id'),
                fn($q) =>
                $q->where('department_id', $request->department_id)
            )
            ->when(
                $request->filled('status'),
                fn($q) =>
                $q->where('status', $request->status)
            )
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $departments = \App\Models\Department::orderBy('name')->get();

        return view('classes.index', compact('classes', 'departments'));
    }

    public function create(): View
    {
        $departments = Department::active()->orderBy('name')->get();
        $majors = Major::orderBy('name')->get();
        return view('classes.create', compact('departments', 'majors'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:classes,code',
            'department_id' => 'nullable|exists:departments,id',
            'status' => 'nullable|in:active,inactive',
            'major_id' => 'nullable|exists:majors,id',
        ]);
        ClassModel::create($validated);
        return redirect()->route('classes.index')->with('success', 'Lớp đã được tạo thành công');
    }

    public function edit(ClassModel $class): View
    {
        $departments = Department::active()->orderBy('name')->get();
        $majors = Major::orderBy('name')->get();
        return view('classes.edit', compact('class', 'departments', 'majors'));
    }

    public function update(Request $request, ClassModel $class): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:classes,code,' . $class->id,
            'department_id' => 'nullable|exists:departments,id',
            'status' => 'nullable|in:active,inactive',
            'major_id' => 'nullable|exists:majors,id',
        ]);
        $class->update($validated);
        return redirect()->route('classes.index')->with('success', 'Lớp đã được cập nhật thành công');
    }

    public function show(ClassModel $class): View
    {
        $class->load(['department', 'major', 'students']);
        return view('classes.show', compact('class'));
    }

    public function destroy(ClassModel $class): RedirectResponse
    {
        $class->delete();
        return redirect()->route('classes.index')->with('success', 'Lớp đã được xóa thành công');
    }
}
