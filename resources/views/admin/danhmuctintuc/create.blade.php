@extends('admin.layouts.main')
@section('title', 'Thêm danh mục tin tức')

@section('content')
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="page-title" style="margin-bottom: 30px; font-size: 24px; font-weight: bold;">
                <i class="fas fa-folder-plus"></i> Thêm Danh Mục Tin Tức
            </h2>
        </div>
        <a href="{{ route('admin.danhmuctintuc.index') }}" class="btn btn-info">
            <i class="fas fa-arrow-left"></i> Quay lại danh sách
        </a>
    </div>
    <form action="{{ route('admin.danhmuctintuc.store') }}" method="POST">
        @csrf
        
        <div class="section-title" style="margin-bottom: 20px; font-weight: bold; border-bottom: 2px solid #eee; padding-bottom: 10px;">
            <i class="fas fa-info-circle"></i> Thông tin cơ bản
        </div>

        @include('admin.danhmuctintuc.form')

        <div class="mt-10 flex justify-end gap-4">
            <a href="{{ route('admin.danhmuctintuc.index') }}" class="btn btn-warning">
                <i class="fas fa-times"></i> Hủy bỏ
            </a>
            <button type="submit" class="btn btn-success px-8" aria-label="Lưu danh mục mới">
                <i class="fas fa-save"></i> Lưu danh mục tin tức
            </button>
        </div>
    </form>
@endsection