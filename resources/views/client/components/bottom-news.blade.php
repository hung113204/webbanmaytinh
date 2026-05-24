@if(isset($globalRecentNews) && count($globalRecentNews) > 0)
<section class="section-news-bottom" style="margin-top: 50px; margin-bottom: 50px;">
    <div class="container">
        <div class="news-heading-wrapper" style="border-bottom: 2px solid #eee; margin-bottom: 20px; position: relative;">
            <h3 style="color: #007bff; text-transform: uppercase; font-size: 18px; font-weight: 700; display: inline-block; border-bottom: 2px solid #007bff; margin: 0; padding-bottom: 10px; position: relative; top: 2px;">
                TIN TỨC CÔNG NGHỆ MỚI
            </h3>
        </div>

        <div class="row custom-news-row">
            @foreach($globalRecentNews as $news)
            <div class="col-md-3 col-6 mb-4 custom-news-col">
                <div class="news-item-card">
                    <a href="{{ route('client.news.detail', $news->slug) }}" class="d-block mb-2 overflow-hidden">
                        <img src="{{ asset($news->hinh_anh) }}" 
                             alt="{{ $news->tieu_de }}" 
                             class="img-fluid w-100" 
                             style="height: 160px; object-fit: cover; transition: transform 0.3s ease;">
                    </a>

                    <div class="news-meta" style="font-size: 13px; color: #888; margin-bottom: 5px;">
                        {{ \Carbon\Carbon::parse($news->created_at)->format('d-m-Y, h:i a') }}
                    </div>

                    <h5 class="news-title" style="font-size: 15px; line-height: 1.4; margin: 0; font-weight: 600;">
                        <a href="{{ route('client.news.detail', $news->slug) }}" 
                           style="color: #333; text-decoration: none; transition: color 0.2s;">
                            {{ Str::limit($news->tieu_de, 55) }}
                        </a>
                    </h5>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<style>
   .section-news-bottom {
    margin-top: 50px;
    margin-bottom: 50px;
    padding: 0 15px;
}

/* Header với tiêu đề */
.news-heading-wrapper {
    border-bottom: 3px solid #eee;
    margin-bottom: 30px;
    position: relative;
    padding-bottom: 0;
}

.news-heading-wrapper h3 {
    color: #007bff;
    text-transform: uppercase;
    font-size: 20px;
    font-weight: 800;
    display: inline-block;
    border-bottom: 3px solid #007bff;
    margin: 0;
    padding: 0 15px 12px 0;
    position: relative;
    top: 3px;
    letter-spacing: 0.5px;
}

/* Grid layout cho các tin tức */
.section-news-bottom .row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin: 0;
}

/* Card tin tức */
.news-item-card {
    background: transparent;
    overflow: hidden;
    height: 100%;
    display: flex;
    flex-direction: column;
}

/* Khung ảnh */
.news-item-card > a {
    display: block;
    position: relative;
    overflow: hidden;
    background: #f8f9fa;
}

.news-item-card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

/* Phần nội dung */
.news-content-wrapper {
    padding: 15px 0;
    display: flex;
    flex-direction: column;
    flex: 1;
}

/* Meta (ngày tháng) */
.news-meta {
    font-size: 12px;
    color: #999;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.news-meta i {
    color: #007bff;
    font-size: 13px;
}

/* Tiêu đề tin */
.news-title {
    font-size: 15px;
    line-height: 1.5;
    margin: 0;
    font-weight: 700;
    flex: 1;
}

.news-title a {
    color: #333;
    text-decoration: none;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.news-title a:hover {
    color: #007bff;
}

/* Badge "MỚI" (tùy chọn) */
.news-badge {
    position: absolute;
    top: 12px;
    right: 12px;
    background: linear-gradient(135deg, #ff6b6b, #ee5a6f);
    color: white;
    font-size: 10px;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 20px;
    text-transform: uppercase;
    z-index: 2;
    box-shadow: 0 4px 10px rgba(255, 107, 107, 0.4);
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.05);
    }
}

/* Tablet */
@media (max-width: 1024px) {
    .section-news-bottom .row {
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
    }

    .news-item-card img {
        height: 180px;
    }
}

/* Mobile lớn */
@media (max-width: 768px) {
    .section-news-bottom {
        margin-top: 30px;
        margin-bottom: 30px;
    }

    .section-news-bottom .row {
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }

    .news-heading-wrapper h3 {
        font-size: 16px;
        padding-bottom: 10px;
    }

    .news-item-card img {
        height: 150px;
    }

    .news-content-wrapper {
        padding: 12px;
    }

    .news-title {
        font-size: 13px;
    }

    .news-meta {
        font-size: 11px;
    }
}

/* Mobile nhỏ */
@media (max-width: 480px) {
    .section-news-bottom .row {
        grid-template-columns: 1fr;
        gap: 15px;
    }

    .news-item-card img {
        height: 200px;
    }
}

/* Animation khi load trang */
.news-item-card {
    animation: fadeInUp 0.6s ease-out backwards;
}

.news-item-card:nth-child(1) { animation-delay: 0.1s; }
.news-item-card:nth-child(2) { animation-delay: 0.2s; }
.news-item-card:nth-child(3) { animation-delay: 0.3s; }
.news-item-card:nth-child(4) { animation-delay: 0.4s; }

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
@endif