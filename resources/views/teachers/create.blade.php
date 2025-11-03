@extends('layout')
@section('content')
    <div class="container-fluid">
        <h3 class="mt-3 mb-4">Add Teacher</h3>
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

                <form method="POST" action="{{ route('teachers.store') }}">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Họ tên</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}"
                                placeholder="Nguyễn Văn A" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mã giảng viên</label>
                            <input type="text" name="teacher_code" class="form-control" value="{{ old('teacher_code') }}"
                                placeholder="GV001" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}"
                                placeholder="teacher@example.com" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}"
                                placeholder="0123456789">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Trình độ</label>
                            <input type="text" name="qualification" class="form-control"
                                value="{{ old('qualification') }}" placeholder="Thạc sĩ">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Quốc tịch</label>
                            <input type="text" name="nationality" class="form-control"
                                value="{{ old('nationality', 'Việt Nam') }}" placeholder="Việt Nam">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Khoa</label>
                            <select name="department_id" class="form-select">
                                <option value="">Tất cả khoa</option>
                                @foreach ($departments as $d)
                                    <option value="{{ $d->id }}"
                                        {{ request('department_id') == $d->id ? 'selected' : '' }}>
                                        {{ $d->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <label class="form-label">Lớp</label>
                            <select name="class_id" class="form-select">
                                <option value="">Tất cả lớp</option>
                                @foreach ($classes as $c)
                                    <option value="{{ $c->id }}"
                                        {{ request('class_id') == $c->id ? 'selected' : '' }}>
                                        {{ $c->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Trạng thái</label>
                            <select name="status" class="form-select">
                                <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Hoạt
                                    động
                                </option>
                                <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Không hoạt
                                    động
                                </option>
                            </select>
                        </div>
                    </div>
                    <button class="btn btn-success">Save</button>
                    <a href="{{ route('teachers.index') }}" class="btn btn-secondary ms-2">Cancel</a>
                </form>
            </div>
        </div>
    </div>
@endsection
