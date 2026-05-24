<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MaGiamGia;
use Illuminate\Http\Request;
use App\Http\Requests\StoreMaGiamGiaRequest;

class CouponController extends Controller
{
    public function index(Request $request)
    {
        $query = MaGiamGia::query();

        if ($request->keyword) {
            $query->where('ma_code', 'like', '%' . $request->keyword . '%');
        }
        if ($request->loai) {
            $query->where('loai_giam_gia', $request->loai);
        }
        if ($request->trang_thai !== null) {
            $query->where('trang_thai', $request->trang_thai);
        }

        $coupons = $query->latest()->paginate(5);

        return view('admin.coupons.index', compact('coupons'));
    }

    public function create()
    {
        return view('admin.coupons.create');
    }

    public function edit($id)
    {
        $coupon = MaGiamGia::findOrFail($id);
        return view('admin.coupons.edit', compact('coupon'));
    }

    private function saveOrUpdate($request, $id = null)
    {
        MaGiamGia::updateOrCreate(
            ['id' => $id],
            $request->validated()
        );
    }

    public function store(StoreMaGiamGiaRequest $request)
    {
        $this->saveOrUpdate($request);
        return redirect()->route('admin.coupons.index')->with('success', 'Thêm mã giảm giá thành công');
    }

    public function update(StoreMaGiamGiaRequest $request, $id)
    {
        $this->saveOrUpdate($request, $id);
        return redirect()->route('admin.coupons.index')->with('success', 'Cập nhật mã giảm giá thành công');
    }

    public function toggle($id)
    {
        $coupon = MaGiamGia::findOrFail($id);
        $coupon->trang_thai = !$coupon->trang_thai;
        $coupon->save();

        return back()->with('success', 'Đã thay đổi trạng thái mã giảm giá!');
    }

    public function destroy($id)
    {
        MaGiamGia::findOrFail($id)->delete();
        return back()->with('success', 'Xóa mã thành công');
    }
}