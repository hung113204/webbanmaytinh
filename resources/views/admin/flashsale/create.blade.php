@extends('admin.layouts.main')
@section('title', 'Thêm Flash Sale mới')
@section('content')
<div class="container-fluid">
    
        <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="page-title" style="margin-bottom: 30px;">
                <i class="fas fa-list-ul"></i> Tạo Flashsale mới
            </h2>
        </div>
        <a href="{{ route('admin.flashsale.index') }}" class="btn btn-info">
            <i class="fas fa-arrow-left"></i> Quay lại danh sách
        </a>
    </div>
        <div class="card-body">
            <form action="{{ route('admin.flashsale.store') }}" method="POST">
                @csrf
                
                {{-- Gọi file form chung --}}
                @include('admin.flashsale.form')

                <div class="mt-10 flex justify-end gap-4">
                    <button type="submit" class="btn btn-success px-8">Lưu chiến dịch</button>
                    <a href="{{ route('admin.flashsale.index') }}" class="btn btn-secondary">Quay lại</a>
                </div>
            </form>
        </div>
    
</div>
@endsection