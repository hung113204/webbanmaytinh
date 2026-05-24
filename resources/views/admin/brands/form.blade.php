<div class="section-title">
    <i class="fas fa-info-circle"></i> Thông tin cơ bản
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    <div class="input-group">
        <label class="font-semibold block mb-1">
            Tên thương hiệu <span style="color: red;">*</span>
        </label>
        {{-- Logic: Nếu có $brand thì lấy name, nếu không có thì để rỗng --}}
        <input type="text" name="name" id="brandName" placeholder="ASUS, DELL..."
            value="{{ old('name', $brand->name ?? '') }}" class="@error('name') border-red-500 @enderror" />

        @error('name')
            <div class="flex items-center mt-2 text-red-600 text-sm">
                <i class="fas fa-exclamation-triangle mr-1"></i>
                <span>{{ $message }}</span>
            </div>
        @enderror
    </div>

    {{-- 2. Slug --}}
    <div class="input-group">
        <label>Slug (tự động)</label>
        <input type="text" id="slug" name="slug" value="{{ old('slug', $brand->slug ?? '') }}"
            placeholder="apple, dell, asus" />
    </div>

    {{-- 3. Logo --}}
    <div class="input-group">
        <label>Logo thương hiệu</label>
        <input type="file" id="brandLogo" name="image" accept="image/*" />
        <div id="logoPreview" class="mt-3 {{ isset($brand) && $brand->image ? '' : 'hidden' }}">
            <p class="text-sm text-gray-500 mb-1">
                {{ isset($brand) ? 'Logo hiện tại / Xem trước:' : 'Xem trước:' }}
            </p>
            <img src="{{ isset($brand) && $brand->image ? asset('storage/' . $brand->image) : '' }}"
                alt="Logo Preview" class="w-32 h-32 object-contain border rounded-lg shadow-sm">
        </div>
    </div>

    {{-- 4. Thứ tự --}}
    <div class="input-group">
        <label>Thứ tự hiển thị</label>
        <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $brand->sort_order ?? 0) }}"
            placeholder="0" />
    </div>

    {{-- 5. Nổi bật --}}
    <div class="input-group">
        <label>Thương hiệu nổi bật</label>
        <select name="is_featured">
            <option value="0" {{ old('is_featured', $brand->is_featured ?? 0) == 0 ? 'selected' : '' }}>Không
            </option>
            <option value="1" {{ old('is_featured', $brand->is_featured ?? 0) == 1 ? 'selected' : '' }}>Có</option>
        </select>
    </div>

    {{-- 6. Trạng thái --}}
    <div class="input-group">
        <label>Trạng thái</label>
        <select name="status">
            <option value="1" {{ old('status', $brand->status ?? 1) == 1 ? 'selected' : '' }}>Hiển thị</option>
            <option value="0" {{ old('status', $brand->status ?? 1) == 0 ? 'selected' : '' }}>Ẩn</option>
        </select>
    </div>

    {{-- 7. Mô tả --}}
    <div class="input-group col-span-1 md:col-span-2">
        <label class="font-semibold">Mô tả SEO</label>
        <textarea name="description" rows="4">{{ old('description', $brand->description ?? '') }}</textarea>
    </div>
</div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. Script Slug
            const nameInput = document.getElementById('brandName');
            const slugInput = document.getElementById('slug');
            if (nameInput && slugInput) {
                nameInput.addEventListener('input', function() {
                    const val = this.value;
                    const slug = val.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(
                            /đ/g, "d")
                        .replace(/[^a-z0-9\s-]/g, "").trim().replace(/\s+/g, "-").replace(/-+/g, "-");
                    slugInput.value = slug;
                });
            }

            // 2. Script Preview Ảnh
            const brandLogo = document.getElementById('brandLogo');
            const logoPreviewDiv = document.getElementById('logoPreview');
            const img = logoPreviewDiv.querySelector('img');

            if (brandLogo) {
                brandLogo.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(evt) {
                            img.src = evt.target.result;
                            logoPreviewDiv.classList.remove('hidden');
                        }
                        reader.readAsDataURL(file);
                    }
                });
            }
        });
    </script>
@endpush
