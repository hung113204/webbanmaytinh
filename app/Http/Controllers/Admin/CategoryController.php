<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RequestCategory;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::select('id', 'name', 'slug', 'status', 'created_at', 'sort_order', 'is_featured', 'parent_id', 'image') // <--- Nhớ phải có parent_id
            ->with(['parent:id,name']) // Tối ưu kép: Chỉ lấy id và name của ông Cha thôi (ko lấy hết của Cha)
            ->withCount('products')
            ->orderBy('sort_order', 'asc')
            ->orderByDesc('id')
            ->paginate(5);

        $viewData = [
            'categories' => $categories,
        ];
        return view('admin.categories.index', $viewData);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $parents = Category::where('status', 1)->get();
        return view('admin.categories.create', compact('parents'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(RequestCategory $requestCategory)
    {
        return $this->insertOrUpdate($requestCategory);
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
    public function edit(string $id)
    {
        $category = Category::findOrFail($id);
        $parents = Category::where('id', '!=', $id)->get();
        return view('admin.categories.edit', compact('category', 'parents'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(RequestCategory $requestCategory, $id)
    {
        return $this->insertOrUpdate($requestCategory, $id);
    }

    /**
     * Remove the specified resource from storage.
     */
    // Trong CategoryController.php

    public function destroy(string $id)
    {
        try {
            $category = Category::withCount('products')->find($id);

            if (!$category) {
                return response()->json(['status' => 'error', 'message' => 'Danh mục không tồn tại!'], 404);
            }

            if ($category->products_count > 0) {
                return response()->json(['status' => 'error', 'message' => 'Không thể xóa! Danh mục này đang chứa ' . $category->products_count . ' sản phẩm.']);
            }

            // 1. XỬ LÝ XÓA FILE ẢNH TRƯỚC
            if ($category->image) {
                // Hoặc $category->icon tùy tên cột của bạn
                if (Storage::disk('public')->exists($category->image)) {
                    Storage::disk('public')->delete($category->image);
                }
            }

            // 2. Cập nhật các danh mục con thành mồ côi
            Category::where('parent_id', $id)->update(['parent_id' => null]);

            // 3. Xóa bản ghi trong DB
            $category->delete();

            return response()->json(['status' => 'success', 'message' => 'Xóa danh mục và ảnh thành công!']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Lỗi hệ thống: ' . $e->getMessage()], 500);
        }
    }
    private function insertOrUpdate(RequestCategory $requestCategory, $id = null)
    {
        try {
            $category = $id ? Category::findOrFail($id) : new Category();
            $category->name = $requestCategory->name;
            $category->slug = $requestCategory->slug ?: Str::slug($requestCategory->name);
            $category->parent_id = $requestCategory->parent_id ?: null;

            // XỬ LÝ ẢNH TẠI ĐÂY
            if ($requestCategory->hasFile('image')) {
                // Xóa ảnh cũ nếu có
                if ($id && $category->image && Storage::disk('public')->exists($category->image)) {
                    Storage::disk('public')->delete($category->image);
                }
                // Lưu ảnh mới
                $path = $requestCategory->file('image')->store('uploads/categories', 'public');
                $category->image = $path;
            }

            $category->sort_order = $requestCategory->sort_order ?? 999;
            $category->is_featured = $requestCategory->is_featured ?? false;
            $category->status = $requestCategory->status ?? true;
            $category->description = $requestCategory->description;

            $category->save();
            return redirect()->route('admin.categories.index')->with('success', 'Thành công danh mục mới!');
        } catch (\Exception $exception) {
            Log::error('Category Error: ' . $exception->getMessage());
            return back()
                ->withInput()
                ->with('error', 'Lỗi: ' . $exception->getMessage());
        }
    }
    public function action($action, $id)
    {
        if ($action !== 'delete') {
            return back()->with('error', 'Hành động không hợp lệ!');
        }
        try {
            $category = Category::findOrFail($id);
            $category->delete();
            return back()->with('success', 'Xóa danh mục thành công!');
        } catch (\Exception $e) {
            Log::error('Delete Category Error: ' . $e->getMessage());
            return back()->with('error', 'Xóa thất bại! Có lỗi xảy ra.');
        }
    }
    public function toggleStatus($id)
    {
        try {
            $category = Category::findOrFail($id);
            $category->status = $category->status == 1 ? 0 : 1;
            $category->save();

            return response()->json([
                'status' => 'success',
                'message' => 'Đã cập nhật trạng thái danh mục!',
            ]);
        } catch (\Exception $e) {
            return response()->json(
                [
                    'status' => 'error',
                    'message' => 'Có lỗi xảy ra khi cập nhật trạng thái!',
                ],
                500,
            );
        }
    }

    // Method lấy danh mục con cho AJAX
    public function getChildren($parentId)
    {
        try {
            $children = Category::where('parent_id', $parentId)
                ->where('status', 1)
                ->orderBy('sort_order', 'ASC')
                ->get(['id', 'name']);

            return response()->json($children);
        } catch (\Exception $e) {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Có lỗi xảy ra khi tải danh mục con.',
                ],
                500,
            );
        }
    }

    public function boot()
    {
        Paginator::useBootstrap();
    }
}