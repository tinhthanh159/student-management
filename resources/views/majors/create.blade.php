@extends('layout')
@section('content')
<div class="container-fluid">
    <h3 class="mt-3 mb-4"><i class="fas fa-plus-circle"></i> Thêm Ngành Mới</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('majors.store') }}">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tên Ngành</label>
                        <input type="text" name="name" class="form-control"
                               placeholder="Công nghệ phần mềm" value="{{ old('name') }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Mã Ngành</label>
                        <input type="text" name="code" class="form-control"
                               placeholder="CNPM" value="{{ old('code') }}" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Khoa</label>
                        <select name="department_id" class="form-select" required>
                            <option value="">-- Chọn Khoa --</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>
                                    {{ $dept->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Trưởng Ngành</label>
                        <input type="text" name="head_of_major" class="form-control"
                               placeholder="Tên trưởng ngành" value="{{ old('head_of_major') }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mô Tả</label>
                    <textarea name="description" class="form-control" rows="4"
                              placeholder="Mô tả ngành...">{{ old('description') }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Trạng Thái</label>
                        <select name="status" class="form-select">
                            <option value="active" {{ old('status')=='active' ? 'selected' : '' }}>Hoạt động</option>
                            <option value="inactive" {{ old('status')=='inactive' ? 'selected' : '' }}>Không hoạt động</option>
                        </select>
                    </div>
                </div>

                <button class="btn btn-success">
                    <i class="fas fa-save"></i> Lưu
                </button>
                <a href="{{ route('majors.index') }}" class="btn btn-secondary ms-2">
                    <i class="fas fa-arrow-left"></i> Quay lại
                </a>
            </form>
        </div>
    </div>
</div>
@endsection
