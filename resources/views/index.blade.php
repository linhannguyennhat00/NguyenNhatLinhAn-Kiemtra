@extends('layout')

@section('content')
    <div class="card">
        <div class="card-header bg-white border-bottom-0">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="mb-0">Danh sách Xe</h2>
                <a href="{{ route('cars.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle-fill me-1"></i>
                    Thêm xe mới
                </a>
            </div>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Hãng sản xuất</th>
                            <th>Tên xe (Model)</th>
                            <th>Hình ảnh</th>
                            <th>Ngày sản xuất</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($cars as $car)
                        <tr>
                            <td>{{ $car->id }}</td>
                            <td>{{ $car->mf_name }}</td>
                            <td>{{ $car->model }}</td>
                            <td>
                                @if($car->image)
                                    <img src="{{ str_starts_with($car->image, 'http') ? $car->image : asset($car->image) }}" alt="{{ $car->model }}" width="120" height="70">
                                @else
                                    <span class="text-muted">Không có hình</span>
                                @endif
                            </td>
                            <td>{{ \Carbon\Carbon::parse($car->produced_on)->format('d/m/Y') }}</td>
                            <td>
                                <a href="{{ route('cars.edit', $car) }}" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil-square"></i> Sửa
                                </a>
                                <form action="{{ route('cars.destroy', $car) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa chiếc xe này không?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash3-fill"></i> Xóa
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center p-4">Chưa có dữ liệu xe nào.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection