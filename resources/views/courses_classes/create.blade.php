@extends('layout')
@section('content')
    <div class="container-fluid">
        <h3 class="mt-3 mb-4">Thêm Lớp Học Phần</h3>
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('courses_classes.store') }}">
                    @csrf

                    {{-- Hàng 1: Môn học - Giảng viên --}}
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Môn học <span class="text-danger">*</span></label>
                            <select name="course_id" class="form-select @error('course_id') is-invalid @enderror" required>
                                <option value="">-- Chọn môn học --</option>
                                @foreach ($courses as $c)
                                    <option value="{{ $c->id }}" {{ old('course_id') == $c->id ? 'selected' : '' }}>
                                        {{ $c->name }} ({{ $c->code }})
                                    </option>
                                @endforeach
                            </select>
                            @error('course_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Giảng viên</label>
                            <select name="teacher_id" class="form-select @error('teacher_id') is-invalid @enderror">
                                <option value="">-- Chọn giảng viên --</option>
                                @foreach ($teachers as $t)
                                    <option value="{{ $t->id }}" {{ old('teacher_id') == $t->id ? 'selected' : '' }}>
                                        {{ $t->name }} {{ $t->teacher_code ? '(' . $t->teacher_code . ')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('teacher_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Hàng 2: Lớp sinh viên - Học kỳ - Năm học --}}
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Mã lớp học phần</label>
                            <input type="text" name="section_code"
                                class="form-control @error('section_code') is-invalid @enderror"
                                value="{{ old('section_code', $courseClass->section_code ?? '') }}"
                                placeholder="VD: IT101-01" required>
                            @error('section_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-8 mb-3">
                            <label class="form-label">Tên lớp học phần (tuỳ chọn)</label>
                            <input type="text" name="section_name"
                                class="form-control @error('section_name') is-invalid @enderror"
                                value="{{ old('section_name', $courseClass->section_name ?? '') }}"
                                placeholder="VD: Lập trình Web - Nhóm 01">
                            @error('section_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Học kỳ <span class="text-danger">*</span></label>
                            <input type="text" name="semester"
                                class="form-control @error('semester') is-invalid @enderror" value="{{ old('semester') }}"
                                placeholder="VD: HK1" required>
                            @error('semester')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Năm học <span class="text-danger">*</span></label>
                            <input type="text" name="academic_year"
                                class="form-control @error('academic_year') is-invalid @enderror"
                                value="{{ old('academic_year') }}" placeholder="VD: 2025-2026" required>
                            @error('academic_year')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Hàng 3: Lịch học - Sĩ số tối đa - Trạng thái --}}
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Lịch học</label>
                            <input type="text" name="schedule"
                                class="form-control @error('schedule') is-invalid @enderror" value="{{ old('schedule') }}"
                                placeholder="VD: Thứ 2 (1-3) - P101; Thứ 4 (4-6) - P202">
                            @error('schedule')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="form-label">Sĩ số tối đa</label>
                            <input type="number" name="max_students"
                                class="form-control @error('max_students') is-invalid @enderror"
                                value="{{ old('max_students', 50) }}" min="1" max="500" required>
                            @error('max_students')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="form-label">Trạng thái</label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror">
                                <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Hoạt
                                    động</option>
                                <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Không hoạt
                                    động</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <button class="btn btn-success">
                        <i class="fas fa-save"></i> Lưu
                    </button>
                    <a href="{{ route('courses_classes.index') }}" class="btn btn-secondary ms-2">
                        <i class="fas fa-arrow-left"></i> Quay lại
                    </a>
                </form>
            </div>
        </div>
    </div>
@endsection
