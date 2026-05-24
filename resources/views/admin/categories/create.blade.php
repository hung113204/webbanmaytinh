@extends('admin.layouts.main')

@section('title', 'Thêm danh mục mới')

@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
@endpush

@section('content')
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="page-title" style="margin-bottom: 30px;">
                <i class="fas fa-list-ul"></i> Thêm Danh Mục
            </h2>
        </div>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-info">
            <i class="fas fa-arrow-left"></i> Quay lại danh sách
        </a>
    </div>
   <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="section-title">
            <i class="fas fa-info-circle"></i>
            Thông tin cơ bản
        </div>
        @include('admin.categories.form')
        <div class="mt-10 flex justify-end gap-4">
            <a href="/admin/categories" class="btn btn-warning">
                <i class="fas fa-times"></i> Hủy bỏ
            </a>
            <button type="submit" class="btn btn-success px-8" aria-label="Lưu danh mục mới">
                <i class="fas fa-save"></i> Lưu danh mục
            </button>
        </div>
    </form>
@endsection
