<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller; 
use App\Models\Slider;
use App\Models\Category;
use App\Http\Requests\StoreSliderRequest;
use Illuminate\Support\Facades\File;

class SliderController extends Controller
{
    // 1. Danh sách Slider
    public function index()
    {
        $sliders = Slider::orderBy('id', 'DESC')->paginate(5);
        return view('admin.sliders.index', compact('sliders'));
    }

    // 2. Form thêm mới
    public function create()
    {
        $categories = Category::where('status', 1)->get();
        return view('admin.sliders.create', compact('categories'));
    }

    public function store(StoreSliderRequest $request) 
    {
        $commonData = [
            'position' => $request->position,
            'category_id' => empty($request->category_id) ? null : $request->category_id,
            'status' => $request->status ?? 1,
            'sort_order' => $request->sort_order ?? 0,
        ];

        $baseName = $request->name;

        // 2. Xử lý upload
        if ($request->hasFile('images')) {
            $count = 1;
            foreach ($request->file('images') as $file) {
                $filename = time() . '_' . rand(100, 999) . '_' . $count . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/slider/'), $filename);

                $sliderData = $commonData;
                $sliderData['image'] = $filename;
                $sliderData['name'] = $baseName . ' - Ảnh ' . $count;
                
                Slider::create($sliderData);
                $count++;
            }
            return redirect()->route('admin.sliders.index') 
                             ->with('success', 'Đã thêm ' . ($count - 1) . ' slider thành công!');
        }

        return redirect()->back()->with('error', 'Có lỗi xảy ra, vui lòng thử lại.');
    }

    public function edit($id)
    {
        $slider = Slider::find($id);
        $categories = Category::where('status', 1)->get();
        return view('admin.sliders.edit', compact('slider', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $slider = Slider::find($id);

        $request->validate([
            'name' => 'required',
            'position' => 'required',
        ]);

        $input = $request->all();
        
        if ($request->hasFile('image')) {
            $destination = 'uploads/slider/' . $slider->image;
            if (File::exists($destination)) {
                File::delete($destination);
            }

            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move('uploads/slider/', $filename);
            $input['image'] = $filename;
        }

        if (empty($input['category_id'])) {
            $input['category_id'] = null;
        }

        $slider->update($input);
        return redirect()->route('admin.sliders.index')->with('success', 'Cập nhật thành công!');
    }

    public function destroy($id)
    {
        $slider = Slider::find($id);

        if ($slider) {
            $destination = public_path('uploads/slider/' . $slider->image); 
            if (File::exists($destination)) {
                File::delete($destination);
            }

            $slider->delete();
            return response()->json([
                'status' => 'success',
                'message' => 'Xóa Slider thành công!'
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Không tìm thấy Slider!'
        ], 404);
    }
}