@extends('admin.layouts.main')
@section('title', 'Quản lý Danh mục Tin tức')

@section('content')
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-bold">Danh sách Danh mục Tin tức</h2>
        <a href="{{ route('admin.danhmuctintuc.create') }}"class="btn btn-primary text-lg">
            <i class="fas fa-plus"></i> Thêm mới danh mục bài viết
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="table w-full">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Tên danh mục</th>
                    <th>Danh mục cha</th>
                    <th class="text-center">Slug</th>
                    <th class="text-center">Thứ tự</th>
                    <th class="text-center">Trạng thái</th>
                    <th>Ngày tạo</th>
                    <th class="text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @if (isset($danhMucs) && count($danhMucs) > 0)
                    @foreach ($danhMucs as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td class="font-semibold">{{ $item->ten_danh_muc }}</td>
                            <td>
                                @if ($item->parent)
                                    <span class="badge badge-info"
                                        style="background: #e0f2fe; color: #0284c7; padding: 5px 10px; border-radius: 4px;">
                                        {{ $item->parent->ten_danh_muc }}
                                    </span>
                                @else
                                    <span style="color: #999; font-style: italic;">--- Gốc ---</span>
                                @endif
                            </td>
                            <td class="text-center text-gray-500">{{ $item->slug }}</td>
                            <td class="text-center">{{ $item->thu_tu }}</td>
                            
                            {{-- Cột Trạng thái --}}
                            <td class="text-center py-4">
                                {{-- Lưu ý: Nếu muốn dùng JS toggle như mẫu, bạn cần route API update status. 
                                     Ở đây mình hiển thị badge tĩnh cho an toàn, hoặc bạn giữ nguyên input checkbox nếu đã có JS xử lý --}}
                                @if($item->trang_thai == 1)
                                    <span class="text-green-600 font-bold">Hiển thị</span>
                                @else
                                    <span class="text-red-600">Đang ẩn</span>
                                @endif
                            </td>

                            <td>{{ $item->created_at ? $item->created_at->format('d/m/Y') : 'N/A' }}</td>
                            
                            {{-- Cột Hành động --}}
                            <td class="text-center space-x-1">
                                <a href="{{ route('admin.danhmuctintuc.edit', $item->id) }}" class="btn btn-sm btn-info" title="Chỉnh sửa">
                                    <i class="fas fa-edit"></i>
                                </a>
                                
                                {{-- Form xóa (Dùng form submit chuẩn Laravel) --}}
                                <form action="{{ route('admin.danhmuctintuc.destroy', $item->id) }}" method="POST" style="display:inline-block" 
                                      onsubmit="return confirm('Bạn có chắc chắn muốn xóa danh mục này?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="8" class="text-center py-4">Chưa có dữ liệu danh mục.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
    @if (isset($danhMucs) && $danhMucs->hasPages())
        <div class="mt-4 flex justify-center items-center gap-2">
            {{-- Nút Trước --}}
            @if ($danhMucs->onFirstPage())
                <span class="px-4 py-2 bg-gray-200 text-gray-400 rounded cursor-not-allowed">← Trước</span>
            @else
                <a href="{{ $danhMucs->previousPageUrl() }}" class="px-4 py-2 bg-white border rounded hover:bg-gray-100">← Trước</a>
            @endif

            {{-- Các số trang --}}
            @foreach ($danhMucs->getUrlRange(1, $danhMucs->lastPage()) as $page => $url)
                @if ($page == $danhMucs->currentPage())
                    <span class="px-3 py-2 bg-blue-500 text-white rounded font-bold">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="px-3 py-2 bg-white border rounded hover:bg-gray-100">{{ $page }}</a>
                @endif
            @endforeach

            {{-- Nút Sau --}}
            @if ($danhMucs->hasMorePages())
                <a href="{{ $danhMucs->nextPageUrl() }}" class="px-4 py-2 bg-white border rounded hover:bg-gray-100">Sau →</a>
            @else
                <span class="px-4 py-2 bg-gray-200 text-gray-400 rounded cursor-not-allowed">Sau →</span>
            @endif
        </div>
        
        <div class="text-center mt-2 text-gray-500 text-sm">
            Hiển thị {{ $danhMucs->firstItem() }} - {{ $danhMucs->lastItem() }} trong tổng số {{ $danhMucs->total() }} bản ghi
        </div>
    @endif

@endsection