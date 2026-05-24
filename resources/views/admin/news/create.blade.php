@extends('admin.layouts.main')

@section('title', 'Thêm mới Tin tức')

@section('content')

    <div class="card-header">
        <h4 class="card-title">Thêm bài viết mới</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            {{-- GỌI FORM VÀO ĐÂY --}}
            @include('admin.news.form')
            <div class="mt-10 flex justify-end gap-4">
            <a href="{{ route('admin.news.index') }}" class="btn btn-warning">
                <i class="fas fa-times"></i> Hủy bỏ
            </a>
            <button type="submit" class="btn btn-success px-8" aria-label="Lưu danh mục mới">
                <i class="fas fa-save"></i> Lưu tin tức
            </button>
        </div>
        </form>
    </div>

@endsection