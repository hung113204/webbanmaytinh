<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RequestBrand;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Storage;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $brands = Brand::select('id', 'name', 'slug', 'image', 'sort_order', 'is_featured', 'status', 'created_at')->withCount('products')->orderBy('sort_order', 'asc')->paginate(5);
        $viewData = [
            'brands' => $brands,
        ];

        return view('admin.brands.index', $viewData);
    }

    /**
     * Show the form for creating a new resource.
     */ // thêm thương hiệu 
    public function create()
    {
        return view('admin.brands.create');
    }

    /**
     * Store a newly created resource in storage.
     */ // thêm thương hiệu
    public function store(RequestBrand $requestBrand)
    {
        return $this->insertOrUpdate($requestBrand);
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
     */ // sửa thương hiệu
    public function edit(string $id)
    {
        $brand = Brand::findOrFail($id);
        return view('admin.brands.edit', compact('brand'));
    }

    /**
     * Update the specified resource in storage.
     */ // sửa thương hiệu
    public function update(RequestBrand $requestBrand, string $id)
    {
        return $this->insertOrUpdate($requestBrand, $id);
    }

    /**
     * Remove the specified resource from storage.
     */
    // Trong BrandController.php
// xóa thương hiệu
    public function destroy(string $id)
    {
        try {
            $brand = Brand::withCount('products')->find($id);

            if (!$brand) {
                return response()->json(['status' => 'error', 'message' => 'Thương hiệu không tồn tại!'], 404);
            }

            // Kiểm tra có sản phẩm không
            if ($brand->products_count > 0) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Không thể xóa! Hãng này đang có ' . $brand->products_count . ' sản phẩm.',
                ]);
            }

            // Xóa ảnh cũ nếu có
            if ($brand->image && File::exists(public_path($brand->image))) {
                File::delete(public_path($brand->image));
            }
            // Hoặc nếu dùng Storage như hàm insertOrUpdate:
            // if ($brand->image) Storage::disk('public')->delete($brand->image);
            $brand->delete();
            return response()->json([
                'status' => 'success',
                'message' => 'Xóa thương hiệu thành công!',
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Lỗi: ' . $e->getMessage()], 500);
        }
    }
    private function insertOrUpdate(RequestBrand $requestBrand, $id = null)
    {
        try {
            $brand = $id ? Brand::findOrFail($id) : new Brand();

            // 1. Xử lý Slug
            $brand->name = $requestBrand->name;
            $brand->slug = $requestBrand->slug ?: Str::slug($requestBrand->name);
            $brand->sort_order = $requestBrand->sort_order ?? 0;
            $brand->is_featured = $requestBrand->has('is_featured') ? 1 : 0;
            $brand->status = $requestBrand->status ?? 1;
            $brand->description = $requestBrand->description;

            // 3. Xử lý Upload Ảnh (Lưu vào STORAGE)
            if ($requestBrand->hasFile('image')) {
                // A. Nếu đang update và có ảnh cũ -> Xóa ảnh cũ trong Storage
                if ($id && $brand->image) {
                    Storage::disk('public')->delete($brand->image);
                }

                // Thục hiện uploads ảnh mới
                $path = $requestBrand->file('image')->store('uploads/brands', 'public');

                $brand->image = $path;
            }

            $brand->save();

            $message = $id ? 'Cập nhật thương hiệu thành công!' : 'Tạo thương hiệu thành công!';
            return redirect()->route('admin.brands.index')->with('success', $message);
        } catch (\Exception $exception) {
            Log::error('Brand Error: ' . $exception->getMessage());
            return back()
                ->withInput()
                ->with('error', 'Có lỗi xảy ra: ' . $exception->getMessage());
        }
    }

    public function action($action, $id)
    {
        if ($action !== 'delete') {
            return back()->with('error', 'Hành động không hợp lệ!');
        }

        try {
            $brand = Brand::findOrFail($id);

            // 1. Xóa ảnh trong Storage (nếu có)
            if ($brand->image) {
                Storage::disk('public')->delete($brand->image);
            }

            // 2. Xóa dữ liệu db
            $brand->delete();

            return back()->with('success', 'Xóa thương hiệu thành công!');
        } catch (\Exception $e) {
            Log::error('Delete Brand Error: ' . $e->getMessage());
            return back()->with('error', 'Xóa thất bại! Có lỗi xảy ra.');
        }
    }
// nút bật tắt hoạt động
    public function toggleStatus($id)
    {
        try {
            $brand = Brand::findOrFail($id);
            Log::info('Toggle status for brand ' . $id . ' from ' . $brand->status . ' to ' . ($brand->status == 1 ? 0 : 1));
            $brand->status = $brand->status == 1 ? 0 : 1;
            $brand->save();
            Log::info('Saved status ' . $brand->status);

            return response()->json([
                'status' => 'success',
                'message' => 'Đã cập nhật trạng thái thương hiệu!',
            ]);
        } catch (\Exception $e) {
            Log::error('Toggle status error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Có lỗi xảy ra khi cập nhật trạng thái!',
            ], 500);
        }
    }
    public function boot()
    {
        Paginator::useBootstrap();
    }
}