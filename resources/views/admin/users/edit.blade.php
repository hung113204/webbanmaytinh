@extends('admin.layouts.main')
@section('title', 'Cập nhật người dùng')

@section('content')
    <div class="text-center mb-8">
        <img id="previewAvatar" 
             src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=6b7280&color=fff&bold=true"
             alt="Avatar Preview" class="preview-avatar mx-auto" />
        <h3 class="mt-2 font-bold text-gray-700">ID: #{{ $user->id }}</h3>
    </div>

    <form action="{{ route('admin.users.update', $user->id) }}" method="POST" novalidate>
        @csrf
        @method('PUT') 
        @include('admin.users.form')

        <div class="mt-10 flex justify-end gap-4">
            <a href="{{ route('admin.users.index') }}" class="btn btn-warning"><i class="fas fa-times"></i>Hủy</a>
            <button type="submit" class="btn btn-success px-8">
                <i class="fas fa-check"></i> Cập nhật
            </button>
        </div>
    </form>
@endsection