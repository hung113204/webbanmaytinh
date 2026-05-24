<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


class uploadController extends Controller
{
    public function uploadImage(Request $request)
    {
        if ($request->hasFile('file')) {
            $file = $request->file('file');       
            $filename = time() . '-' . $file->getClientOriginalExtension();
            $file->storeAs('products', $filename, 'public');
            return response()->json([
                'success' => true,
                'path' => 'products/' . $filename,
                'url' => asset('storage/products/' . $filename)
            ]);
        }

        return response()->json(['success' => false]);
    }
    public function uploadMultiple(Request $request)
    {
        $uploadedData = [];

        // Kiểm tra xem có mảng 'files' gửi lên không
        if ($request->hasFile('files')) {
            $files = $request->file('files');

            foreach ($files as $key => $file) {
                // Tạo tên file riêng biệt cho từng ảnh
                $filename = time() . '_' . uniqid() . '_' . $key . '.' . $file->getClientOriginalExtension();
                
                // Lưu file
                $file->storeAs('products', $filename, 'public');

                // Thêm kết quả vào mảng trả về
                $uploadedData[] = [
                    'path' => 'products/' . $filename,
                    'url' => asset('storage/products/' . $filename)
                ];
            }

            return response()->json([
                'success' => true,
                'data' => $uploadedData 
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Không có file nào được chọn']);
    }
}