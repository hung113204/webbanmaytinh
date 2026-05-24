@extends('admin.layouts.main')

@section('title', 'Cập nhật Tin tức')

@section('content')

    <div class="card-header">
        <h4 class="card-title">Cập nhật: {{ $news->tieu_de }}</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.news.update', $news->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            {{-- GỌI FORM VÀO ĐÂY --}}
            @include('admin.news.form')
            <div class="mt-10 flex justify-end gap-4" style="margin-top: 20px;">
            {{-- ✅ Sửa route --}}
            <a href="{{ route('admin.news.index') }}" class="btn btn-warning">
                <i class="fas fa-times"></i> Hủy bỏ
            </a>
            <button type="submit" class="btn btn-success px-8">
                <i class="fas fa-save"></i> Cập nhật tin tức
            </button>
        </div>
        </form>
    </div>

@endsection