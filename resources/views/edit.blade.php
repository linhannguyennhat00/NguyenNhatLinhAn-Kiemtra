@extends('layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white border-bottom-0">
                <h2 class="mb-0">Sửa thông tin xe: <span class="text-primary">{{ $car->model }}</span></h2>
            </div>
            <div class="card-body">
                <form action="{{ route('cars.update', $car) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Hãng sản xuất</label>
                        <select name="mf_name" class="form-select" required>
                            @foreach($mfs as $mf)
                                <option value="{{ $mf->mf_name }}" {{ $car->mf_name == $mf->mf_name ? 'selected' : '' }}>
                                    {{ $mf->mf_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tên xe (Model)</label>
                        <input type="text" name="model" value="{{ $car->model }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Ngày sản xuất</label>
                        <input type="date" name="produced_on" value="{{ $car->produced_on }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Hình ảnh</label>
                        <input type="file" name="image" class="form-control">
                        @if($car->image)
                            <div class="mt-3 text-center">
                                <p class="mb-1 small text-muted">Hình ảnh hiện tại:</p>
                                <img src="{{ str_starts_with($car->image, 'http') ? $car->image : asset($car->image) }}" alt="{{ $car->model }}" class="img-thumbnail" width="200">
                            </div>
                        @endif
                    </div>
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('cars.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-1"></i>
                            Hủy
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-floppy-fill me-1"></i>
                            Cập nhật
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection