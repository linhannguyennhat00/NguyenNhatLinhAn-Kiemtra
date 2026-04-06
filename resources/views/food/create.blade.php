@extends('layouts.food')

@section('content')
<div class="container section" style="max-width: 600px;">
    <h2>Thêm sản phẩm mới</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('food.store') }}" class="food-form">
        @csrf
        <div class="form-group">
            <label>Tên sản phẩm *</label>
            <input type="text" name="name" value="{{ old('name') }}" class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Danh mục *</label>
            <select name="category" class="form-control {{ $errors->has('category') ? 'is-invalid' : '' }}">
                <option value="">-- Chọn danh mục --</option>
                <option value="Hoa quả" {{ old('category') == 'Hoa quả' ? 'selected' : '' }}>Hoa quả</option>
                <option value="Rau hữu cơ" {{ old('category') == 'Rau hữu cơ' ? 'selected' : '' }}>Rau hữu cơ</option>
                <option value="Thực phẩm khô" {{ old('category') == 'Thực phẩm khô' ? 'selected' : '' }}>Thực phẩm khô</option>
                <option value="Sản phẩm nổi bật" {{ old('category') == 'Sản phẩm nổi bật' ? 'selected' : '' }}>Sản phẩm nổi bật</option>
            </select>
            @error('category')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Giá mới (VNĐ) *</label>
            <input type="text" name="price" value="{{ old('price') }}" class="form-control {{ $errors->has('price') ? 'is-invalid' : '' }}">
            @error('price')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Giá cũ (VNĐ)</label>
            <input type="text" name="old_price" value="{{ old('old_price') }}" class="form-control {{ $errors->has('old_price') ? 'is-invalid' : '' }}">
        </div>

        <div class="form-group">
            <label>Sodium</label>
            <input type="text" name="sodium" value="{{ old('sodium') }}" class="form-control" placeholder="10mg Sodium">
        </div>

        <div class="form-group">
            <label>Fiber</label>
            <input type="text" name="fiber" value="{{ old('fiber') }}" class="form-control" placeholder="2g Fiber">
        </div>

        <div class="form-group">
            <label>Vitamin C</label>
            <input type="text" name="vitamin_c" value="{{ old('vitamin_c') }}" class="form-control" placeholder="17mg Vitamin C">
        </div>

        <div class="form-group">
            <label>Image URL</label>
            <input type="text" name="image" value="{{ old('image') }}" class="form-control {{ $errors->has('image') ? 'is-invalid' : '' }}">
        </div>

        <div class="form-group">
            <label>Mô tả *</label>
            <textarea name="description" class="form-control {{ $errors->has('description') ? 'is-invalid' : '' }}" rows="4">{{ old('description') }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Lưu sản phẩm</button>
        <a href="{{ route('food.index') }}" class="btn btn-secondary">Quay lại</a>
    </form>
</div>
@endsection
