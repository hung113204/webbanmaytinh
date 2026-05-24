<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Pagination\Paginator;
use App\Models\Category;
use App\Models\Brand;
use App\Models\DanhMucTinTuc;
use App\Models\Post;
use App\Models\News;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrap();
       $menuCategories = Category::where('status', 1)->orderBy('sort_order', 'asc')->get();
        
        // Lấy thương hiệu (Nếu bạn đã làm bảng brands)
        // Nếu chưa có bảng Brand thì tạm thời bỏ dòng dưới
        $menuBrands = Brand::where('status', 1)->get(); 

        View::share('menuCategories', $menuCategories);
        View::share('menuBrands', $menuBrands);
        View::composer('*', function ($view) {
        $newsCategories = DanhMucTinTuc::where('trang_thai', 1)
            ->orderBy('thu_tu', 'asc') // Sắp xếp theo thứ tự bạn đã làm
            ->get();
        
        $view->with('newsCategories', $newsCategories);
        $globalRecentNews = News::where('trang_thai', 1)
                ->orderBy('created_at', 'DESC')
                ->take(4)
                ->get();
            $view->with('globalRecentNews', $globalRecentNews);
    });
    }
}