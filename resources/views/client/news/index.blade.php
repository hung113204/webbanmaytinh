@extends('client.layouts.master')

@section('title', 'Tin tức công nghệ mới nhất')

@section('contents')
    <style>
        /* --- BREADCRUMB STYLES --- */
        .breadcrumb-section .breadcrumb {
            display: flex;
            align-items: center;
            list-style: none;
            padding: 0;
            margin: 0;
            font-size: 14px;
            gap: 8px;
        }

        .breadcrumb-section .breadcrumb li {
            display: flex;
            align-items: center;
        }
        .breadcrumb-section .breadcrumb a {
            color: #666;
            text-decoration: none;
            transition: color 0.2s;
        }

        .breadcrumb-section .breadcrumb a:hover {
            color: #d70018;
        }

        .breadcrumb-section .breadcrumb span {
            color: #333;
            font-weight: 500;
        }

        /* --- MAIN WRAPPER --- */
        .news-page-wrapper {
            background-color: #fff;
            padding: 30px 0 60px 0;
        }

        .news-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }

        .news-layout {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 30px;
        }

        /* --- MAIN CONTENT AREA --- */
        .news-main-content {
            background: #fff;
        }

        /* Featured Post (Bài lớn đầu tiên) */
        .featured-post {
            position: relative;
            margin-bottom: 30px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .featured-post img {
            width: 100%;
            height: 450px;
            object-fit: cover;
            display: block;
        }

        .featured-post-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
            padding: 30px;
            color: #fff;
        }

        .featured-post-title {
            font-size: 26px;
            font-weight: 700;
            line-height: 1.3;
            margin: 0 0 10px 0;
            color: #fff;
            text-shadow: 0 2px 4px rgba(0,0,0,0.5);
        }

        .featured-post-title:hover {
            color: #4dabf7;
        }

        /* News List */
        .news-list-item {
            display: flex;
            gap: 20px;
            padding: 20px 0;
            border-bottom: 1px solid #f0f0f0;
            text-decoration: none;
            color: inherit;
            transition: all 0.3s;
        }

        .news-list-item:hover {
            background: #f8f9fa;
            padding-left: 10px;
            padding-right: 10px;
            margin-left: -10px;
            margin-right: -10px;
            border-radius: 8px;
        }

        .news-list-thumb {
            width: 200px;
            height: 130px;
            flex-shrink: 0;
            border-radius: 8px;
            overflow: hidden;
        }

        .news-list-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s;
        }

        .news-list-item:hover .news-list-thumb img {
            transform: scale(1.1);
        }

        .news-list-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .news-list-title {
            font-size: 18px;
            font-weight: 700;
            color: #333;
            line-height: 1.4;
            margin: 0 0 8px 0;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .news-list-item:hover .news-list-title {
            color: #1e88e5;
        }

        .news-list-excerpt {
            font-size: 14px;
            color: #666;
            line-height: 1.5;
            margin: 0 0 8px 0;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .news-list-meta {
            font-size: 13px;
            color: #999;
        }

        /* --- SIDEBAR --- */
        .news-sidebar {
            position: sticky;
            top: 20px;
            align-self: start;
        }

        .sidebar-section {
            background: #fff;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .sidebar-title {
            font-size: 16px;
            font-weight: 700;
            text-transform: uppercase;
            color: #333;
            margin: 0 0 20px 0;
            padding-bottom: 10px;
            border-bottom: 3px solid #1e88e5;
        }

        /* Sidebar - Hot News */
        .sidebar-hot-item {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px dashed #eee;
            text-decoration: none;
            color: inherit;
        }

        .sidebar-hot-item:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }

        .sidebar-hot-number {
            font-size: 24px;
            font-weight: 900;
            color: #e0e0e0;
            line-height: 1;
            min-width: 30px;
        }

        .sidebar-hot-content h4 {
            font-size: 14px;
            font-weight: 600;
            line-height: 1.4;
            margin: 0 0 5px 0;
            color: #333;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .sidebar-hot-item:hover h4 {
            color: #1e88e5;
        }

        .sidebar-hot-date {
            font-size: 12px;
            color: #999;
        }

        /* Sidebar - Promo Banner */
        .sidebar-promo {
            padding: 0;
            overflow: hidden;
        }

        .sidebar-promo img {
            width: 100%;
            height: auto;
            display: block;
            transition: transform 0.3s;
        }

        .sidebar-promo:hover img {
            transform: scale(1.05);
        }

        /* RESPONSIVE */
        @media (max-width: 992px) {
            .news-layout {
                grid-template-columns: 1fr;
            }

            .news-sidebar {
                position: relative;
                top: 0;
            }

            .featured-post img {
                height: 300px;
            }
        }

        @media (max-width: 768px) {
            .news-list-item {
                flex-direction: column;
            }

            .news-list-thumb {
                width: 100%;
                height: 200px;
            }

            .featured-post img {
                height: 250px;
            }
        }
    </style>
    {{-- BREADCRUMB --}}
    <div class="breadcrumb-section">
        <div class="container">
            <ul class="breadcrumb-content">
                <li><a href="{{ route('client.home') }}"><i class="ri-home-line"></i> Trang chủ</a></li>
                <span class="sep">/</span>
                @if(isset($category))
                    <li><span>{{ $category->ten_danh_muc }}</span></li>
                @else
                    <li><span>Tin tức</span></li> 
                @endif
            </ul>
        </div>
    </div>

    <div class="news-page-wrapper">
        <div class="news-container">
            <div class="news-layout">
                
                {{-- MAIN CONTENT --}}
                <div class="news-main-content">
                    @if($news->count() > 0)
                        <a href="{{ route('client.news.detail', $news->first()->slug) }}" class="featured-post">
                            <img src="{{ asset($news->first()->hinh_anh ?? 'frontend/images/no-image.jpg') }}" 
                                 alt="{{ $news->first()->tieu_de }}">
                            <div class="featured-post-overlay">
                                <h2 class="featured-post-title">{{ $news->first()->tieu_de }}</h2>
                                <div class="news-list-meta">
                                    <i class="far fa-clock"></i> {{ $news->first()->created_at->format('d-m-Y, H:i') }} |
                                    <i class="far fa-eye"></i> {{ $news->first()->luot_xem }} lượt xem
                                </div>
                            </div>
                        </a>
                        @foreach($news->skip(1) as $item)
                            <a href="{{ route('client.news.detail', $item->slug) }}" class="news-list-item">
                                <div class="news-list-thumb">
                                    <img src="{{ asset($item->hinh_anh ?? 'frontend/images/no-image.jpg') }}" 
                                         alt="{{ $item->tieu_de }}">
                                </div>
                                <div class="news-list-content">
                                    <h3 class="news-list-title">{{ $item->tieu_de }}</h3>
                                    @if($item->tom_tat)
                                        <p class="news-list-excerpt">{{ $item->tom_tat }}</p>
                                    @endif
                                    <div class="news-list-meta">
                                        {{ $item->created_at->format('d-m-Y, H:i') }} | 
                                        <i class="far fa-eye"></i> {{ $item->luot_xem }}
                                    </div>
                                </div>
                            </a>
                        @endforeach

                        {{-- Phân trang --}}
                        <div class="mt-4">
                            {{ $news->appends(request()->all())->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <p style="color: #999;">Chưa có bài viết nào.</p>
                        </div>
                    @endif
                </div>

                {{-- SIDEBAR --}}
                <aside class="news-sidebar">
                    
                    {{-- TIN NỔI BẬT --}}
                    <div class="sidebar-section">
                        <h3 class="sidebar-title">Tin nổi bật</h3>
                        @if(isset($hotNews) && $hotNews->count() > 0)
                            @foreach($hotNews->take(4) as $index => $hot)
                                <a href="{{ route('client.news.detail', $hot->slug) }}" class="sidebar-hot-item">
                                    <div class="sidebar-hot-number">{{ $index + 1 }}</div>
                                    <div class="sidebar-hot-content">
                                        <h4>{{ $hot->tieu_de }}</h4>
                                        <span class="sidebar-hot-date">{{ $hot->created_at->format('d-m-Y') }}</span>
                                    </div>
                                </a>
                            @endforeach
                        @endif
                    </div>

                    {{-- TIN KHUYẾN MÃI --}}
                    @if(isset($promoNews) && $promoNews)
                        <div class="sidebar-section sidebar-promo">
                            <a href="{{ route('client.news.detail', $promoNews->slug) }}">
                                <img src="{{ asset($promoNews->hinh_anh ?? 'frontend/images/no-image.jpg') }}" 
                                     alt="{{ $promoNews->tieu_de }}">
                            </a>
                        </div>
                    @endif

                    {{-- TIN KHUYẾN MÃI --}}
                    @if(isset($hotNews) && $hotNews->count() > 4)
                        @foreach($hotNews->skip(4)->take(2) as $item)
                            <div class="sidebar-section sidebar-promo">
                                <a href="{{ route('client.news.detail', $item->slug) }}">
                                    <img src="{{ asset($item->hinh_anh ?? 'frontend/images/no-image.jpg') }}" 
                                         alt="{{ $item->tieu_de }}">
                                </a>
                            </div>
                        @endforeach
                    @endif
                </aside>
            </div>
        </div>
    </div>
@endsection