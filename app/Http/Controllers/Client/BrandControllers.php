<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Brand;
use App\Models\Product;

class BrandControllers extends FrontendController
{
    public function __construct()
    {
        parent::__construct();
    }
    public function show($slug, Request $request)
    {
        // 1. Lấy thông tin hãng dựa vào slug
        $brand = Brand::where('slug', $slug)->where('status', 1)->firstOrFail();

        // 2. Khởi tạo Query lấy sản phẩm của hãng đó
        $query = Product::where('brand_id', $brand->id)->where('trang_thai', 1);

        // A. Lọc theo Giá (ĐÃ SỬA LẠI LOGIC)
        if ($request->has('price') && $request->price != null) {
            // Logic: Nếu có giá KM và giá KM < Giá bán -> Lấy giá KM. Ngược lại lấy Giá bán.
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
            }
        }

        // B. Lọc CPU
        if ($request->has('cpu') && $request->cpu != null) {
            $cpu = $request->cpu;
            $query->whereHas('specification', function ($q) use ($cpu) {
                $q->where('cpu', 'like', '%' . $cpu . '%');
            });
        }

        // C. Lọc RAM
        if ($request->has('ram') && $request->ram != null) {
            $ram = $request->ram;
            $query->whereHas('specification', function ($q) use ($ram) {
                $q->where('ram', 'like', '%' . $ram . '%');
            });
        }

        // D. Lọc Ổ cứng (SSD)
        if ($request->has('ssd') && $request->ssd != null) {
            $ssd = $request->ssd;
            $query->whereHas('specification', function ($q) use ($ssd) {
                $q->where('o_cung', 'like', '%' . $ssd . '%');
            });
        }

        // E. Sắp xếp (Sort)
        if ($request->has('sort')) {
            if ($request->sort == 'price_asc') {
                $query->orderBy('gia_ban', 'asc');
            } elseif ($request->sort == 'price_desc') {
                $query->orderBy('gia_ban', 'desc');
            } else {
                $query->orderBy('id', 'desc');
            }
        } else {
            $query->orderBy('id', 'desc'); // Mặc định mới nhất
        }
        $products = $query->paginate(12)->withQueryString(); // Thêm withQueryString để giữ bộ lọc khi qua trang 2

        // 4. Trả về View
        return view('client.brand.brand', compact('brand', 'products'));
    }
}