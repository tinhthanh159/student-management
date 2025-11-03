@extends('layout')

@section('content')
    <div class="container-fluid">
        <h3 class="mt-3 mb-4">
            <i class="fas fa-user-graduate"></i>
            Sinh viên lớp học phần: {{ $courseClass->course->name ?? '—' }} ({{ $courseClass->semester }} •
            {{ $courseClass->academic_year }})
        </h3>

        <div class="mb-3">
            <a href="{{ route('courses_classes.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Quay lại danh sách lớp học phần
            </a>
        </div>

        <div class="card">
            <div class="card-body table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Mã SV</th>
                            <th>Họ tên</th>
                            <th>Email</th>
                            <th>Trạng thái</th>
                            <th>Ngày ghi danh</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($enrollments as $i => $enr)
                            <tr>
                                <td>{{ $enrollments->firstItem() + $i }}</td>
                                <td>{{ $enr->student?->student_code ?? '—' }}</td>
                                <td>{{ $enr->student?->name ?? '—' }}</td>
                                <td>{{ $enr->student?->email ?? '—' }}</td>
                                <td>
                                    <span
                                        class="badge bg-{{ ['enrolled' => 'success', 'dropped' => 'warning', 'completed' => 'primary'][$enr->status] ?? 'secondary' }}">
                                        {{ ['enrolled' => 'Đang học', 'dropped' => 'Đã rút', 'completed' => 'Hoàn thành'][$enr->status] ?? $enr->status }}
                                    </span>

                                </td>
                                <td>{{ optional($enr->enrolled_at)->format('d/m/Y H:i') ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">Chưa có sinh viên trong lớp học phần này.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{ $enrollments->links() }}
            </div>
        </div>
    </div>
@endsection
