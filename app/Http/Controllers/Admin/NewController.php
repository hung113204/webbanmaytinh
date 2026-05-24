<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RequestNew; 
use App\Models\News;
use App\Models\DanhMucTinTuc; 
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class NewController extends Controller
{
    public function index(Request $request)
    {
        // with('category') phải khớp với tên hàm relation trong Model News
        $query = News::query()->with('category'); 

        if ($request->keyword) {
            $query->where('tieu_de', 'like', '%' . $request->keyword . '%');
        }

        if ($request->trang_thai !== null) {
            $query->where('trang_thai', $request->trang_thai);
        }

        $news = $query->orderByDesc('id')->paginate(10);

        return view('admin.news.index', compact('news'));
    }

    public function create()
    {
        $categories = DanhMucTinTuc::where('trang_thai', 1)->get(); 

        return view('admin.news.create', compact('categories'));
    }

    public function store(RequestNew $request)
    {
        $this->insertOrUpdate($request);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Thêm tin tức thành công');
    }

    public function edit($id)
    {
        $news = News::findOrFail($id);
        $categories = DanhMucTinTuc::where('trang_thai', 1)->get();

        return view('admin.news.edit', compact('news', 'categories'));
    }

    public function update(RequestNew $request, $id)
    {
        $this->insertOrUpdate($request, $id);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Cập nhật tin tức thành công');
    }

    public function destroy($id)
    {
        $news = News::findOrFail($id);

        if ($news->hinh_anh && file_exists(public_path($news->hinh_anh))) {
            unlink(public_path($news->hinh_anh));
        }

        $news->delete();

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Xóa tin tức thành công');
    }

    public function toggle($id)
    {
        $news = News::findOrFail($id);
        $news->trang_thai = $news->trang_thai == 1 ? 0 : 1;
        $news->save();

        return response()->json([
            'status' => true,
            'trang_thai' => $news->trang_thai
        ]);
    }

    // --- HÀM XỬ LÝ CHUNG ---
    private function insertOrUpdate(RequestNew $request, $id = null)
    {
        $news = $id ? News::findOrFail($id) : new News();
        $data = $request->validated();

        // 1. Xử lý Slug
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['tieu_de']);
        }

        // 2. Xử lý Người đăng
        $data['id_nguoi_dang'] = Auth::id() ?? 1;

        // 3. Xử lý Upload ảnh (Giữ nguyên logic của bạn)
        if ($request->hasFile('hinh_anh')) {
            // Xóa ảnh cũ
            if ($id && $news->hinh_anh && file_exists(public_path($news->hinh_anh))) {
                unlink(public_path($news->hinh_anh));
            }

            // Upload ảnh mới
            $file = $request->file('hinh_anh');
            $name = time() . '_' . $file->getClientOriginalName();
            $path = 'uploads/news';
            $file->move(public_path($path), $name);
            $data['hinh_anh'] = $path . '/' . $name;
        }

        $news->fill($data);
        $news->save();

        return $news;
    }
}