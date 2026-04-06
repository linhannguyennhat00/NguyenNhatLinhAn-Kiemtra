@extends('layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white border-bottom-0">
                <h2 class="mb-0">Thêm xe mới</h2>
            </div>
            <div class="card-body">
                <form action="{{ route('cars.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Hãng sản xuất</label>
                        <input type="text" name="mf_name" class="form-control" list="mf_names" placeholder="Chọn hoặc nhập tên hãng sản xuất" required>
                        <datalist id="mf_names">
                            @foreach($mfs as $mf)
                                <option value="{{ $mf->mf_name }}">{{ $mf->mf_name }}</option>
                            @endforeach
                        </datalist>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tên xe (Model)</label>
                        <input type="text" name="model" class="form-control" required placeholder="Nhập tên xe...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Ngày sản xuất</label>
                        <input type="date" name="produced_on" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Hình ảnh</label>
                        <input type="file" name="image" class="form-control">
                    </div>
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('cars.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-1"></i>
                            Hủy
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-floppy-fill me-1"></i>
                            Lưu dữ liệu
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection