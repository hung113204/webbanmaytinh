
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- 1. Tên danh mục --}}
                <div class="input-group">
                    <label class="font-semibold block mb-1">
                        Tên danh mục <span style="color: red;">*</span>
                    </label>
                    <input type="text" name="ten_danh_muc" id="ten_danh_muc"
                        value="{{ old('ten_danh_muc', $danhMuc->ten_danh_muc ?? '') }}" onkeyup="ChangeToSlug();"
                        placeholder="Ví dụ: Thể thao, Kinh tế..."
                        class="@error('ten_danh_muc') border-red-500 @enderror form-control w-full p-2 border rounded" />

                    @error('ten_danh_muc')
                        <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                    @enderror
                </div>
                {{-- 3. Slug --}}
                <div class="input-group">
                    <label class="font-semibold block mb-1">Slug (Đường dẫn)</label>
                    <input type="text" name="slug" id="slug" value="{{ old('slug', $danhMuc->slug ?? '') }}"
                        class="@error('slug') border-red-500 @enderror w-full p-2 border rounded"
                        placeholder="tu-dong-tao-tu-ten" />
                    @error('slug')
                        <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- 2. Danh mục cha --}}
                <div class="input-group">
                    <label class="font-semibold block mb-1">Danh mục cha</label>
                    <select name="parent_id" class="form-select w-full p-2 border rounded">
                        {{-- Biến $htmlOption được truyền từ Controller qua --}}
                        {!! $htmlOption !!}
                    </select>
                    <small class="text-gray-500 text-sm mt-1 block">Chọn danh mục gốc nếu không có cha</small>
                    @error('parent_id')
                        <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <div class="input-group">
                    <label class="font-semibold block mb-1">Icon (Font Awesome)</label>
                    <div style="display: flex; gap: 10px; align-items: center;">
                        <input type="text" name="icon" id="iconInputNews"
                            value="{{ old('icon', $danhMuc->icon ?? '') }}" placeholder="Ví dụ: fas fa-tags"
                            style="flex: 1;"
                            class="w-full p-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500" />

                        {{-- Ô hiển thị biểu tượng thực tế --}}
                        <div id="iconPreviewNews"
                            class="w-12 h-10 flex items-center justify-center bg-gray-100 border border-gray-300 rounded text-xl text-blue-600">
                            <i class="{{ old('icon', $danhMuc->icon ?? 'fas fa-newspaper') }}"></i>
                        </div>
                    </div>
                    <div class="icon-help mt-1">
                        <small class="text-gray-500">Ví dụ: <code>fas fa-tags</code>. Tìm tại: <a
                                href="https://fontawesome.com/icons" target="_blank"
                                class="text-blue-500 underline">fontawesome.com</a></small>
                    </div>
                    @error('icon')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                {{-- 4. Thứ tự --}}
                <div class="input-group">
                    <label class="font-semibold block mb-1">Thứ tự hiển thị</label>
                    <input type="number" name="thu_tu" value="{{ old('thu_tu', $danhMuc->thu_tu ?? 0) }}" min="0"
                        class="w-full p-2 border rounded" />
                </div>

                {{-- 5. Trạng thái --}}
                <div class="input-group">
                    <label class="font-semibold block mb-1">Trạng thái</label>
                    <select name="trang_thai" class="w-full p-2 border rounded">
                        <option value="1" {{ old('trang_thai', $danhMuc->trang_thai ?? 1) == 1 ? 'selected' : '' }}>
                            Hiển thị</option>
                        <option value="0" {{ old('trang_thai', $danhMuc->trang_thai ?? 1) == 0 ? 'selected' : '' }}>Ẩn
                        </option>
                    </select>
                </div>

                {{-- 6. Mô tả SEO --}}
                <div class="input-group md:col-span-2">
                    <label class="font-semibold block mb-1">Mô tả (SEO)</label>
                    <textarea name="mo_ta" rows="4" class="w-full p-2 border rounded">{{ old('mo_ta', $danhMuc->mo_ta ?? '') }}</textarea>
                </div>

            </div>

        
    
@push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const iconInput = document.getElementById('iconInputNews');
                const iconPreview = document.getElementById('iconPreviewNews');

                if (iconInput && iconPreview) {
                    iconInput.addEventListener('input', function() {
                        const val = this.value.trim();
                        // Nếu rỗng thì hiện icon mặc định, nếu có thì hiện icon đã nhập
                        iconPreview.innerHTML = val ? `<i class="${val}"></i>` :
                            '<i class="fas fa-newspaper text-gray-400"></i>';
                    });
                }
            });
        </script>
@endpush
