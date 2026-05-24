@extends('admin.layouts.main')
@section('title', 'Thêm mới người dùng')

@section('content')
    <div class="text-center mb-8">
        <img id="previewAvatar" src="https://ui-avatars.com/api/?name=New+User&background=6b7280&color=fff&bold=true"
            alt="Avatar Preview" class="preview-avatar mx-auto" />
    </div>

    <form action="{{ route('admin.users.store') }}" method="POST" novalidate>
        @csrf
        
        {{-- 👇 GỌI FORM CHUNG Ở ĐÂY --}}
        @include('admin.users.form')

        <div class="mt-10 flex justify-end gap-4">
            <a href="{{ route('admin.users.index') }}" class="btn btn-warning"> <i class="fas fa-times"></i>Hủy</a>
            <button type="submit" class="btn btn-success px-8">
                <i class="fas fa-save"></i> Lưu người dùng
            </button>
        </div>
    </form>
@endsection