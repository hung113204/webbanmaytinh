{{-- TAB 1: THÔNG TIN CƠ BẢN + ẢNH ĐẠI DIỆN --}}
<div id="tab1" class="tab-content active">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        {{-- Tên sản phẩm --}}
        <div class="input-group">
            <label class="font-semibold block mb-1">Tên sản phẩm <span class="text-red-500">*</span></label>
            <input type="text" name="ten_san_pham" id="productName"
                value="{{ old('ten_san_pham', $product->ten_san_pham ?? '') }}"
                class="form-control w-full p-2 border rounded @error('ten_san_pham') input-error @enderror"
                placeholder="Asus ROG Strix G15..." />
            @error('ten_san_pham')
                <div class="flex items-center mt-2 text-red-600 text-sm">
                    <i class="fas fa-exclamation-triangle mr-1"></i>
                    <span>{{ $message }}</span>
                </div>
            @enderror
        </div>

        {{-- Slug --}}
        <div class="input-group">
            <label class="font-semibold block mb-1">Slug (tự động)</label>
            <input type="text" name="slug" id="slug" value="{{ old('slug', $product->slug ?? '') }}"
                class="form-control w-full p-2 border rounded bg-gray-100" />
        </div>

        {{-- SKU --}}
        <div class="input-group">
            <label class="font-semibold block mb-1">SKU (Mã kho)</label>
            <input type="text" name="ma_sku" value="{{ old('ma_sku', $product->ma_sku ?? '') }}"
                class="form-control w-full p-2 border rounded" placeholder="Bỏ trống để tự động tạo mã" />
            @error('ma_sku')
                <div class="flex items-center mt-2 text-red-600 text-sm">
                    <i class="fas fa-exclamation-triangle mr-1"></i>
                    <span>{{ $message }}</span>
                </div>
            @enderror
        </div>

        {{-- Danh mục (ĐÃ SỬA HIỂN THỊ CHA CON) --}}
        <div class="input-group">
    <label class="font-semibold block mb-1">Danh mục <span class="text-red-500">*</span></label>
    <select name="category_id"
        class="form-control w-full p-2 border rounded @error('category_id') input-error @enderror">
        <option value="">-- Chọn danh mục --</option>
        
        {{-- LEVEL 1: DANH MỤC ÔNG (CHA CỦA CHA) --}}
        @foreach ($categories as $parent)
            <option value="{{ $parent->id }}" style="font-weight: bold; background-color: #eee;"
                {{ (old('category_id') ?? ($product->category_id ?? '')) == $parent->id ? 'selected' : '' }}>
                {{ $parent->name }}
            </option>

            {{-- LEVEL 2: DANH MỤC CHA (CON) --}}
            @if ($parent->children->count() > 0)
                @foreach ($parent->children as $child)
                    <option value="{{ $child->id }}" style="font-weight: 600;"
                        {{ (old('category_id') ?? ($product->category_id ?? '')) == $child->id ? 'selected' : '' }}>
                        &nbsp;&nbsp;&nbsp;-- {{ $child->name }}
                    </option>

                    {{-- LEVEL 3: DANH MỤC CON (CHÁU) --}}
                    @if ($child->children->count() > 0)
                        @foreach ($child->children as $grandchild)
                            <option value="{{ $grandchild->id }}"
                                {{ (old('category_id') ?? ($product->category_id ?? '')) == $grandchild->id ? 'selected' : '' }}>
                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;---- {{ $grandchild->name }}
                            </option>
                        @endforeach
                    @endif
                    
                @endforeach
            @endif
        @endforeach
    </select>
    @error('category_id')
        <div class="flex items-center mt-2 text-red-600 text-sm">
            <i class="fas fa-exclamation-triangle mr-1"></i>
            <span>{{ $message }}</span>
        </div>
    @enderror
