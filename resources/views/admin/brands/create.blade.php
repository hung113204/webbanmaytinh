@extends('admin.layouts.main')

@section('title', 'Thêm thương hiệu mới')

@section('content')
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="page-title" style="margin-bottom: 30px;">
                <i class="fas fa-tags"></i> Thêm Thương Hiệu
            </h2>
        </div>
        <a href="/admin/brands" class="btn btn-info">
            <i class="fas fa-arrow-left"></i> Quay lại danh sách
        </a>
    </div>

    <form action="/admin/brands/store" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.brands.form')

        <div class="mt-10 flex justify-end gap-4">
            <a href="/admin/brands" class="btn btn-warning">
                <i class="fas fa-times"></i> Hủy
            </a>
            <button type="submit" class="btn btn-success" style="font-size: 16px; padding: 12px 32px">
                <i class="fas fa-save"></i> Lưu thương hiệu
            </button>
        </div>
    </form>
@endsection
