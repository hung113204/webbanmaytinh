<?php

namespace App\Http\Controllers\Admin; // 👈 Namespace chuẩn Admin

use App\Http\Controllers\Controller;
use App\Models\DanhMucTinTuc;
use App\Http\Requests\RequestDanhMuc;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log; // 👈 Thêm Log để bắt lỗi chuyên nghiệp

class DanhMucTinTucController extends Controller
{
    /**
     * Danh sách danh mục
     */
    public function index()
    {
        // Giống Category: Lấy danh sách, sắp xếp, kèm theo cha để hiển thị
        $danhMucs = DanhMucTinTuc::with('parent:id,ten_danh_muc') 
            ->orderBy('thu_tu', 'asc')
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.danhmuctintuc.index', compact('danhMucs'));
    }

    /**
     * Form thêm mới
     */
    public function create()
    {
        $htmlOption = $this->getCategoryOptions();
        return view('admin.danhmuctintuc.create', [
            'is_edit' => false,
            'danhMuc' => new DanhMucTinTuc(),
            'htmlOption' => $htmlOption,
        ]);
    }

    /**
     * Xử lý lưu mới
     */
    public function store(RequestDanhMuc $request)
    {
        return $this->insertOrUpdate($request);
    }

    /**
     * Form chỉnh sửa
     */
    public function edit($id)
    {
        try {
            $danhMuc = DanhMucTinTuc::findOrFail($id);
            $htmlOption = $this->getCategoryOptions($danhMuc->parent_id, $id);
            return view('admin.danhmuctintuc.edit', [
                'is_edit' => true,
                'danhMuc' => $danhMuc,
                'htmlOption' => $htmlOption,
            ]);
        } catch (\Exception $e) {
            return redirect()->route('admin.danhmuctintuc.index')->with('error', 'Không tìm thấy danh mục!');
        }
    }

    /**
     * Xử lý cập nhật
     */
    public function update(RequestDanhMuc $request, $id)
    {
        return $this->insertOrUpdate($request, $id);
    }

    /**
     * Xóa danh mục (Có try-catch an toàn)
     */
    public function destroy($id)
    {
        try {
            $danhMuc = DanhMucTinTuc::withCount('tinTuc')->withCount('children')->findOrFail($id);

            // 1. Check con
            if ($danhMuc->children_count > 0) {
                return back()->with('error', 'Không thể xóa! Danh mục này đang chứa ' . $danhMuc->children_count . ' danh mục con.');
            }

            // 2. Check bài viết
            if ($danhMuc->tin_tuc_count > 0) {
                return back()->with('error', 'Không thể xóa! Danh mục này đang chứa ' . $danhMuc->tin_tuc_count . ' bài viết.');
            }

            // 3. Xóa
            $danhMuc->delete();

            return back()->with('success', 'Xóa danh mục thành công!');
        } catch (\Exception $e) {
            Log::error('Lỗi xóa danh mục tin tức: ' . $e->getMessage());
            return back()->with('error', 'Lỗi hệ thống: ' . $e->getMessage());
        }
    }

    /**
     * Bật/Tắt trạng thái nhanh 
     */
    public function toggleStatus($id)
    {
        try {
            $danhMuc = DanhMucTinTuc::findOrFail($id);
            $danhMuc->trang_thai = !$danhMuc->trang_thai;
            $danhMuc->save();

            return response()->json([
                'status' => 'success',
                'message' => 'Cập nhật trạng thái thành công!',
                'trang_thai' => $danhMuc->trang_thai,
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Lỗi: ' . $e->getMessage()], 500);
        }
    }
// hàm thêm xửa xóa
    private function insertOrUpdate($request, $id = null)
    {
        try {
            $danhMuc = $id ? DanhMucTinTuc::findOrFail($id) : new DanhMucTinTuc();

            $slug = $request->slug ?: Str::slug($request->ten_danh_muc);
            if (!$id || $danhMuc->slug !== $slug) {
                $danhMuc->slug = $slug;
            }

            $danhMuc->ten_danh_muc = $request->ten_danh_muc;
            $danhMuc->icon = $request->icon;

            $danhMuc->parent_id = $request->parent_id ?: null;
            $danhMuc->thu_tu = $request->thu_tu ?? 0;
            $danhMuc->mo_ta = $request->mo_ta;
            $danhMuc->trang_thai = $request->has('trang_thai') ? 1 : 0;

            $danhMuc->save();

            $message = $id ? 'Cập nhật thành công!' : 'Thêm mới thành công!';
            return redirect()->route('admin.danhmuctintuc.index')->with('success', $message);
        } catch (\Exception $exception) {
            Log::error('Lỗi DanhMucTinTuc: ' . $exception->getMessage());
            return back()
                ->withInput()
                ->with('error', 'Lỗi: ' . $exception->getMessage());
        }
    }

    // Hàm hỗ trợ tạo dropdown đệ quy
    private function getCategoryOptions($parentIdSelected = null, $idToExclude = null)
    {
        $categories = DanhMucTinTuc::all();
        $html = '<option value="">-- Là Danh Mục Gốc --</option>';

        foreach ($categories as $cat) {
            if ($idToExclude && $cat->id == $idToExclude) {
                continue;
            }
            $selected = $parentIdSelected == $cat->id ? 'selected' : '';
            $html .= "<option value='{$cat->id}' {$selected}>{$cat->ten_danh_muc}</option>";
        }
        return $html;
    }
}