</div>

        {{-- Hãng --}}
        <div class="input-group">
            <label class="font-semibold block mb-1">Hãng <span class="text-red-500">*</span></label>
            <select name="brand_id" class="form-control w-full p-2 border rounded">
                <option value="">-- Chọn hãng --</option>
                @foreach ($brands as $brand)
                    <option value="{{ $brand->id }}"
                        {{ (old('brand_id') ?? ($product->brand_id ?? '')) == $brand->id ? 'selected' : '' }}>
                        {{ $brand->name }}
                    </option>
                @endforeach
            </select>
            @error('brand_id')
                <div class="flex items-center mt-2 text-red-600 text-sm">
                    <i class="fas fa-exclamation-triangle mr-1"></i>
                    <span>{{ $message }}</span>
                </div>
            @enderror
        </div>

        {{-- Giá bán --}}
        <div class="input-group">
            <label class="font-semibold block mb-1">Giá bán (VNĐ) <span class="text-red-500">*</span></label>
            <input type="text" name="gia_ban" value="{{ old('gia_ban', $product->gia_ban ?? '') }}"
                class="form-control w-full p-2 border rounded @error('gia_ban') input-error @enderror"
                placeholder="32990000" />
            @error('gia_ban')
                <div class="flex items-center mt-2 text-red-600 text-sm">
                    <i class="fas fa-exclamation-triangle mr-1"></i>
                    <span>{{ $message }}</span>
                </div>
            @enderror
        </div>

        {{-- Giá khuyến mãi --}}
        <div class="input-group">
            <label class="font-semibold block mb-1">Giá khuyến mãi</label>
            <div class="relative">
                <input type="text" name="gia_khuyen_mai" id="gia_khuyen_mai"
                    value="{{ old('gia_khuyen_mai', $product->gia_khuyen_mai ?? '') }}"
                    class="form-control w-full p-2 border rounded" />
                <span id="discount_badge"
                    class="absolute right-2 top-2 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded hidden">-0%</span>
            </div>
        </div>

        {{-- Số lượng --}}
        <div class="input-group">
            <label class="font-semibold block mb-1">Số lượng tồn kho</label>
            <input type="number" name="so_luong" value="{{ old('so_luong', $product->so_luong ?? 10) }}"
                class="form-control w-full p-2 border rounded" />
        </div>

        {{-- Bảo hành --}}
        <div class="input-group">
            <label class="font-semibold block mb-1">Bảo hành</label>
            <input type="text" name="bao_hanh" value="{{ old('bao_hanh', $product->bao_hanh ?? '12 tháng') }}"
                class="form-control w-full p-2 border rounded" />
        </div>

        {{-- ẢNH ĐẠI DIỆN --}}
        <div class="input-group">
            <label class="font-bold block mb-2 text-lg text-blue-800">Ảnh đại diện (Thumbnail) <span
                    class="text-red-500">*</span></label>
            <div style="display: flex; align-items: center; gap: 15px;">
                <input type="file" id="file" class="form-control" accept="image/*" />
                <span id="thumbnailStatus" style="color: #666; font-style: italic;">Chưa chọn ảnh</span>
            </div>

            {{-- Input Hidden chứa đường dẫn --}}
            <input type="hidden" name="anh_dai_dien" id="thumbnailPath"
                value="{{ old('anh_dai_dien', $product->anh_dai_dien ?? '') }}" />
            @error('anh_dai_dien')
                <div class="flex items-center mt-2 text-red-600 text-sm">
                    <i class="fas fa-exclamation-triangle mr-1"></i>
                    <span>{{ $message }}</span>
                </div>
            @enderror

            {{-- Preview Ảnh (Xử lý hiện ảnh cũ nếu có) --}}
            <div id="thumbnailPreview" class="mt-3"
                style="{{ old('anh_dai_dien') || isset($product->anh_dai_dien) ? '' : 'display:none' }}">
                @php
                    $hienThiAnh = old('anh_dai_dien') ?? ($product->anh_dai_dien ?? '');
                @endphp
                @if ($hienThiAnh)
                    <img src="{{ asset('storage/' . $hienThiAnh) }}"
                        style="max-width: 200px; border: 1px solid #ccc; padding: 2px; border-radius: 4px;">
                    <button type="button" id="removeThumbnail"
                        class="text-red-500 text-sm mt-1 underline cursor-pointer border-none bg-transparent">Xóa
                        ảnh</button>
                @endif
            </div>
        </div>

        {{-- Quà tặng --}}
        <div class="input-group col-span-2">
            <label class="font-semibold block mb-1">Quà tặng (mỗi dòng 1 món)</label>
            <textarea name="qua_tang" rows="4" class="form-control w-full p-2 border rounded">{{ old('qua_tang', $product->qua_tang ?? '') }}</textarea>
        </div>

        {{-- Checkbox Trạng thái --}}
        <div class="input-group col-span-2">
            <label class="font-semibold block mb-2">Trạng thái sản phẩm</label>
            <div class="status-options">
                <label class="status-item">
                    <input type="checkbox" name="san_pham_moi" value="1"
                        {{ old('san_pham_moi') ?? ($product->san_pham_moi ?? 0) ? 'checked' : '' }} />
                    <span class="status-content"><i class="fas fa-star"></i> <span>Sản phẩm mới</span></span>
                </label>

                <label class="status-item">
                    <input type="checkbox" name="trang_thai" value="1"
                        {{ old('trang_thai') ?? ($product->trang_thai ?? 1) ? 'checked' : '' }} />
                    <span class="status-content"><i class="fas fa-eye"></i> <span>Hiển thị ngay</span></span>
                </label>
            </div>
        </div>
    </div>
