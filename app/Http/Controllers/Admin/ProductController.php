<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\RequestProduct;
use App\Models\ProductImage;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Specification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Pagination\Paginator;

class ProductController extends Controller
{
    public function __construct()
    {
        Paginator::useBootstrap();
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $categories = Category::whereNull('parent_id')->with('children')->orderBy('name', 'ASC')->get();
        // $categories = Category::all();
        $brands = Brand::all();
        $query = Product::with(['category', 'brand']);

        // tìm kiếm
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('ten_san_pham', 'LIKE', '%' . $keyword . '%')->orWhere('ma_sku', 'LIKE', '%' . $keyword . '%');
            });
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('brand_id')) {
            $query->where('brand_id', $request->brand_id);
        }
        $products = $query->orderBy('id', 'desc')->paginate(5)->appends($request->all());

        return view('admin.products.index', compact('products', 'categories', 'brands'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::whereNull('parent_id')->with('children.children')->orderBy('name', 'ASC')->get();
        //$categories = Category::all();
        $brands = Brand::all();
        return view('admin.products.create', compact('categories', 'brands'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(RequestProduct $requestProduct)
    {
        return $this->insertOrUpdate($requestProduct);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $slug)
    {
        $product = Product::with(['productImages', 'specification'])
            ->where('slug', $slug)
            ->firstOrFail();

        $categories = Category::whereNull('parent_id')
            ->with('children.children') // phân cấp
            ->orderBy('sort_order', 'ASC')
            ->get();
        $brands = Brand::all();

        return view('admin.products.edit', compact('product', 'categories', 'brands'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(RequestProduct $requestProduct, $slug)
    {
        return $this->insertOrUpdate($requestProduct, $slug);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();

        try {
            if ($product->anh_dai_dien && Storage::disk('public')->exists($product->anh_dai_dien)) {
                Storage::disk('public')->delete($product->anh_dai_dien);
            }
            if ($product->productImages) {
                foreach ($product->productImages as $image) {
                    if ($image->duong_dan_anh && Storage::disk('public')->exists($image->duong_dan_anh)) {
                        Storage::disk('public')->delete($image->duong_dan_anh);
                    }
                }
                $product->productImages()->delete();
            }
            if ($product->specification) {
                $product->specification()->delete();
            }
            $product->delete();
            return response()->json([
                'status' => 'success',
                'message' => 'Đã xóa sản phẩm và toàn bộ dữ liệu liên quan!',
            ]);
        } catch (\Exception $e) {
            Log::error('Lỗi xóa sản phẩm: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Lỗi hệ thống: ' . $e->getMessage(),
            ]);
        }
    }
    private function insertOrUpdate(RequestProduct $requestProduct, $slug = null)
    {
        try {
            DB::beginTransaction();

            if ($slug) {
                $product = Product::where('slug', $slug)->firstOrFail();
            } else {
                $product = new Product();
            }
            $giaBan = (int) str_replace('.', '', $requestProduct->gia_ban);
            $giaKM = (int) str_replace('.', '', $requestProduct->gia_khuyen_mai);
            $product->ten_san_pham = $requestProduct->ten_san_pham;
            $product->slug = $requestProduct->slug ? Str::slug($requestProduct->slug) : Str::slug($requestProduct->ten_san_pham);
            if ($requestProduct->ma_sku) {
                $product->ma_sku = $requestProduct->ma_sku;
            } elseif (!$slug) {
                $maxId = Product::max('id') ?? 0;
                $nextId = $maxId + 1;
                $product->ma_sku = 'SP' . str_pad($nextId, 6, '0', STR_PAD_LEFT);
            }
            $product->category_id = $requestProduct->category_id;
            $product->brand_id = $requestProduct->brand_id;
            $product->gia_ban = $giaBan;
            $product->gia_khuyen_mai = $giaKM ?? 0;
            $product->so_luong = $requestProduct->so_luong ?? 0;
            $product->bao_hanh = $requestProduct->bao_hanh;
            $product->qua_tang = $requestProduct->qua_tang;
            $product->tinh_nang = $requestProduct->tinh_nang;
            $product->mo_ta = $requestProduct->mo_ta;
            $product->san_pham_moi = $requestProduct->has('san_pham_moi') ? 1 : 0;
            $product->trang_thai = $requestProduct->has('trang_thai') ? 1 : 0;

            if ($requestProduct->anh_dai_dien) {
                $product->anh_dai_dien = $requestProduct->anh_dai_dien;
            }

            $product->save();
            if ($requestProduct->has('deleted_images')) {
                $ids = $requestProduct->deleted_images;
                $imagesToDelete = ProductImage::where('product_id', $product->id)->whereIn('id', $ids)->get();

                foreach ($imagesToDelete as $img) {
                    // if ($img->duong_dan_anh && Storage::disk('public')->exists($img->duong_dan_anh)) {
                    //     Storage::disk('public')->delete($img->duong_dan_anh);
                    // }

                    $img->delete();
                }
            }

            // B. XỬ LÝ GALLERY
            if ($requestProduct->has('gallery_images')) {
                $galleryData = $requestProduct->gallery_images;

                // 1. Kiểm tra nếu nó là chuỗi JSON thì decode, nếu là mảng thì giữ nguyên
                $images = is_string($galleryData) ? json_decode($galleryData, true) : $galleryData;

                // 2. Duyệt mảng và lưu
                if (is_array($images)) {
                    foreach ($images as $path) {
                        // Bỏ qua nếu đường dẫn trống
                        if (empty($path)) {
                            continue;
                        }

                        // Sử dụng firstOrCreate để tránh trùng lặp trong DB cho cùng 1 sản phẩm
                        ProductImage::firstOrCreate(
                            [
                                'product_id' => $product->id,
                                'duong_dan_anh' => $path,
                            ],
                            [
                                // Các trường khác nếu có
                            ],
                        );
                    }
                }
            }
            // Kiểm tra xem có nhập thông số nào không
            if ($requestProduct->cpu || $requestProduct->ram || $requestProduct->o_cung) {
                Specification::updateOrCreate(
                    ['product_id' => $product->id],
                    [
                        'cpu' => $requestProduct->cpu,
                        'ram' => $requestProduct->ram,
                        'o_cung' => $requestProduct->o_cung,
                        'card_do_hoa' => $requestProduct->card_do_hoa,
                        'man_hinh' => $requestProduct->man_hinh,
                        'camera' => $requestProduct->camera,
                        'pin' => $requestProduct->pin,
                        'trong_luong' => $requestProduct->trong_luong,
                        'he_dieu_hanh' => $requestProduct->he_dieu_hanh,
                        'cong_ket_noi' => $requestProduct->cong_ket_noi,
                    ],
                );
            }

            DB::commit();

            $message = $slug ? 'Cập nhật sản phẩm thành công!' : 'Thêm sản phẩm thành công!';
            return redirect()->route('admin.products.index')->with('success', $message);
        } catch (\Exception $exception) {
            DB::rollBack();
            Log::error('Product Error: ' . $exception->getMessage());
            return back()
                ->withInput()
                ->with('error', 'Có lỗi xảy ra: ' . $exception->getMessage());
        }
    }
    public function getThongSo($slug)
    {
        $product = Product::with('specification')->where('slug', $slug)->firstOrFail();
        return view('admin.products.thongso', compact('product'))->render();
    }
    public function updatethongso(Request $request, $slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();
        $product->specification()->updateOrCreate(
            ['product_id' => $product->id],
            [
                'cpu' => $request->cpu,
                'ram' => $request->ram,
                'o_cung' => $request->o_cung,
                'card_do_hoa' => $request->card_do_hoa,
                'man_hinh' => $request->man_hinh,
                'pin' => $request->pin,
                'trong_luong' => $request->trong_luong,
                'he_dieu_hanh' => $request->he_dieu_hanh,
                'cong_ket_noi' => $request->cong_ket_noi,
            ],
        );

        return response()->json(['success' => true]);
    }
    // Thêm vào trong class ProductController

    public function ajaxSearch(Request $request)
    {
        if ($request->ajax()) {
            $query = $request->get('query');
            $output = '';

            if ($query != '') {
                $products = Product::where(function ($q) use ($query) {
                    $q->where('ten_san_pham', 'LIKE', '%' . $query . '%')
                        ->orWhere('ma_sku', 'LIKE', '%' . $query . '%')
                        ->orWhereHas('category', function ($cq) use ($query) {
                            $cq->where('name', 'LIKE', '%' . $query . '%');
                        })
                        ->orWhereHas('brand', function ($bq) use ($query) {
                            $bq->where('name', 'LIKE', '%' . $query . '%');
                        });
                })
                    ->take(5) // Giới hạn 5 gợi ý
                    ->get();

                if ($products->count() > 0) {
                    // Tạo danh sách gợi ý (HTML)
                    $output = '<ul class="dropdown-menu" style="display:block; position:absolute; width:100%; max-height:300px; overflow-y:auto; z-index:1000;">';

                    foreach ($products as $row) {
                        // Xử lý ảnh
                        $image = $row->anh_dai_dien ? asset('storage/' . $row->anh_dai_dien) : asset('frontend/images/no-image.jpg');
                        // Link đến trang sửa sản phẩm
                        $linkEdit = route('admin.products.edit', $row->slug);

                        $output .=
                            '
                    <li>
                        <a href="' .
                            $linkEdit .
                            '" class="dropdown-item d-flex align-items-center" style="gap: 10px; padding: 8px; border-bottom: 1px solid #eee;">
                            <img src="' .
                            $image .
                            '" style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px;">
                            <div>
                                <div style="font-weight: 600; white-space: normal; line-height: 1.2;">' .
                            $row->ten_san_pham .
                            '</div>
                                <small class="text-muted">SKU: ' .
                            $row->ma_sku .
                            '</small>
                            </div>
                        </a>
                    </li>';
                    }
                    $output .= '</ul>';
                } else {
                    $output = '<ul class="dropdown-menu" style="display:block; position:absolute; width:100%;"><li class="dropdown-item">Không tìm thấy sản phẩm</li></ul>';
                }
            }
            return response($output);
        }
    }
}