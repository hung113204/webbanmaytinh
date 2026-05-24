@extends('admin.layouts.main')
@section('title', 'Quản lý danh mục')
@section('content')
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-bold">Danh sách Danh mục</h2>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary text-lg">
            <i class="fas fa-plus"></i> Thêm mới danh mục
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Ảnh</th>
                    <th>Tên</th>
                    <th>Danh mục cha</th>
                    <th>Slug</th>
                    <th>Trạng thái</th>
                    <th>Ngày tạo</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @if (@isset($categories))
                    @foreach ($categories as $category)
                        <tr>
                            <td>{{ $category->id }}</td>
                            <td>
                                @if ($category->image)
                                    <img src="{{ asset('storage/' . $category->image) }}"
                                        style="width: 45px; height: 45px; object-fit: cover; border-radius: 8px; border: 1px solid #eee;">
                                @else
                                    <div class="flex items-center justify-center bg-gray-100 rounded"
                                        style="width: 45px; height: 45px;">
                                        <i class="fas fa-image text-gray-400"></i>
                                    </div>
                                @endif
                            </td>
                            <td>{{ $category->name }}</td>
                            <td>
                                @if ($category->parent)
                                    {{-- Nếu có cha thì hiện tên cha --}}
                                    <span class="badge badge-info"
                                        style="background: #e0f2fe; color: #0284c7; padding: 5px 10px; border-radius: 4px;">
                                        {{ $category->parent->name }}
                                    </span>
                                @else
                                    <span style="color: #999; font-style: italic;">--- Gốc ---</span>
                                @endif
                            </td>
                            <td class="text-center">{{ $category->slug }}</td>
                            <td class="text-center py-4">
                                <label class="iphone-switch" title="Click để bật/tắt trạng thái">
                                    <input type="checkbox" class="btn-toggle-status"
                                        data-url="{{ route('admin.categories.toggle-status', $category->id) }}"
                                        {{ $category->status == 1 ? 'checked' : '' }}>
                                    <span class="slider"></span>
                                </label>
                            </td>
                            <td>{{ $category->created_at->format('d/m/Y H:i') }}</td>
                            <td class="text-center space-x-1">
                                <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-sm btn-info"
                                    title="Chỉnh sửa">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="javascript:void(0)" class="btn btn-sm btn-danger btn-delete-item"
                                    data-url="{{ route('admin.categories.destroy', $category->id) }}"
                                    data-count="{{ $category->products_count }}">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                @endif

            </tbody>
        </table>
    </div>
    @if (isset($categories))
        <div class="mt-4" style="display: flex; justify-content: center; align-items: center; gap: 10px;">
            @if ($categories->onFirstPage())
                <span
                    style="padding: 8px 16px; background: #e5e7eb; color: #9ca3af; border-radius: 6px; cursor: not-allowed;">
                    ← Trước
                </span>
            @else
                <a href="{{ $categories->previousPageUrl() }}"
                    style="padding: 8px 16px; background: white; color: #333; border: 1px solid #ddd; border-radius: 6px; text-decoration: none; transition: all 0.3s;"
                    onmouseover="this.style.background='#f3f4f6'" onmouseout="this.style.background='white'">
                    ← Trước
                </a>
            @endif
            @for ($i = 1; $i <= $categories->lastPage(); $i++)
                @if ($i == $categories->currentPage())
                    <span
                        style="padding: 8px 12px; background: #3b82f6; color: white; border-radius: 6px; font-weight: bold;">
                        {{ $i }}
                    </span>
                @else
                    <a href="{{ $categories->url($i) }}"
                        style="padding: 8px 12px; background: white; color: #333; border: 1px solid #ddd; border-radius: 6px; text-decoration: none;"
                        onmouseover="this.style.background='#f3f4f6'" onmouseout="this.style.background='white'">
                        {{ $i }}
                    </a>
                @endif
            @endfor
            @if ($categories->hasMorePages())
                <a href="{{ $categories->nextPageUrl() }}"
                    style="padding: 8px 16px; background: white; color: #333; border: 1px solid #ddd; border-radius: 6px; text-decoration: none;"
                    onmouseover="this.style.background='#f3f4f6'" onmouseout="this.style.background='white'">
                    Sau →
                </a>
            @else
                <span
                    style="padding: 8px 16px; background: #e5e7eb; color: #9ca3af; border-radius: 6px; cursor: not-allowed;">
                    Sau →
                </span>
            @endif
        </div>

        {{-- Hiển thị thông tin --}}
        <div style="text-align: center; margin-top: 10px; color: #6b7280; font-size: 14px;">
            Hiển thị {{ $categories->firstItem() }} - {{ $categories->lastItem() }} trong tổng số
            {{ $categories->total() }}
            danh mục
        </div>
    @endif
@endsection
@push('scripts')
    <script src="{{ asset('backend/asset/js/admin-custom.js') }}"></script>
@endpush
