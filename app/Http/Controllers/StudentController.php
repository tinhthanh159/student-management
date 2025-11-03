<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\Student;
use App\Services\StudentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends BaseController
{
    public function __construct(
        private StudentService $studentService
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $students = Student::with(['classRoom', 'major'])
            ->when($request->filled('class_id'), fn($q) => $q->where('class_id', $request->class_id))
            ->when($request->filled('major_id'), fn($q) => $q->where('major_id', $request->major_id))
            ->paginate(10)
            ->withQueryString();

        $classes = \App\Models\ClassModel::orderBy('name')->get();
        $majors  = \App\Models\Major::orderBy('name')->get();

        return view('students.index', compact('students', 'classes', 'majors'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $classes = \App\Models\ClassModel::orderBy('name')->get();
        $majors  = \App\Models\Major::orderBy('name')->get();
        return view('students.create', compact('classes', 'majors'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreStudentRequest $request): RedirectResponse
    {
        $this->studentService->createStudent($request->validated());

        return $this->redirectWithSuccess('students.index', 'Sinh viên đã được tạo thành công.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student): View
    {
        $student->load(['classRoom.department', 'major.department']);
        $classes = \App\Models\ClassModel::orderBy('name')->get();
        $majors  = \App\Models\Major::orderBy('name')->get();
        return view('students.show', compact('student', 'classes', 'majors'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student): View
    {
        $classes = \App\Models\ClassModel::orderBy('name')->get();
        $majors  = \App\Models\Major::orderBy('name')->get();
        return view('students.edit', compact('student', 'classes', 'majors'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateStudentRequest $request, Student $student): RedirectResponse
    {
        $this->studentService->updateStudent($student, $request->validated());

        return $this->redirectWithSuccess('students.index', 'Thông tin sinh viên đã được cập nhật.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student): RedirectResponse
    {
        $this->studentService->deleteStudent($student);

        return $this->redirectWithSuccess('students.index', 'Sinh viên đã được xóa thành công.');
    }
}
