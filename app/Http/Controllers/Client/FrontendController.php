<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Support\Facades\View;

class FrontendController extends Controller
{
    public function __construct()
    {
        // Logic này giữ nguyên: Chia sẻ Menu Category cho tất cả các trang
        $categories = Category::where('status', 1)
            ->whereNull('parent_id')
            ->with('childrenActive.childrenActive')
            ->orderBy('sort_order', 'ASC')
            ->get();

        View::share('categories', $categories);
    }
}