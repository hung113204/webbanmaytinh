<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\News;
use App\Models\DanhMucTinTuc; 
use App\Models\Slider;
use Illuminate\Support\Facades\DB;

class NewsController extends FrontendController
{
    public function __construct()
    {
        // Giữ nguyên construct của cha (nếu có logic chung)
        parent::__construct();
    }

    // 1. TRANG CHỦ TIN TỨC
    public function index()
{
    // 1. Lấy danh sách danh mục (Để hiển thị các Tab trên cùng)
    $newsCategories = DanhMucTinTuc::where('trang_thai', 1)->orderBy('thu_tu', 'asc')->get();
    $news = News::where('trang_thai', 1)->orderBy('created_at', 'desc')->paginate(6);
    $hotNews = News::where('trang_thai', 1)->orderBy('luot_xem', 'desc')->take(5)->get();
    $promoNews = News::whereHas('category', function($q) {
        $q->where('slug', 'like', '%khuyen-mai%'); 
    })->where('trang_thai', 1)->latest()->first();
    
    if (!$promoNews) {
        $promoNews = News::where('trang_thai', 1)->latest()->first();
    }

    return view('client.news.index', compact('news', 'hotNews', 'newsCategories', 'promoNews'));
}
    // 2. XEM THEO DANH MỤC (Đã sửa logic)
    public function showByCategory($slug)
{
    $category = DanhMucTinTuc::where('slug', $slug)->where('trang_thai', 1)->firstOrFail();

    $news = News::where('id_danh_muc_tin_tuc', $category->id)
                ->where('trang_thai', 1)
                ->orderBy('created_at', 'desc')
                ->paginate(9);

    // ĐỔI TÊN BIẾN: $categories -> $newsCategories
    $newsCategories = DanhMucTinTuc::where('trang_thai', 1)->orderBy('thu_tu', 'asc')->get();

    $hotNews = News::where('trang_thai', 1)->orderBy('luot_xem', 'desc')->take(5)->get();

    return view('client.news.index', compact('news', 'category', 'hotNews', 'newsCategories'));
}

    // 3. CHI TIẾT BÀI VIẾT
    public function detail($slug)
    {
        $post = News::where('slug', $slug)->where('trang_thai', 1)->firstOrFail(); 

        $post->increment('luot_xem');
        $relatedNews = News::where('id_danh_muc_tin_tuc', $post->id_danh_muc_tin_tuc)
            ->where('id', '!=', $post->id) 
            ->where('trang_thai', 1)
            ->orderBy('created_at', 'desc')
            ->take(4) 
            ->get();
        $hotNews = News::where('trang_thai', 1)->orderBy('luot_xem', 'desc')->take(5)->get();
        $promotionalBanner = Slider::where('status', 1)
            ->where('position', 'news-sidebar') // Vị trí banner sidebar tin tức
            ->orderBy('sort_order', 'asc')
            ->first();

        return view('client.news.detail', compact('post', 'relatedNews', 'hotNews', 'promotionalBanner'));
    }
}