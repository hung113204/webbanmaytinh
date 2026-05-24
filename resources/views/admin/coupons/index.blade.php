@extends('admin.layouts.main')
@section('title', 'Quản lý Mã giảm giá')

@section('content')
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-bold">Danh sách mã giảm giá</h2>
        <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Thêm mã mới
        </a>
    </div>

    {{-- FORM FILTER --}}
    <form action="{{ route('admin.coupons.index') }}" method="GET" >
        <div class="filters flex flex-wrap gap-3">
            {{-- Loại giảm giá --}}
            <select name="loai" onchange="this.form.submit()" class="border p-2 rounded">
                <option value="">-- Tất cả loại --</option>
                <option value="percent" {{ request('loai') == 'percent' ? 'selected' : '' }}>Phần trăm (%)</option>
                <option value="fixed" {{ request('loai') == 'fixed' ? 'selected' : '' }}>Số tiền (VNĐ)</option>
            </select>

            {{-- Trạng thái --}}
            <select name="trang_thai" onchange="this.form.submit()" class="border p-2 rounded">
                <option value="">-- Tất cả trạng thái --</option>
                <option value="1" {{ request('trang_thai') === '1' ? 'selected' : '' }}>Đang hoạt động</option>
                <option value="0" {{ request('trang_thai') === '0' ? 'selected' : '' }}>Đang tắt</option>
            </select>

            {{-- Tìm kiếm --}}
            <div class="d-flex ">
                <input type="text" name="keyword" placeholder="Nhập mã code..." class="border p-2 rounded-l w-full"
                    value="{{ request('keyword') }}">
                <button type="submit" class="btn btn-primary rounded-r">
                    <i class="fas fa-search"></i>
                </button>
            </div>

            {{-- Xóa lọc --}}
            @if (request('keyword') || request('loai') || request('trang_thai') !== null)
                <a href="{{ route('admin.coupons.index') }}" class="btn btn-danger" title="Hủy lọc">
                    <i class="fas fa-times"></i> Hủy lọc
                </a>
            @endif
        </div>
    </form>

    {{-- TABLE --}}
    <div class="overflow-x-auto ">
        <table class="table w-full">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="p-4 text-left">#</th>
                    <th class="p-4 text-left">Mã Code</th>
                    <th class="p-4 text-left">Loại & Giá trị</th>
                    <th class="p-4 text-center">Số lượng</th>
                    <th class="p-4 text-center">Đã dùng</th>
                    <th class="p-4 text-left">Thời gian hiệu lực</th>
                    <th class="p-4 text-center">Trạng thái</th>
                    <th class="p-4 text-center">Hành động</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($coupons as $item)
                    <tr class="hover:bg-gray-50">
                        <td class="p-4 text-center">{{ $loop->iteration }}</td>

                        <td class="p-4">
                            <span class="font-mono font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded">
                                {{ $item->ma_code }}
                            </span>
                        </td>

                        <td class="p-4">
                            <div class="font-bold text-gray-800">
                                {{ number_format($item->gia_tri_giam) }} 
                                {{ $item->loai_giam_gia == 'percent' ? '%' : '₫' }}
                            </div>
                            <div class="text-xs text-gray-500">
                                {{ $item->loai_giam_gia == 'percent' ? 'Giảm theo %' : 'Giảm tiền trực tiếp' }}
                            </div>
                        </td>

                        <td class="p-4 text-center font-medium">{{ number_format($item->so_luong) }}</td>
                        <td class="p-4 text-center text-gray-500">{{ number_format($item->da_su_dung) }}</td>

                        <td class="p-4 text-sm text-gray-600">
                            <div class="flex items-center gap-2">
                                <i class="far fa-calendar-alt text-gray-400"></i>
                                {{ $item->ngay_bat_dau->format('d/m/Y') }} - {{ $item->ngay_ket_thuc->format('d/m/Y') }}
                            </div>
                        </td>

                        <td class="p-4 text-center">
                            @if ($item->conHieuLuc())
                                <span class="px-2 py-1 text-xs font-bold text-green-700 bg-green-100 rounded-full border border-green-200">
                                    Hoạt động
                                </span>
                            @else
                                <span class="px-2 py-1 text-xs font-bold text-red-700 bg-red-100 rounded-full border border-red-200">
                                    Ngừng/Hết hạn
                                </span>
                            @endif
                        </td>

                        <td class="p-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                {{-- Nút Sửa --}}
                                <a href="{{ route('admin.coupons.edit', $item->id) }}" class="btn btn-sm btn-info text-white" title="Sửa">
                                    <i class="fas fa-edit"></i>
                                </a>

                                {{-- Form Xóa --}}
                                <form action="{{ route('admin.coupons.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa mã này?');">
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
                        <td colspan="8" class="text-center py-8 text-gray-500">
                            <div class="flex flex-col items-center">
                                <i class="fas fa-ticket-alt text-4xl mb-3 text-gray-300"></i>
                                <p>Chưa có mã giảm giá nào.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

   @if (isset($coupons))
        <div class="mt-4" style="display: flex; justify-content: center; align-items: center; gap: 10px;">
            {{-- Nút Trước --}}
            @if ($coupons->onFirstPage())
                <span
                    style="padding: 8px 16px; background: #e5e7eb; color: #9ca3af; border-radius: 6px; cursor: not-allowed;">
                    ← Trước
                </span>
            @else
                <a href="{{ $coupons->previousPageUrl() }}"
                    style="padding: 8px 16px; background: white; color: #333; border: 1px solid #ddd; border-radius: 6px; text-decoration: none; transition: all 0.3s;"
                    onmouseover="this.style.background='#f3f4f6'" onmouseout="this.style.background='white'">
                    ← Trước
                </a>
            @endif

            {{-- Các số trang --}}
            @for ($i = 1; $i <= $coupons->lastPage(); $i++)
                @if ($i == $coupons->currentPage())
                    <span
                        style="padding: 8px 12px; background: #3b82f6; color: white; border-radius: 6px; font-weight: bold;">
                        {{ $i }}
                    </span>
                @else
                    <a href="{{ $coupons->url($i) }}"
                        style="padding: 8px 12px; background: white; color: #333; border: 1px solid #ddd; border-radius: 6px; text-decoration: none;"
                        onmouseover="this.style.background='#f3f4f6'" onmouseout="this.style.background='white'">
                        {{ $i }}
                    </a>
                @endif
            @endfor

            {{-- Nút Sau --}}
            @if ($coupons->hasMorePages())
                <a href="{{ $coupons->nextPageUrl() }}"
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

        {{-- Hiển thị thông tin số lượng --}}
        <div style="text-align: center; margin-top: 10px; color: #6b7280; font-size: 14px;">
            Hiển thị {{ $coupons->firstItem() }} - {{ $coupons->lastItem() }} trong tổng số
            <span class="font-bold">{{ $coupons->total() }}</span>
            đơn hàng
        </div>
    @endif
@endsection