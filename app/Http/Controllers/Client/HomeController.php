<?php

namespace App\Http\Controllers\Client;

use App\Models\Slider;
use App\Models\Brand;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\FlashSaleCampaign;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class HomeController extends FrontendController
{
    public function __construct()
    {
        parent::__construct();
    }

    // 1. TRANG CHỦ
    public function index()
    {
        // Lấy Slider & Banner
        $allSliders = Slider::whereNull('category_id')->where('status', 1)->orderBy('sort_order', 'ASC')->get();
        $sliderMain = $allSliders->where('position', 'main');
        $bannerTop = $allSliders->where('position', 'right_top')->first();
        $bannerBottom = $allSliders->where('position', 'right_bottom')->first();
        $flashSale = FlashSaleCampaign::where('status', 'active')
            ->where('start_time', '<=', Carbon::now())
            ->where('end_time', '>=', Carbon::now())
            ->with([
                'items' => function ($query) {
                    // Lấy kèm sản phẩm, sắp xếp theo vị trí ưu tiên
                    $query->orderBy('position', 'asc')->with('product');
                },
            ])
            ->first();

        // Lấy Hãng
        $brands = Brand::where('status', 1)->get();

        // Lấy Sản phẩm mới
        $newProducts = Product::where('trang_thai', 1)->orderBy('created_at', 'DESC')->take(10)->get();

        // Lấy Sản phẩm Sale
        $saleProducts = Product::where('trang_thai', 1)->where('gia_khuyen_mai', '>', 0)->whereColumn('gia_khuyen_mai', '<', 'gia_ban')->orderBy('created_at', 'ASC')->take(10)->get();

        // Sản phẩm nổi bật
        $featureProducts = Product::where('trang_thai', 1)->orderBy('id', 'DESC')->take(10)->get();
        $viewedProducts = collect(); // Tạo mảng rỗng mặc định
        $viewedIds = Session::get('viewed_products', []); // Lấy ID từ session

        if (!empty($viewedIds)) {
            $unsortedProducts = Product::whereIn('id', $viewedIds)->where('trang_thai', 1)->get();
            $viewedProducts = $unsortedProducts->sortBy(function ($model) use ($viewedIds) {
                return array_search($model->id, $viewedIds);
            });
        }
        $catSlugs = ['laptop-gaming', 'laptop-mong-nhe-cao-cap', 'macbook', 'hoc-tap-van-phong', 'laptop-do-hoa', 'laptop-like-new'];

        // 2. Lấy danh mục Cha kèm theo danh mục Con (children)
        $homepageCategories = Category::whereIn('slug', $catSlugs)
            ->where('status', 1)
            ->where('is_featured', 1)
            ->with('children.children') 
            ->get()
            ->sortBy(function ($model) use ($catSlugs) {
                return array_search($model->slug, $catSlugs);
            });

        // 3. Vòng lặp lấy sản phẩm từ cả Cha + Con + Cháu
        foreach ($homepageCategories as $cat) {
            // Gom ID của chính nó
            $catIds = [$cat->id];
            foreach ($cat->children as $child) {
                $catIds[] = $child->id;
                foreach ($child->children as $grandChild) {
                    $catIds[] = $grandChild->id;
                }
            }

            // Tìm sản phẩm nằm trong danh sách ID vừa gom được
            $products = Product::whereIn('category_id', $catIds)->where('trang_thai', 1)->orderBy('created_at', 'DESC')->take(5)->get();
            $cat->setRelation('products', $products);
        }
        return view('client.home.index', compact('sliderMain', 'bannerTop', 'bannerBottom', 'brands', 'newProducts', 'saleProducts', 'featureProducts', 'flashSale', 'viewedProducts', 'homepageCategories'));
    }

    // 2. TÌM KIẾM AJAX
    public function ajaxSearch(Request $request)
    {
        $data = $request->all();
        $query = $data['query'] ?? '';

        // Logic: Active AND (Tên chứ từ khóa OR SKU chứa từ khóa)
        $products = Product::where('trang_thai', 1)
            ->where(function ($q) use ($query) {
                $q->where('ten_san_pham', 'LIKE', '%' . $query . '%')->orWhere('ma_sku', 'LIKE', '%' . $query . '%');
            })
            ->orderBy('id', 'DESC')
            ->take(5)
            ->get();

        $output = '';
        if ($products->count() > 0) {
            $output .= '<ul class="list-group" style="list-style: none; padding: 0; margin: 0;">';
            foreach ($products as $product) {
                $url = route('client.product.detail', $product->slug);

                // Xử lý ảnh
                $image = $product->anh_dai_dien ? asset('storage/' . $product->anh_dai_dien) : asset('frontend/images/no-image.jpg');

                // Xử lý giá
                $price = number_format($product->gia_ban, 0, ',', '.') . 'đ';
                if ($product->gia_khuyen_mai > 0 && $product->gia_khuyen_mai < $product->gia_ban) {
                    $price = '<span style="text-decoration: line-through; color: #999; font-size: 12px;">' . number_format($product->gia_ban, 0, ',', '.') . 'đ</span> ';
                    $price .= '<span style="color: red;">' . number_format($product->gia_khuyen_mai, 0, ',', '.') . 'đ</span>';
                }

                $output .=
                    '
                <li class="media-result">
                    <a href="' .
                    $url .
                    '" style="display: flex; align-items: center; padding: 10px; text-decoration: none; color: black; border-bottom: 1px solid #eee;">
                        <img src="' .
                    $image .
                    '" style="width: 50px; height: 50px; object-fit: cover; margin-right: 10px; border: 1px solid #ddd; border-radius: 4px;">
                        <div class="media-body">
                            <h5 style="font-size: 14px; margin: 0; font-weight: 600;">' .
                    $product->ten_san_pham .
                    '</h5>
                            
                            <div style="font-size: 11px; color: #666; margin-bottom: 2px;">
                                <i class="fas fa-barcode"></i> SKU: ' .
                    ($product->ma_sku ?? 'N/A') .
                    '
                            </div>
                            
                            <div style="color: #d70018; font-weight: bold; font-size: 13px;">' .
                    $price .
                    '</div>
                        </div>
                    </a>
                </li>';
            }

            // $output .= '<li style="padding: 10px; text-align: center;"><a href="'.route('search').'?keyword='.$query.'">Xem tất cả kết quả</a></li>';

            $output .= '</ul>';
        } else {
            $output .= '<div style="padding: 10px; text-align: center; color: #777;">Không tìm thấy sản phẩm nào</div>';
        }

        return $output;
    }

    public function search(Request $request)
    {
        // 1. Lấy và chuẩn hóa từ khóa
        $rawInput = substr($request->input('keyword') ?? $request->input('query', ''), 0, 100);
        $searchStr = trim($rawInput);
       // $searchStr = htmlspecialchars($searchStr, ENT_QUOTES, 'UTF-8');

        // --- THAY ĐỔI 1: BỎ ĐOẠN REDIRECT VỀ HOME ---
        // if (empty($searchStr)) { return redirect()->route('client.home'); } <-- Xóa dòng này

        // 2. Khởi tạo Query
        $query = Product::where('trang_thai', 1);

        // --- THAY ĐỔI 2: CHỈ LỌC TỪ KHÓA NẾU CÓ NHẬP ---
        if (!empty($searchStr)) {
            $searchTerms = explode(' ', $searchStr);
            foreach ($searchTerms as $term) {
                if (strlen($term) > 1) {
                    $query->where(function ($q) use ($term) {
                        $q->where('ten_san_pham', 'LIKE', '%' . $term . '%')
                            ->orWhere('ma_sku', 'LIKE', '%' . $term . '%')
                            ->orWhereHas('category', function ($cq) use ($term) {
                                $cq->where('name', 'LIKE', '%' . $term . '%');
                            })
                            ->orWhereHas('brand', function ($bq) use ($term) {
                                $bq->where('name', 'LIKE', '%' . $term . '%');
                            });
                    });
                }
            }
        }

        // 3. ÁP DỤNG CÁC BỘ LỌC (GIỮ NGUYÊN)
        if ($request->has('price') && $request->price != null) {
            switch ($request->price) {
                case 'duoi-5-trieu':
                    $query->where('gia_ban', '<', 5000000);
                    break;
                case '5-10-trieu':
                    $query->whereBetween('gia_ban', [5000000, 10000000]);
                    break;
                case '10-15-trieu':
                    $query->whereBetween('gia_ban', [10000000, 15000000]);
                    break;
                case '15-20-trieu':
                    $query->whereBetween('gia_ban', [15000000, 20000000]);
                    break;
                case 'tren-20-trieu':
                    $query->where('gia_ban', '>', 20000000);
                    break;
            }
        }
        // Lọc CPU
        if ($request->has('cpu') && $request->cpu != null) {
            $cpu = $request->cpu;
            $query->whereHas('specification', function ($q) use ($cpu) {
                $q->where('cpu', 'like', '%' . $cpu . '%');
            });
        }
        // Lọc RAM
        if ($request->has('ram') && $request->ram != null) {
            $ram = $request->ram;
            $query->whereHas('specification', function ($q) use ($ram) {
                $q->where('ram', 'like', '%' . $ram . '%');
            });
        }
        // Lọc Danh mục
        if ($request->has('category') && $request->category != null) {
            $catSlug = $request->category;
            $query->whereHas('category', function ($q) use ($catSlug) {
                $q->where('slug', $catSlug);
            });
        }
        // Lọc Còn hàng
        if ($request->has('in_stock') && $request->in_stock == 'true') {
            $query->where('so_luong', '>', 0);
        }

        // 4. TÍNH TOÁN SỐ LƯỢNG HÃNG (GIỮ NGUYÊN)
        $brandCounts = (clone $query)->select('brand_id', DB::raw('count(*) as count'))->whereNotNull('brand_id')->groupBy('brand_id')->pluck('count', 'brand_id');

        $brands = Brand::whereIn('id', $brandCounts->keys())
            ->get()
            ->map(function ($brand) use ($brandCounts) {
                $brand->products_count = $brandCounts[$brand->id];
                return $brand;
            });
        if ($request->has('brand') && $request->brand != null) {
            $query->whereHas('brand', function ($q) use ($request) {
                $q->where('slug', $request->brand);
            });
        }

        // 6. SẮP XẾP
        if ($request->has('sort')) {
            switch ($request->sort) {
                case 'price_asc':
                    $query->orderBy('gia_ban', 'asc');
                    break;
                case 'price_desc':
                    $query->orderBy('gia_ban', 'desc');
                    break;
                case 'newest':
                    $query->orderBy('created_at', 'desc');
                    break;
                case 'popular':
                    $query->orderBy('luot_xem', 'desc');
                    break;
                default:
                    $query->orderBy('id', 'desc');
            }
        } else {
            if (!empty($searchStr)) {
                $query
                    ->orderByRaw(
                        "CASE
                WHEN ten_san_pham LIKE ? THEN 0
                WHEN ten_san_pham LIKE ? THEN 1
                ELSE 2
            END",
                        ["{$searchStr}%", "%{$searchStr}%"],
                    )
                    ->orderBy('created_at', 'desc');
            } else {
                // Không từ khóa -> Mặc định là Mới nhất
                $query->orderBy('created_at', 'desc');
            }
        }

        $products = $query->paginate(15)->appends($request->except('page'));
        $filterCategories = Category::where('status', 1)->get();

        return view('client.search.index', [
            'products' => $products,
            'keyword' => $searchStr,
            'query' => $searchStr,
            'brands' => $brands,
            'filterCategories' => $filterCategories,
            'filters' => $request->all(),
        ]);
    }
// chi tiết sản phẩm
    public function productDetail($slug)
    {
        // 1. Lấy thông tin sản phẩm hiện tại(chi tiết sản phẩm)
        $product = Product::where('slug', $slug)
            ->where('trang_thai', 1)
            ->with(['category', 'productImages', 'specification'])
            ->firstOrFail();

        // 2. Tăng lượt xem
        $product->increment('luot_xem');

        // 3. Xử lý "Sản phẩm đã xem" (Recent View) - Code cũ của bạn
        $viewedProducts = Session::get('viewed_products', []);
        if (!in_array($product->id, $viewedProducts)) {
            array_unshift($viewedProducts, $product->id);
            if (count($viewedProducts) > 10) {
                array_pop($viewedProducts);
            }
            Session::put('viewed_products', $viewedProducts);
        }
        // Biến này là sản phẩm ĐÃ XEM (Dựa theo session)
        $recentProducts = Product::whereIn('id', $viewedProducts)->where('id', '!=', $product->id)->where('trang_thai', 1)->take(10)->get();

        // 4. --- THÊM MỚI: SẢN PHẨM LIÊN QUAN (Cùng danh mục) ---
        $relatedProducts = Product::where('category_id', $product->category_id) // Cùng danh mục
            ->where('id', '!=', $product->id) // Trừ sản phẩm đang xem
            ->where('trang_thai', 1)
            ->inRandomOrder() 
            ->take(5) 
            ->get();

        // 5. Trả về view kèm biến $relatedProducts
        return view('client.product.detail', compact('product', 'recentProducts', 'relatedProducts'));
    }

    
    // 4. XEM DANH MỤC 
    public function viewCategory($slug, Request $request)
    {
        // 1. Lấy danh mục hiện tại + Load sẵn các cấp con/cháu
        $category = Category::where('slug', $slug)->where('status', 1)->with('children.children')->firstOrFail();
        $categoryIds = [$category->id];
        foreach ($category->children as $child) {
            $categoryIds[] = $child->id;
            foreach ($child->children as $grandChild) {
                $categoryIds[] = $grandChild->id;
            }
        }
        $query = Product::whereIn('category_id', $categoryIds)->where('trang_thai', 1);
        if ($request->has('brand') && $request->brand != null) {
            $brandSlug = $request->brand;
            $query->whereHas('brand', function ($q) use ($brandSlug) {
                $q->where('slug', 'like', '%' . $brandSlug . '%')->orWhere('name', 'like', '%' . $brandSlug . '%');
            });
        }
        if ($request->has('price') && $request->price != null) {
            $rawPrice = 'IF(gia_khuyen_mai > 0 AND gia_khuyen_mai < gia_ban, gia_khuyen_mai, gia_ban)';

            switch ($request->price) {
                case 'duoi-10-trieu':
                    $query->whereRaw("$rawPrice < 10000000");
                    break;
                case '10-15-trieu':
                    $query->whereRaw("$rawPrice BETWEEN 10000000 AND 15000000");
                    break;
                case '15-20-trieu':
                    $query->whereRaw("$rawPrice BETWEEN 15000000 AND 20000000");
                    break;
                case 'tren-20-trieu':
                    $query->whereRaw("$rawPrice > 20000000");
                    break;
                case '5-10-trieu':
                    $query->whereRaw("$rawPrice BETWEEN 5000000 AND 10000000");
                    break;

                case '10-20-trieu':
                    $query->whereRaw("$rawPrice BETWEEN 10000000 AND 20000000");
                    break;

                case '20-30-trieu':
                    $query->whereRaw("$rawPrice BETWEEN 20000000 AND 30000000");
                    break;

                case '30-40-trieu':
                    $query->whereRaw("$rawPrice BETWEEN 30000000 AND 40000000");
                    break;

                case 'tren-30-trieu':
                    $query->whereRaw("$rawPrice > 30000000");
                    break;

                case 'tren-40-trieu':
                    $query->whereRaw("$rawPrice > 40000000");
                    break;
            }
        }
        if ($request->has('cpu') && $request->cpu != null) {
            $cpu = $request->cpu;
            $query->whereHas('specification', function ($q) use ($cpu) {
                $q->where('cpu', 'like', '%' . $cpu . '%');
            });
        }
        if ($request->has('ram') && $request->ram != null) {
            $ram = $request->ram;
            $query->whereHas('specification', function ($q) use ($ram) {
                $q->where('ram', 'like', '%' . $ram . '%');
            });
        }

        // E. Lọc Ổ cứng
        if ($request->has('ssd') && $request->ssd != null) {
            $ssd = $request->ssd;
            $query->whereHas('specification', function ($q) use ($ssd) {
                $q->where('o_cung', 'like', '%' . $ssd . '%');
            });
        }

        // F. SẮP XẾP
        if ($request->has('sort')) {
            if ($request->sort == 'price_asc') {
                $query->orderBy('gia_ban', 'asc');
            } elseif ($request->sort == 'price_desc') {
                $query->orderBy('gia_ban', 'desc');
            } else {
                $query->orderBy('id', 'desc');
            }
        } else {
            $query->orderBy('id', 'desc');
        }
        $products = $query->paginate(15);
        $allCategoryBanners = Slider::where('category_id', $category->id)->where('status', 1)->get();
        $categorySliders = $allCategoryBanners->where('position', 'main')->values();
        $bannerTop = $allCategoryBanners->where('position', 'right_top')->first();
        $bannerBottom = $allCategoryBanners->where('position', 'right_bottom')->first();

        return view('client.category.category', compact('category', 'products', 'categorySliders', 'bannerTop', 'bannerBottom'));
    }
}