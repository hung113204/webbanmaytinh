@extends('admin.layouts.main')
@section('title', 'Cập nhật Flash Sale')

@section('content')
    {{-- 1. Phần Tiêu đề (Style đơn giản giống trang User) --}}
    <div class="text-center mb-8">
        <h3 class="mt-2 font-bold text-gray-700">
            Cập nhật Flash Sale: <span class="text-primary">{{ $campaign->name }}</span>
        </h3>
    </div>

    {{-- 2. Form (Không còn bọc trong card nữa) --}}
    <form action="{{ route('admin.flashsale.update', $campaign->id) }}" method="POST" novalidate>
        @csrf
        @method('PUT')
        
        {{-- Nội dung form giữ nguyên --}}
        @include('admin.flashsale.form')
        
        {{-- 3. Nút bấm (Căn phải như bạn yêu cầu trước đó) --}}
        <div class="mt-10 flex justify-end gap-4">
            <a href="{{ route('admin.flashsale.index') }}" class="btn btn-warning">
                <i class="fas fa-times"></i> Hủy
            </a>

            <button type="submit" class="btn btn-success px-8">
                <i class="fas fa-check"></i> Cập nhật
            </button>
        </div>
    </form>
@endsection