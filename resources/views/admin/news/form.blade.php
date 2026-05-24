<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- CỘT TRÁI: CHIẾM 2 PHẦN (NỘI DUNG CHÍNH) --}}
    <div class="lg:col-span-2 space-y-4">

        {{-- Tiêu đề --}}
        <div class="input-group">
            <label class="block mb-2 font-medium">Tiêu đề bài viết <span class="text-red-500">*</span></label>
            <input type="text" name="tieu_de" id="newName" onkeyup="ChangeToSlug()"
                value="{{ old('tieu_de', $news->tieu_de ?? '') }}"
                class="w-full p-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500"
                placeholder="Nhập tiêu đề bài viết...">
            @error('tieu_de')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Slug --}}
        <div class="input-group">
            <label class="block mb-2 font-medium">Đường dẫn (Slug) <span class="text-red-500">*</span></label>
            <input type="text" name="slug" id="slug" value="{{ old('slug', $news->slug ?? '') }}"
                class="w-full p-2 border border-gray-300 rounded bg-gray-50 text-gray-600">
            @error('slug')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Tóm tắt --}}
        <div class="input-group">
            <label class="block mb-2 font-medium">Tóm tắt ngắn <span class="text-red-500">*</span></label>
            <textarea name="tom_tat" rows="3"
                class="w-full p-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500"
                placeholder="Mô tả ngắn gọn về bài viết...">{{ old('tom_tat', $news->tom_tat ?? '') }}</textarea>
            @error('tom_tat')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Nội dung (CKEditor) --}}
        <div class="input-group">
            <label class="block mb-2 font-medium">Nội dung chi tiết <span class="text-red-500">*</span></label>
            <textarea name="noi_dung" id="content_editor" rows="15" class="w-full p-2 border border-gray-300 rounded">{{ old('noi_dung', $news->noi_dung ?? '') }}</textarea>
            @error('noi_dung')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- CỘT PHẢI: CHIẾM 1 PHẦN (CẤU HÌNH & ẢNH) --}}
    <div class="space-y-6">

        {{-- Danh mục --}}
        {{-- Danh mục --}}
        <div class="input-group">
            <label class="block mb-2 font-medium">Danh mục tin tức <span class="text-red-500">*</span></label>
            <select name="id_danh_muc_tin_tuc"
                class="w-full p-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500">
                <option value="">-- Chọn danh mục --</option>

                @if (isset($categories))
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{-- Logic: Nếu có old (khi validate lỗi) thì lấy old, không thì lấy từ database --}}
                            {{ old('id_danh_muc_tin_tuc', $news->id_danh_muc_tin_tuc ?? '') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->ten_danh_muc }}
                        </option>
                    @endforeach
                @endif
            </select>

            {{-- Hiển thị lỗi validate --}}
            @error('id_danh_muc_tin_tuc')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Hình ảnh --}}
        <div class="input-group">
            <label class="block mb-2 font-medium">Hình ảnh đại diện</label>
            <div
                style="border: 2px dashed #cbd5e1; padding: 15px; border-radius: 8px; background: #f8fafc; text-align: center;">
                <input type="file" name="hinh_anh" accept="image/*" onchange="previewImage(this)"
                    style="border: none; background: transparent; width: 100%;">

                <div class="mt-3">
                    <img id="img_preview" src="{{ isset($news) && $news->hinh_anh ? asset($news->hinh_anh) : '' }}"
                        alt="Preview"
                        style="max-height: 180px; display: {{ isset($news) && $news->hinh_anh ? 'block' : 'none' }}; margin: 0 auto; border-radius: 6px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                </div>
            </div>
            @error('hinh_anh')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Box Cấu hình Trạng thái --}}
        <div class="bg-gray-50 p-4 rounded border border-gray-200 space-y-3">
            <h5 class="font-bold text-gray-700 border-b pb-2 mb-2">Cấu hình hiển thị</h5>

            {{-- Trạng thái --}}
            <div class="flex items-center justify-between">
                <label for="trang_thai" class="cursor-pointer font-medium">Hiển thị ngay</label>
                <div class="relative inline-block w-10 mr-2 align-middle select-none transition duration-200 ease-in">
                    <input type="checkbox" name="trang_thai" id="trang_thai" value="1"
                        class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer"
                        {{ old('trang_thai', $news->trang_thai ?? 1) == 1 ? 'checked' : '' }}
                        style="right: 0; border-color: #d1d5db;">
                    <label for="trang_thai"
                        class="toggle-label block overflow-hidden h-6 rounded-full bg-gray-300 cursor-pointer"></label>
                </div>
                {{-- Note: Nếu chưa có CSS toggle, nó sẽ hiện checkbox thường, vẫn dùng tốt --}}
            </div>

            {{-- Nổi bật --}}
            <div class="flex items-center justify-between">
                <label for="noi_bat" class="cursor-pointer font-medium">Ghim nổi bật</label>
                <div class="relative inline-block w-10 mr-2 align-middle select-none transition duration-200 ease-in">
                    <input type="checkbox" name="noi_bat" id="noi_bat" value="1"
                        class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer"
                        {{ old('noi_bat', $news->noi_bat ?? 0) == 1 ? 'checked' : '' }}
                        style="right: 0; border-color: #d1d5db;">
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script src="//cdn.ckeditor.com/4.6.2/standard/ckeditor.js"></script> {{-- Đảm bảo đã load thư viện CKEditor --}}
    <script>
        // 1. Hàm xem trước ảnh đại diện (Giữ nguyên)
        function previewImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#img_preview').attr('src', e.target.result).show();
                }
                reader.readAsDataURL(input.files[0]);
            }
        }



        // 3. CẤU HÌNH CKEDITOR (PHẦN QUAN TRỌNG NHẤT)
        // Thêm các options filebrowser để hiện nút Upload ảnh
        if (typeof CKEDITOR !== 'undefined') {
            var options = {
                filebrowserImageBrowseUrl: '/laravel-filemanager?type=Images',
                filebrowserImageUploadUrl: '/laravel-filemanager/upload?type=Images&_token={{ csrf_token() }}',
                filebrowserBrowseUrl: '/laravel-filemanager?type=Files',
                filebrowserUploadUrl: '/laravel-filemanager/upload?type=Files&_token={{ csrf_token() }}'
            };
            CKEDITOR.replace('content_editor', options);
        }
    </script>
@endpush
