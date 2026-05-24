<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FlashSaleCampaign;
use App\Models\FlashSaleItem;
use App\Models\Product;
use App\Http\Requests\Admin\StoreFlashSaleRequest;
use App\Http\Requests\Admin\StoreFlashSaleItemRequest;
use Illuminate\Http\Request;

class FlashSaleController extends Controller
{
    // 1. Danh sách các chiến dịch
    public function index()
    {
        $campaigns = FlashSaleCampaign::orderBy('id', 'desc')->paginate(10);
        return view('admin.flashsale.index', compact('campaigns'));
    }

    // 2. Form tạo chiến dịch mới
    public function create()
    {
        return view('admin.flashsale.create');
    }

    // 3. Lưu chiến dịch mới
    public function store(StoreFlashSaleRequest $request)
    {
        FlashSaleCampaign::create([
            'name' => $request->name,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'status' => $request->status,
            // Xử lý upload ảnh nếu có (tạm thời để null)
            'banner_url' => null,
        ]);

        return redirect()->route('admin.flashsale.index')->with('success', 'Đã tạo chiến dịch thành công!');
    }

    // 4. TRANG QUẢN LÝ SẢN PHẨM CỦA CHIẾN DỊCH (Quan trọng nhất)
    public function show($id)
    {
        $campaign = FlashSaleCampaign::with([
            'items' => function ($q) {
                $q->orderBy('position', 'asc');
            },
            'items.product',
        ])->findOrFail($id);

        // Lấy danh sách toàn bộ sản phẩm để đổ ra dropdown cho Admin chọn
        $existingProductIds = $campaign->items->pluck('product_id')->toArray();
        $products = Product::whereNotIn('id', $existingProductIds)->get();

        return view('admin.flashsale.show', compact('campaign', 'products'));
    }
    // 5. Thêm sản phẩm vào chiến dịch
    public function storeItem(StoreFlashSaleItemRequest $request, $campaignId)
    {
        $product = Product::findOrFail($request->product_id);

        // --- LOGIC MỚI: Ưu tiên giá KM, nếu không có thì dùng giá gốc ---
        $originalPrice = $product->gia_ban; // Giá gốc luôn luôn có

        // Kiểm tra xem có giá khuyến mãi hợp lệ không
        if ($product->gia_khuyen_mai > 0 && $product->gia_khuyen_mai < $product->gia_ban) {
            // CÓ GIÁ KM hợp lệ -> Dùng giá KM làm giá Flash Sale
            $flashSalePrice = $product->gia_khuyen_mai;
            $priceType = 'Giá Khuyến Mãi';
        } else {
            // KHÔNG CÓ GIÁ KM -> Dùng giá gốc làm giá Flash Sale
            $flashSalePrice = $product->gia_ban;
            $priceType = 'Giá Gốc';
        }

        // Validate: Giá Flash Sale phải nhỏ hơn hoặc bằng giá gốc (logic an toàn)
        if ($flashSalePrice > $originalPrice) {
            return back()->with('error', 'Giá Flash Sale không hợp lệ!');
        }

        // Kiểm tra trùng lặp (tùy chọn)
        $exists = FlashSaleItem::where('campaign_id', $campaignId)->where('product_id', $request->product_id)->exists();

        if ($exists) {
            return back()->with('error', 'Sản phẩm này đã có trong Flash Sale!');
        }

        // Lưu vào DB
        FlashSaleItem::create([
            'campaign_id' => $campaignId,
            'product_id' => $request->product_id,
            'flash_sale_price' => $flashSalePrice,
            'original_price' => $originalPrice,
            'quantity_limit' => $request->quantity_limit,
            'sold_count' => 0,
            'position' => $request->position ?? 0,
        ]);

        // Tính % giảm giá để hiển thị
        $discountPercent = 0;
        if ($originalPrice > $flashSalePrice) {
            $discountPercent = round((($originalPrice - $flashSalePrice) / $originalPrice) * 100);
        }

        $message = $discountPercent > 0 ? 'Đã thêm sản phẩm vào Flash Sale! Giá: ' . number_format($flashSalePrice) . "đ (-{$discountPercent}%)" : 'Đã thêm sản phẩm vào Flash Sale! Giá: ' . number_format($flashSalePrice) . 'đ';

        return back()->with('success', $message);
    }
    public function edit($id)
    {
        $campaign = FlashSaleCampaign::findOrFail($id);
        return view('admin.flashsale.edit', compact('campaign'));
    }
    public function update(StoreFlashSaleRequest $request, $id)
    {
        $campaign = FlashSaleCampaign::findOrFail($id);

        $campaign->update([
            'name' => $request->name,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'status' => $request->status,
            // Nếu có xử lý ảnh banner thì thêm vào đây
        ]);

        return redirect()->route('admin.flashsale.index')->with('success', 'Cập nhật thành công!');
    }
    // 6. Xóa một sản phẩm khỏi chiến dịch
    public function destroyItem($itemId)
    {
        FlashSaleItem::destroy($itemId);
        return back()->with('success', 'Đã xóa sản phẩm khỏi đợt sale.');
    }

    // 7. Xóa chiến dịch
    public function destroy($id)
    {
        $campaign = FlashSaleCampaign::findOrFail($id);
        $campaign->delete();
        return back()->with('success', 'Đã xóa chiến dịch.');
    }
    public function updateItemOrder(Request $request, $itemId)
    {
        $item = FlashSaleItem::findOrFail($itemId);
        $item->update(['position' => $request->position]);
        return back()->with('success', 'Đã cập nhật vị trí hiển thị!');
    }
}