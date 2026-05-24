@extends('admin.layouts.main')

@section('title', 'Cập nhật thương hiệu')

@section('content')
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="page-title" style="margin-bottom: 30px;">
                <i class="fas fa-edit"></i> Cập nhật Thương Hiệu
            </h2>
        </div>
        <a href="{{ route('admin.brands.index') }}" class="btn btn-info">
            <i class="fas fa-arrow-left"></i> Quay lại danh sách
        </a>
    </div>

    <form action="{{ route('admin.brands.update', $brand->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.brands.form')
        <div class="mt-10 flex justify-end gap-4">
            <a href="{{ route('admin.brands.index') }}" class="btn btn-warning">
                <i class="fas fa-times"></i> Hủy
            </a>
            <button type="submit" class="btn btn-success px-8">
                <i class="fas fa-check"></i> Cập nhật hãng
            </button>
        </div>
    </form>
@endsection
