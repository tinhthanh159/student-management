<?php

namespace App\Http\Controllers;

use App\Models\Major;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MajorController extends Controller
{
    public function index(Request $request): View
    {
        $query = Major::with('department');

        if ($request->filled('q')) {
        $keyword = $request->input('q');
        $query->where(function($q) use ($keyword) {
            $q->where('name', 'like', "%{$keyword}%")
              ->orWhere('code', 'like', "%{$keyword}%")
              ->orWhere('head_of_major', 'like', "%{$keyword}%");
        });
    }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $majors = $query->orderBy('name')->paginate(10)->withQueryString();

        return view('majors.index', compact('majors'));
    }

    public function create(): View
    {
        $departments = Department::orderBy('name')->get();
        return view('majors.create', compact('departments'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:majors,code',
            'description' => 'nullable|string|max:2000',
            'department_id' => 'required|exists:departments,id',
            'head_of_major' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        Major::create($validated);

        return redirect()->route('majors.index')->with('success', 'Ngành đã được thêm thành công!');
    }

    public function edit(Major $major)
    {
        $departments = Department::orderBy('name')->get();
        return view('majors.edit', compact('major', 'departments'));
    }

    public function update(Request $request, Major $major)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:majors,code,' . $major->id,
            'description' => 'nullable|string|max:2000',
            'department_id' => 'required|exists:departments,id',
            'head_of_major' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        $major->update($validated);

        return redirect()->route('majors.index')->with('success', 'Ngành đã được cập nhật thành công!');
    }

    public function destroy(Major $major)
    {
        $major->delete();
        return redirect()
            ->route('majors.index')
            ->with('success', 'Ngành "' . $major->name . '" đã được xóa thành công!');
    }
}
