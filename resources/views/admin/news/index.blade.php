@extends('admin.layouts.main')
@section('title', 'Quản lý Tin tức')

@section('content')
    {{-- HEADER --}}
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-bold">Danh sách Tin tức</h2>
        <a href="{{ route('admin.news.create') }}" class="btn btn-primary text-lg">
            <i class="fas fa-plus"></i> Thêm mới bài viết
        </a>
    </div>

    {{-- FILTER FORM --}}
    <form action="{{ route('admin.news.index') }}" method="GET">
        <div class="filters flex flex-wrap gap-3 mb-4">
            {{-- Lọc Trạng thái --}}
            <select name="trang_thai" onchange="this.form.submit()" class="border p-2 rounded">
                <option value="">-- Tất cả trạng thái --</option>
                <option value="1" {{ request('trang_thai') == '1' ? 'selected' : '' }}>Hiển thị</option>
                <option value="0" {{ request('trang_thai') == '0' ? 'selected' : '' }}>Đang ẩn</option>
            </select>

            {{-- Tìm kiếm --}}
            <div class="d-flex">
                <input type="text" name="keyword" placeholder="Tìm theo tiêu đề..." class="border p-2 rounded-l w-full"
                    value="{{ request('keyword') }}">
                <button type="submit" class="btn btn-primary rounded-r">
                    <i class="fas fa-search"></i>
                </button>
            </div>

            {{-- Nút Hủy lọc --}}
            @if (request('keyword') || request('trang_thai') !== null)
                <a href="{{ route('admin.news.index') }}" class="btn btn-danger" title="Hủy lọc">
                    <i class="fas fa-times"></i> Hủy lọc
                </a>
            @endif
        </div>
    </form>

    {{-- TABLE DATA --}}
    <div class="overflow-x-auto">
        <table class="table w-full">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="p-4 text-left" width="5%">#</th>
                    <th class="p-4 text-left" width="10%">Hình ảnh</th>
                    <th class="p-4 text-left" width="35%">Tiêu đề / Tóm tắt</th>
                    <th class="p-4 text-left" width="15%">Danh mục</th>
                    <th class="p-4 text-center" width="10%">Lượt xem</th>
                    <th class="p-4 text-center" width="15%">Trạng thái</th>
                    <th class="p-4 text-center" width="10%">Hành động</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($news as $item)
                    <tr class="hover:bg-gray-50">
                        <td class="p-4 text-center">{{ $loop->iteration }}</td>

                        {{-- Hình ảnh --}}
                        <td class="p-4">
                            @if ($item->hinh_anh)
                                <img src="{{ asset($item->hinh_anh) }}"
                                    class="w-20 h-15 object-cover rounded border shadow-sm">
                            @else
                                <span class="text-xs text-gray-400 italic">No Image</span>
                            @endif
                        </td>

                        {{-- Tiêu đề & Tóm tắt --}}
                        <td class="p-4">
                            <div class="font-bold text-gray-800 mb-1 text-base">
                                {{ \Illuminate\Support\Str::limit($item->tieu_de, 60) }}
                            </div>
                            <div class="text-xs text-gray-500 line-clamp-2">
                                {{ \Illuminate\Support\Str::limit($item->tom_tat, 80) }}
                            </div>
                            @if ($item->noi_bat)
                                <span
                                    class="inline-block mt-2 px-2 py-0.5 text-xs font-bold text-yellow-700 bg-yellow-100 rounded border border-yellow-200">
                                    <i class="fas fa-star text-xs"></i> Nổi bật
                                </span>
                            @endif
                        </td>

                        {{-- Danh mục --}}
                        <td class="p-4">
                            <span
                                class="px-2 py-1 text-xs font-semibold text-blue-600 bg-blue-50 rounded border border-blue-100">
                                {{-- SỬA THÀNH: ten_danh_muc --}}
                                {{ $item->category->ten_danh_muc ?? 'Chưa phân loại' }}
                            </span>
                        </td>

                        {{-- Lượt xem --}}
                        <td class="p-4 text-center font-medium text-gray-600">
                            {{ number_format($item->luot_xem) }}
                        </td>

                        {{-- Trạng thái --}}
                        <td class="p-4 text-center">
                            @if ($item->trang_thai)
                                <span
                                    class="px-2 py-1 text-xs font-bold text-green-700 bg-green-100 rounded-full border border-green-200">
                                    Hiển thị
                                </span>
                            @else
                                <span
                                    class="px-2 py-1 text-xs font-bold text-gray-700 bg-gray-100 rounded-full border border-gray-200">
                                    Đang ẩn
                                </span>
                            @endif
                        </td>

                        {{-- Hành động --}}
                        <td class="p-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.news.edit', $item->id) }}" class="btn btn-sm btn-info text-white"
                                    title="Sửa">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="{{ route('admin.news.destroy', $item->id) }}" method="POST"
                                    onsubmit="return confirm('Bạn có chắc chắn muốn xóa bài viết này?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger text-white" title="Xóa">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-8 text-gray-500">
                            <div class="flex flex-col items-center">
                                <i class="far fa-newspaper text-4xl mb-3 text-gray-300"></i>
                                <p>Chưa có bài viết nào.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION CUSTOM (Giống trang Coupon) --}}
    @if (isset($news) && $news->count() > 0)
        <div class="mt-4" style="display: flex; justify-content: center; align-items: center; gap: 10px;">
            {{-- Nút Trước --}}
            @if ($news->onFirstPage())
                <span
                    style="padding: 8px 16px; background: #e5e7eb; color: #9ca3af; border-radius: 6px; cursor: not-allowed;">
                    ← Trước
                </span>
            @else
                <a href="{{ $news->previousPageUrl() }}"
                    style="padding: 8px 16px; background: white; color: #333; border: 1px solid #ddd; border-radius: 6px; text-decoration: none; transition: all 0.3s;"
                    onmouseover="this.style.background='#f3f4f6'" onmouseout="this.style.background='white'">
                    ← Trước
                </a>
            @endif

            {{-- Các số trang --}}
            @for ($i = 1; $i <= $news->lastPage(); $i++)
                @if ($i == $news->currentPage())
                    <span
                        style="padding: 8px 12px; background: #3b82f6; color: white; border-radius: 6px; font-weight: bold;">
                        {{ $i }}
                    </span>
                @else
                    <a href="{{ $news->url($i) }}"
                        style="padding: 8px 12px; background: white; color: #333; border: 1px solid #ddd; border-radius: 6px; text-decoration: none;"
                        onmouseover="this.style.background='#f3f4f6'" onmouseout="this.style.background='white'">
                        {{ $i }}
                    </a>
                @endif
            @endfor

            {{-- Nút Sau --}}
            @if ($news->hasMorePages())
                <a href="{{ $news->nextPageUrl() }}"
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

        {{-- Thông tin số lượng --}}
        <div style="text-align: center; margin-top: 10px; color: #6b7280; font-size: 14px;">
            Hiển thị {{ $news->firstItem() }} - {{ $news->lastItem() }} trong tổng số
            <span class="font-bold">{{ $news->total() }}</span> bài viết
        </div>
    @endif

@endsection
