@extends('layout')
@section('content')
<div class="container-fluid">
    <h3 class="mt-3 mb-4"><i class="fas fa-edit"></i> Chỉnh Sửa Ngành</h3>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('majors.update', $major->id) }}">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tên Ngành</label>
                        <input type="text" 
                               name="name" 
                               class="form-control" 
                               value="{{ old('name', $major->name) }}" 
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Mã Ngành</label>
                        <input type="text" 
                               name="code" 
                               class="form-control" 
                               value="{{ old('code', $major->code) }}" 
                               required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Khoa / Viện</label>
                        <select name="department_id" class="form-select" required>
                            <option value="">-- Chọn Khoa --</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" 
                                    {{ old('department_id', $major->department_id) == $dept->id ? 'selected' : '' }}>
                                    {{ $dept->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Trưởng Ngành</label>
                        <input type="text" 
                               name="head_of_major" 
                               class="form-control" 
                               value="{{ old('head_of_major', $major->head_of_major) }}" 
                               placeholder="Tên trưởng ngành">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mô Tả</label>
                    <textarea name="description" class="form-control" rows="4">{{ old('description', $major->description) }}</textarea>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Trạng Thái</label>
                    <select name="status" class="form-select">
                        <option value="active" {{ old('status', $major->status) == 'active' ? 'selected' : '' }}>Hoạt động</option>
                        <option value="inactive" {{ old('status', $major->status) == 'inactive' ? 'selected' : '' }}>Không hoạt động</option>
                    </select>
                </div>

                <button class="btn btn-primary">
                    <i class="fas fa-save"></i> Cập nhật
                </button>

                <a href="{{ route('majors.index') }}" class="btn btn-secondary ms-2">
                    <i class="fas fa-arrow-left"></i> Quay lại
                </a>
            </form>
        </div>
    </div>
</div>
@endsection
