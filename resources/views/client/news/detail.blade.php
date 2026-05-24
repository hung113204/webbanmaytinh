@extends('client.layouts.master')

{{-- Tiêu đề tab trình duyệt --}}
@section('title', $post->tieu_de)

@section('contents')

{{-- 1. THANH ĐIỀU HƯỚNG (BREADCRUMB) --}}
<div class="breadcrumb-section" style="background: #f5f5f5; padding: 10px 0; margin-bottom: 20px;">
    <div class="conmymenu">
        <ul class="breadcrumb" style="display: flex; gap: 10px; list-style: none; padding: 0; margin: 0; font-size: 14px;">
            <li><a href="/" style="text-decoration: none; color: #666;"><i class="ri-home-line"></i>Trang chủ</a></li>
            @if($post->category)
                <li>
                    <a href="{{ route('client.news.category', $post->category->slug) }}" style="text-decoration: none; color: #666;">
                        {{ $post->category->ten_danh_muc }}
                    </a>
                </li>
            @endif
            <li style="color: #333; font-weight: 500;">{{ Str::limit($post->tieu_de, 40) }}</li>
        </ul>
    </div>
</div>

{{-- 2. NỘI DUNG BÀI VIẾT --}}
<section class="news-detail-section" style="padding-bottom: 50px;">
    <div class="conmymenu">
        <div class="row" style="display: flex; flex-wrap: wrap;">
            
            {{-- CỘT TRÁI: NỘI DUNG CHÍNH (Chiếm 70-75%) --}}
            <div class="col-left" style="width: 75%; padding-right: 30px;">
                
                {{-- Tiêu đề bài viết --}}
                <h1 class="post-title" style="font-size: 28px; font-weight: bold; color: #333; margin-bottom: 10px; line-height: 1.4;">
                    {{ $post->tieu_de }}
                </h1>

                {{-- Thông tin phụ (Ngày đăng, view) --}}
                <div class="post-meta" style="color: #888; font-size: 13px; margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 15px;">
                    <span style="margin-right: 15px;">
                        <i class="fas fa-calendar-alt"></i> 
                        {{ \Carbon\Carbon::parse($post->created_at)->format('d/m/Y H:i') }}
                    </span>
                    <span style="margin-right: 15px;">
                        <i class="fas fa-eye"></i> {{ number_format($post->luot_xem) }} lượt xem
                    </span>
                    @if($post->category)
                    <span>
                        <i class="fas fa-folder"></i> {{ $post->category->ten_danh_muc }}
                    </span>
                    @endif
                </div>

                {{-- Tóm tắt (In đậm) --}}
                @if($post->tom_tat)
                <div class="post-summary" style="font-weight: 600; font-size: 16px; color: #444; margin-bottom: 20px; font-style: italic; background: #f9f9f9; padding: 15px; border-left: 4px solid #d70018;">
                    {{ $post->tom_tat }}
                </div>
                @endif

                {{-- NỘI DUNG CHI TIẾT (Quan trọng: Dùng {!! !!} để hiển thị HTML từ CKEditor) --}}
                <div class="post-content article-content">
                    {!! $post->noi_dung !!}
                </div>
                
            </div>

            {{-- CỘT PHẢI: BÀI LIÊN QUAN / SIDEBAR (Chiếm 25-30%) --}}
            <div class="col-right" style="width: 25%;">
                <div class="sidebar-box" style="border: 1px solid #eee; border-radius: 8px; padding: 15px;">
                    <h3 style="font-size: 18px; font-weight: bold; border-bottom: 2px solid #d70018; padding-bottom: 10px; margin-bottom: 15px;">
                        BÀI VIẾT LIÊN QUAN
                    </h3>

                    <div class="related-list">
                        @if($relatedNews->count() > 0)
                            @foreach($relatedNews as $item)
                            <div class="related-item" style="display: flex; gap: 10px; margin-bottom: 15px; border-bottom: 1px dashed #eee; padding-bottom: 15px;">
                                <div class="img" style="width: 80px; flex-shrink: 0;">
                                    <a href="{{ route('client.news.detail', $item->slug) }}">
                                        <img src="{{ asset($item->hinh_anh ? $item->hinh_anh : 'frontend/images/no-image.jpg') }}" 
                                             alt="{{ $item->tieu_de }}" 
                                             style="width: 100%; height: 60px; object-fit: cover; border-radius: 4px;">
                                    </a>
                                </div>
                                <div class="info">
                                    <h4 style="font-size: 14px; margin: 0; line-height: 1.3;">
                                        <a href="{{ route('client.news.detail', $item->slug) }}" style="text-decoration: none; color: #333; font-weight: 500;">
                                            {{ Str::limit($item->tieu_de, 45) }}
                                        </a>
                                    </h4>
                                    <span style="font-size: 11px; color: #999;">{{ $item->created_at->format('d/m/Y') }}</span>
                                </div>
                            </div>
                            @endforeach
                        @else
                            <p style="font-size: 13px; color: #666;">Chưa có bài viết liên quan.</p>
                        @endif
                    </div>
                </div>

                {{-- Banner Quảng cáo từ Backend (Nếu có) --}}
                @if(isset($promotionalBanner) && $promotionalBanner)
                <div class="sidebar-banner mt-3" style="margin-top: 20px;">
                    <a href="{{ $promotionalBanner->link ?? '#' }}" style="display: block; text-decoration: none;">
                        <img src="{{ asset($promotionalBanner->image) }}" 
                             alt="{{ $promotionalBanner->name ?? 'Banner' }}" 
                             style="width: 100%; border-radius: 8px; height: auto;">
                    </a>
                </div>
                @endif
            </div>

        </div>
    </div>
</section>

{{-- CSS Bổ sung riêng cho trang bài viết để ảnh trong bài không bị vỡ --}}
<style>
    /* CSS cho nội dung bài viết */
    .article-content {
        font-size: 16px;
        line-height: 1.6;
        color: #333;
    }
    .article-content p {
        margin-bottom: 15px;
    }
    /* Đảm bảo ảnh trong bài viết không bị tràn khung */
    .article-content img {
        max-width: 100% !important;
        height: auto !important;
        display: block;
        margin: 10px auto;
        border-radius: 5px;
    }
    .article-content h2, .article-content h3 {
        font-weight: bold;
        margin-top: 20px;
        margin-bottom: 10px;
        color: #d70018;
    }
    .article-content ul, .article-content ol {
        margin-left: 20px;
        margin-bottom: 15px;
    }

    /* Responsive Mobile */
    @media (max-width: 768px) {
        .col-left { width: 100% !important; padding-right: 0 !important; }
        .col-right { width: 100% !important; margin-top: 30px; }
        .post-title { font-size: 22px !important; }
    }
</style>

@endsection