</div>

{{-- TAB 2: MÔ TẢ --}}
<div id="tab2" class="tab-content">
    <div class="input-group mb-4">
        <label class="font-semibold block mb-2">Điểm nổi bật</label>
        <textarea id="editor-highlights" name="tinh_nang">{{ old('tinh_nang', $product->tinh_nang ?? '') }}</textarea>
    </div>
</div>

{{-- TAB 3: THƯ VIỆN ẢNH --}}
<div id="tab3" class="tab-content">
    <div class="input-group mt-4 border p-4 rounded bg-gray-50">
        <label class="font-bold block mb-2 text-lg">Thư viện ảnh chi tiết</label>
        <input type="file" id="uploadImages" multiple class="form-control mb-2" accept="image/*" />
        <span id="fileCount" style="color: #666; font-style: italic;">Chưa chọn ảnh nào</span>
        <input type="hidden" name="gallery_images" id="productImages" value="{{ old('gallery_images') }}">
        <div id="imagePreviewContainer" class="flex flex-wrap gap-2 mt-4" style="clear: both;"></div>
        @if (isset($product) && $product->productImages)
            <div class="mb-4 mt-4">
                <p class="font-semibold mb-2 text-sm text-gray-600">Ảnh hiện tại:</p>
                <div class="flex flex-wrap gap-2">
                    @foreach ($product->productImages as $img)
                        <div class="old-gallery-item" id="old-img-{{ $img->id }}">
                            <img src="{{ asset('storage/' . $img->duong_dan_anh) }}"
                                style="height: 80px; width: auto;">
                            <span class="btn-remove-old" onclick="removeOldImage({{ $img->id }})">×</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>

{{-- TAB 4: THÔNG SỐ --}}
<div id="tab4" class="tab-content">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @php
            $fields = [
                'cpu' => 'CPU',
                'ram' => 'RAM',
                'o_cung' => 'Ổ cứng',
                'card_do_hoa' => 'VGA',
                'man_hinh' => 'Màn hình',
                'camera' => 'Camera',
                'pin' => 'Pin',
                'trong_luong' => 'Trọng lượng',
                'he_dieu_hanh' => 'Hệ điều hành',
            ];
        @endphp
        @foreach ($fields as $name => $label)
            <div class="input-group">
                <label class="font-semibold block mb-1">{{ $label }}</label>
                <input type="text" name="{{ $name }}"
                    value="{{ old($name, $product->specification->$name ?? '') }}"
                    class="form-control w-full p-2 border rounded" />
            </div>
        @endforeach

        <div class="input-group col-span-2">
            <label class="font-semibold block mb-1">Cổng kết nối</label>
            <textarea name="cong_ket_noi" rows="2" class="form-control w-full p-2 border rounded">{{ old('cong_ket_noi', $product->specification->cong_ket_noi ?? '') }}</textarea>
        </div>
    </div>
</div>