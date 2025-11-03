@extends('layout')
@section('content')
    <div class="container-fluid">
        <h3 class="mt-3 mb-4">Edit Teacher</h3>
        <div class="card">
            <div class="card-body">
                {{-- Hiển thị thông báo lỗi validation --}}
@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Lỗi!</strong> Có vấn đề khi gửi form:
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Hiển thị thông báo session (nếu có) --}}
@if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

                <form method="POST" action="{{ route('teachers.update', $teacher->id) }}">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control"
                                value="{{ old('name', $teacher->name) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control"
                                value="{{ old('email', $teacher->email) }}" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Teacher Code</label>
                            <input type="text" name="teacher_code" class="form-control"
                                value="{{ old('teacher_code', $teacher->teacher_code) }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control"
                                value="{{ old('phone', $teacher->phone) }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Nationality</label>
                            <input type="text" name="nationality" class="form-control"
                                value="{{ old('nationality', $teacher->nationality) }}">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Qualification (Trình độ)</label>
                            <input type="text" name="qualification" class="form-control"
                                value="{{ old('qualification', $teacher->qualification) }}"
                                placeholder="Ví dụ: Thạc sĩ Công nghệ thông tin">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Class Assigned (Lớp được phân công)</label>
                            <select name="class_id" class="form-select">
                                <option value="">-- Chọn lớp --</option>
                                @foreach ($classes as $cl)
                                    <option value="{{ $cl->id }}"
                                        {{ old('class_id', $teacher->class_id ?? null) == $cl->id ? 'selected' : '' }}>
                                        {{ $cl->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Department</label>
                            <select name="department_id" class="form-select">
                                <option value="">-- Chọn khoa --</option>
                                @foreach ($departments as $dept)
                                    <option value="{{ $dept->id }}"
                                        {{ old('department_id', $teacher->department_id ?? null) == $dept->id ? 'selected' : '' }}>
                                        {{ $dept->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="active" {{ old('status', $teacher->status) == 'active' ? 'selected' : '' }}>Active
                                </option>
                                <option value="inactive" {{ old('status', $teacher->status) == 'inactive' ? 'selected' : '' }}>
                                    Inactive</option>
                            </select>
                        </div>
                    </div>
                    <button class="btn btn-primary">Update</button>
                    <a href="{{ route('teachers.index') }}" class="btn btn-secondary ms-2">Cancel</a>
                </form>
            </div>
        </div>
    </div>
@endsection
