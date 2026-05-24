@extends('admin.layouts.main')
@section('title', 'Quản lý Flash Sale')

@section('content')
    {{-- Header --}}
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-bold">Danh sách Flash Sale</h2>
        <a href="{{ route('admin.flashsale.create') }}" class="btn btn-primary text-lg">
            <i class="fas fa-plus"></i> Tạo chiến dịch mới
        </a>
    </div>

    {{-- Thông báo --}}
    @if(session('success'))
        <div class="alert alert-success mb-3">{{ session('success') }}</div>
    @endif

    {{-- Table --}}
    <div class="overflow-x-auto">
        <table class="table">
            <thead>
                <tr>
                    <th style="width: 50px;">ID</th>
                    <th>Tên chiến dịch</th>
                    <th>Thời gian diễn ra</th>
                    <th class="text-center">Trạng thái</th>
                    <th class="text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @if (isset($campaigns) && count($campaigns) > 0)
                    @foreach ($campaigns as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td>
                                <span class="font-semibold text-primary">{{ $item->name }}</span>
                            </td>
                            
                            {{-- Thời gian --}}
                            <td>
                                <div style="display: flex; flex-direction: column; gap: 4px; font-size: 0.9em;">
                                    <span style="color: #059669;">
                                        <i class="far fa-clock"></i> Bắt đầu: {{ date('d/m/Y H:i', strtotime($item->start_time)) }}
                                    </span>
                                    <span style="color: #dc2626;">
                                        <i class="fas fa-history"></i> Kết thúc: {{ date('d/m/Y H:i', strtotime($item->end_time)) }}
                                    </span>
                                </div>
                            </td>
                            <td class="text-center">
                                @if($item->status == 'active')
                                    <span class="badge" style="background: #dcfce7; color: #166534; padding: 6px 12px; border-radius: 999px;">
                                        Đang chạy
                                    </span>
                                @elseif($item->status == 'draft')
                                    <span class="badge" style="background: #f3f4f6; color: #4b5563; padding: 6px 12px; border-radius: 999px;">
                                        Bản nháp
                                    </span>
                                @elseif($item->status == 'finished')
                                    <span class="badge" style="background: #374151; color: #fff; padding: 6px 12px; border-radius: 999px;">
                                        Đã kết thúc
                                    </span>
                                @else
                                    <span class="badge" style="background: #fee2e2; color: #991b1b; padding: 6px 12px; border-radius: 999px;">
                                        Tạm dừng
                                    </span>
                                @endif
                            </td>

                            {{-- Hành động --}}
                            <td class="text-center space-x-1">
                                <a href="{{ route('admin.flashsale.show', $item->id) }}" class="btn btn-sm btn-info" 
                                   title="Quản lý sản phẩm" style="background-color: #0ea5e9; border: none;">
                                    <i class="fas fa-cogs"></i>
                                </a>

                                {{-- Nút sửa --}}
                                <a href="{{ route('admin.flashsale.edit', $item->id) }}" class="btn btn-sm btn-info"
                                    title="Chỉnh sửa">
                                    <i class="fas fa-edit"></i>
                                </a>

                                {{-- Nút xóa --}}
                                <form action="{{ route('admin.flashsale.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa chiến dịch này không?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Xóa">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="5" class="text-center py-4 text-gray-500">Chưa có chương trình Flash Sale nào.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    {{-- Phân trang (Giống mẫu Category) --}}
    @if (isset($campaigns) && $campaigns->total() > 0)
        <div class="mt-4" style="display: flex; justify-content: center; align-items: center; gap: 10px;">
            {{-- Nút Trước --}}
            @if ($campaigns->onFirstPage())
                <span style="padding: 8px 16px; background: #e5e7eb; color: #9ca3af; border-radius: 6px; cursor: not-allowed;">
                    ← Trước
                </span>
            @else
                <a href="{{ $campaigns->previousPageUrl() }}"
                    style="padding: 8px 16px; background: white; color: #333; border: 1px solid #ddd; border-radius: 6px; text-decoration: none; transition: all 0.3s;"
                    onmouseover="this.style.background='#f3f4f6'" onmouseout="this.style.background='white'">
                    ← Trước
                </a>
            @endif
            @for ($i = 1; $i <= $campaigns->lastPage(); $i++)
                @if ($i == $campaigns->currentPage())
                    <span style="padding: 8px 12px; background: #3b82f6; color: white; border-radius: 6px; font-weight: bold;">
                        {{ $i }}
                    </span>
                @else
                    <a href="{{ $campaigns->url($i) }}"
                        style="padding: 8px 12px; background: white; color: #333; border: 1px solid #ddd; border-radius: 6px; text-decoration: none;"
                        onmouseover="this.style.background='#f3f4f6'" onmouseout="this.style.background='white'">
                        {{ $i }}
                    </a>
                @endif
            @endfor
            @if ($campaigns->hasMorePages())
                <a href="{{ $campaigns->nextPageUrl() }}"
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
        <div style="text-align: center; margin-top: 10px; color: #6b7280; font-size: 14px;">
            Hiển thị {{ $campaigns->firstItem() }} - {{ $campaigns->lastItem() }} trong tổng số
            {{ $campaigns->total() }} chiến dịch
        </div>
    @endif
@endsection