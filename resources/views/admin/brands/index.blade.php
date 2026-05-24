@extends('admin.layouts.main')
@section('title', 'Quản lý Thương hiệu')

@section('content')

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <h2 class="text-xl font-bold">Danh sách Thương hiệu</h2>
        <a href="{{ route('admin.brands.create') }}" class="btn btn-primary text-lg">
            <i class="fas fa-plus"></i> Thêm mới thương hiệu
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Thêm thông báo lỗi nếu có --}}
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="overflow-x-auto">
        <table class="table">
            <thead>
                <tr>
                    <th width="50" class="text-center">ID</th>
                    <th width="100" class="text-center">Logo</th>
                    <th>Tên hãng</th>
                    <th>Slug</th>
                    <th class="text-center">Vị trí</th>
                    <th class="text-center">Trạng thái</th>
                    <th width="150" class="text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($brands as $brand)
                    <tr>
                        <td class="text-center">{{ $brand->id }}</td>

                        <td class="text-center">
                            @if ($brand->image)
                                <img src="{{ asset('storage/' . $brand->image) }}" alt="{{ $brand->name }}"
                                    style="width: 60px; height: 40px; object-fit: contain; border: 1px solid #eee; border-radius: 4px;">
                            @else
                                <span class="text-gray-400 text-xs">No Image</span>
                            @endif
                        </td>

                        <td><strong>{{ $brand->name }}</strong></td>
                        <td>{{ $brand->slug }}</td>

                        <td class="text-center">{{ $brand->sort_order }}</td>

                        <td class="text-center py-4">
                            <label class="iphone-switch" title="Click để bật/tắt trạng thái">
                                <input type="checkbox" class="btn-toggle-status"
                                    data-url="{{ route('admin.brands.toggle-status', $brand->id) }}"
                                    {{ $brand->status == 1 ? 'checked' : '' }}>
                                <span class="slider"></span>
                            </label>
                        </td>
                        <td class="text-center space-x-1">
                            <a href="{{ route('admin.brands.edit', $brand->id) }}" class="btn btn-sm btn-info"
                                title="Chỉnh sửa">
                                <i class="fas fa-edit"></i>
                            </a>

                            {{-- Thay form cũ bằng nút bấm thông minh --}}
                            <a href="javascript:void(0)" class="btn btn-sm btn-danger btn-delete-item"
                                data-url="{{ route('admin.brands.destroy', $brand->id) }}"
                                data-count="{{ $brand->products_count }}"
                                title="Xóa">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if ($brands->isEmpty())
            <div class="text-center p-4 text-gray-500">Chưa có thương hiệu nào.</div>
        @endif
    </div>

    <div class="mt-4" style="display: flex; justify-content: center; align-items: center; gap: 10px;">
        {{-- Nút Previous --}}
        @if ($brands->onFirstPage())
            <span style="padding: 8px 16px; background: #e5e7eb; color: #9ca3af; border-radius: 6px; cursor: not-allowed;">
                ← Trước
            </span>
        @else
            <a href="{{ $brands->previousPageUrl() }}"
                style="padding: 8px 16px; background: white; color: #333; border: 1px solid #ddd; border-radius: 6px; text-decoration: none; transition: all 0.3s;"
                onmouseover="this.style.background='#f3f4f6'" onmouseout="this.style.background='white'">
                ← Trước
            </a>
        @endif

        {{-- Số trang --}}
        @for ($i = 1; $i <= $brands->lastPage(); $i++)
            @if ($i == $brands->currentPage())
                <span style="padding: 8px 12px; background: #3b82f6; color: white; border-radius: 6px; font-weight: bold;">
                    {{ $i }}
                </span>
            @else
                <a href="{{ $brands->url($i) }}"
                    style="padding: 8px 12px; background: white; color: #333; border: 1px solid #ddd; border-radius: 6px; text-decoration: none;"
                    onmouseover="this.style.background='#f3f4f6'" onmouseout="this.style.background='white'">
                    {{ $i }}
                </a>
            @endif
        @endfor

        {{-- Nút Next --}}
        @if ($brands->hasMorePages())
            <a href="{{ $brands->nextPageUrl() }}"
                style="padding: 8px 16px; background: white; color: #333; border: 1px solid #ddd; border-radius: 6px; text-decoration: none;"
                onmouseover="this.style.background='#f3f4f6'" onmouseout="this.style.background='white'">
                Sau →
            </a>
        @else
            <span style="padding: 8px 16px; background: #e5e7eb; color: #9ca3af; border-radius: 6px; cursor: not-allowed;">
                Sau →
            </span>
        @endif
    </div>

    {{-- Hiển thị thông tin --}}
    <div style="text-align: center; margin-top: 10px; color: #6b7280; font-size: 14px;">
        Hiển thị {{ $brands->firstItem() }} - {{ $brands->lastItem() }} trong tổng số {{ $brands->total() }} thương hiệu
    </div>

@endsection
@push('scripts')
    <script src="{{ asset('backend/asset/js/admin-custom.js') }}"></script>
@endpush
