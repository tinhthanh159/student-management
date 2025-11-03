@extends('layout')
@section('content')
    <div class="container-fluid">
        <h3 class="mt-3 mb-4"><i class="fas fa-graduation-cap"></i> Quản Lý Ngành</h3>

        <div class="card mb-3">
            <div class="card-body">
                <form method="GET" action="{{ route('majors.index') }}">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label"><i class="fas fa-search"></i> Tìm kiếm</label>
                            <input type="text" class="form-control" name="q" value="{{ request('q') }}"
                                placeholder="Tên ngành, mã ngành, trưởng ngành">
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
                        <div class="col-md-6 text-end">
                            <a href="{{ route('majors.create') }}" class="btn btn-success">
                                <i class="fas fa-plus"></i> Thêm ngành
                            </a>
                            <button class="btn btn-primary ms-2"><i class="fas fa-filter"></i> Áp dụng</button>
                            <a href="{{ route('majors.index') }}" class="btn btn-outline-secondary ms-2">Đặt lại</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="table-responsive">
            <h5 class="mb-3"><i class="fas fa-list"></i> Danh Sách Ngành</h5>
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Mã Ngành</th>
                        <th>Tên Ngành</th>
                        <th>Khoa</th>
                        <th>Trưởng Ngành</th>
                        <th>Trạng Thái</th>
                        <th>Thao Tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($majors as $i => $major)
                        <tr>
                            <td>{{ $majors->firstItem() + $i }}</td>
                            <td><strong class="text-primary">{{ $major->code }}</strong></td>
                            <td>{{ $major->name }}</td>
                            <td>{{ $major->department->name ?? 'Chưa có' }}</td>
                            <td>{{ $major->head_of_major ?? 'Chưa có' }}</td>
                            <td>
                                <span class="badge bg-{{ $major->status === 'active' ? 'success' : 'secondary' }}">
                                    {{ $major->status === 'active' ? 'Hoạt động' : 'Không hoạt động' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('majors.edit', $major->id) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-edit"></i> Sửa
                                </a>

                                <form action="{{ route('majors.destroy', $major->id) }}" method="POST"
                                    style="display:inline" onsubmit="return confirm('Xóa ngành này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i> Xóa
                                    </button>
                                </form>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-3">
                                <i class="fas fa-info-circle"></i> Không tìm thấy ngành nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div>
                {{ $majors->links() }}
            </div>
        </div>
    </div>
@endsection
