@extends('layout')
@section('content')
    <div class="container-fluid">
        <h3 class="mt-3 mb-4">
            Quản Lý Lớp Học Phần
        </h3>

        <div class="card mb-3">
            <div class="card-body">
                <form method="GET" action="{{ route('courses_classes.index') }}">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label"><i class="fas fa-search"></i> Tìm kiếm</label>
                            <input type="text" class="form-control" name="q" value="{{ request('q') }}"
                                placeholder="Tên môn hoặc mã môn học phần">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Môn học</label>
                            <select name="course_id" class="form-select">
                                <option value="">Tất cả môn</option>
                                @foreach ($courses as $course)
                                    <option value="{{ $course->id }}"
                                        {{ request('course_id') == $course->id ? 'selected' : '' }}>
                                        {{ $course->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Trạng thái</label>
                            <select name="status" class="form-select">
                                <option value="">Tất cả</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Hoạt động
                                </option>
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Không hoạt
                                    động</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <a href="{{ route('courses_classes.create') }}" class="btn btn-success">
                                <i class="fas fa-plus"></i> Thêm học phần
                            </a>
                            <button class="btn btn-primary ms-2"><i class="fas fa-filter"></i> Áp dụng</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="table-responsive">
            <h5 class="mb-3"><i class="fas fa-layer-group"></i> Danh Sách Lớp Học Phần</h5>
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Môn Học</th>
                       
                        <th>Tên lớp HP</th>
                        <th>Giảng Viên</th>
                        <th>Học Kỳ</th>
                        <th>Năm Học</th>
                        <th>Lịch Học</th>
                        <th>Số SV</th>
                        <th>Trạng Thái</th>
                        <th>Thao Tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($courseClasses as $i => $cc)
                        <tr class="row-link" data-href="{{ route('courses_classes.enrollments', $cc->id) }}"
                            style="cursor:pointer;">
                            <td>{{ $courseClasses->firstItem() + $i }}</td>
                            <td>{{ $cc->course->name ?? '—' }}</td>
                            
                            <td>{{ $cc->section_name ?? '—' }}</td>
                            <td>{{ $cc->teacher->name ?? '—' }}</td>
                            <td>{{ $cc->semester }}</td>
                            <td>{{ $cc->academic_year }}</td>
                            <td>{{ $cc->schedule ?? '—' }}</td>
                            <td><span class="badge bg-info">{{ $cc->enrollments_count ?? 0 }}</span></td>
                            <td>
                                <span class="badge bg-{{ $cc->status === 'active' ? 'success' : 'secondary' }}">
                                    {{ $cc->status === 'active' ? 'Hoạt động' : 'Không hoạt động' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('courses_classes.edit', $cc->id) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-edit"></i> Sửa
                                </a>
                                <form action="{{ route('courses_classes.destroy', $cc->id) }}" method="POST"
                                    style="display:inline" onsubmit="return confirm('Bạn chắc chắn xoá lớp học phần này?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Xóa</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted">Chưa có lớp học phần nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $courseClasses->links() }}
        </div>
    </div>
@endsection
@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('tr.row-link').forEach(function(row) {
                row.addEventListener('click', function(e) {
                    // Nếu click vào nút hoặc thẻ a thì bỏ qua (để không đè hành vi Sửa/Xóa)
                    if (e.target.closest('a, button, .btn')) return;
                    const href = this.getAttribute('data-href');
                    if (href) window.location.href = href;
                });
            });
        });
    </script>
@endpush
