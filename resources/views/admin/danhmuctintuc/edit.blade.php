@extends('admin.layouts.main')
@section('title', 'Chỉnh sửa danh mục')

@section('content')
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="page-title" style="margin-bottom: 30px; font-size: 24px; font-weight: bold;">
                <i class="fas fa-edit"></i> Sửa Danh Mục Tin Tức
            </h2>
        </div>
        <a href="{{ route('admin.danhmuctintuc.index') }}" class="btn btn-info">
            <i class="fas fa-arrow-left"></i> Quay lại danh sách
        </a>
    </div>
    <form action="{{ route('admin.danhmuctintuc.update', $danhMuc->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="section-title" style="margin-bottom: 20px; font-weight: bold; border-bottom: 2px solid #eee; padding-bottom: 10px;">
            <i class="fas fa-info-circle"></i> Thông tin cơ bản
        </div>
        @include('admin.danhmuctintuc.form')
        <div class="mt-10 flex justify-end gap-4" style="margin-top: 20px;">
            <a href="{{ route('admin.danhmuctintuc.index') }}" class="btn btn-warning">
                <i class="fas fa-times"></i> Hủy bỏ
            </a>
            <button type="submit" class="btn btn-success px-8">
                <i class="fas fa-save"></i> Cập nhật danh mục
            </button>
        </div>
    </form>
@endsection