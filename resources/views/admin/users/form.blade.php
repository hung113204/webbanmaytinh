<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    {{-- 1. Họ tên --}}
    <div class="input-group">
        <label>Họ tên <span class="text-red-500">*</span></label>
        <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" placeholder="Nguyễn Văn A"
            class="w-full px-4 py-2 border rounded-lg" autocomplete="off" />
        @error('name')
            <div class="flex items-center mt-2 text-red-600 text-sm">
                <i class="fas fa-exclamation-triangle mr-1"></i> <span>{{ $message }}</span>
            </div>
        @enderror
    </div>

    {{-- 2. Email --}}
    <div class="input-group">
        <label>Email <span class="text-red-500">*</span></label>
        <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}"
            placeholder="email@example.com" class="w-full px-4 py-2 border rounded-lg" autocomplete="off" />
        @error('email')
            <div class="flex items-center mt-2 text-red-600 text-sm">
                <i class="fas fa-exclamation-triangle mr-1"></i> <span>{{ $message }}</span>
            </div>
        @enderror
    </div>

    {{-- 3. Số điện thoại --}}
    <div class="input-group">
        <label>Số điện thoại</label>
        <input type="text" name="so_dien_thoai" value="{{ old('so_dien_thoai', $user->so_dien_thoai ?? '') }}"
            class="!w-full !px-4 !py-2 !border !rounded-lg focus:!border-blue-500 focus:!ring-2"
            placeholder="095768****" maxlength="10" pattern="0[0-9]{9}" />
        @error('so_dien_thoai')
            <div class="flex items-center mt-2 text-red-600 text-sm">
                <i class="fas fa-exclamation-triangle mr-1"></i> <span>{{ $message }}</span>
            </div>
        @enderror
    </div>

    {{-- 4. Mật khẩu (Xử lý thông minh: Hiện sao đỏ nếu là Create, hiện gợi ý nếu là Edit) --}}
    <div class="input-group">
        <label>
            Mật khẩu
            @if (!isset($user))
                <span class="text-red-500">*</span>
            @endif
        </label>

        <input type="password" name="password" placeholder="********" class="w-full px-4 py-2 border rounded-lg"
            autocomplete="new-password" />

        @if (isset($user))
            <p class="text-xs text-gray-500 mt-1 italic">* Bỏ trống nếu muốn giữ nguyên mật khẩu cũ</p>
        @endif

        @error('password')
            <div class="flex items-center mt-2 text-red-600 text-sm">
                <i class="fas fa-exclamation-triangle mr-1"></i>
                <span>{{ $message }}</span>
            </div>
        @enderror
    </div>
    {{-- 5. Ngày sinh --}}
    <div class="input-group">
        <label>Ngày sinh</label>
        <input type="date" name="ngay_sinh" value="{{ old('ngay_sinh', $user->ngay_sinh ?? '') }}"
            class="w-full px-4 py-2 border rounded-lg" />
        @error('ngay_sinh')
            <div class="flex items-center mt-2 text-red-600 text-sm">
                <i class="fas fa-exclamation-triangle mr-1"></i> <span>{{ $message }}</span>
            </div>
        @enderror
    </div>

    {{-- 6. Giới tính (Đã bỏ nền trắng như bạn yêu cầu) --}}
    <div class="input-group">
        <label>Giới tính</label>
        <div class="flex items-center gap-6 mt-1 h-[42px]">
            <label class="flex items-center cursor-pointer hover:text-blue-600">
                <input type="radio" name="gioi_tinh" value="1" class="w-4 h-4 text-blue-600 focus:ring-blue-500"
                    {{ old('gioi_tinh', $user->gioi_tinh ?? 1) == 1 ? 'checked' : '' }}>
                <span class="ml-2 font-medium">Nam</span>
            </label>

            <label class="flex items-center cursor-pointer hover:text-pink-600">
                <input type="radio" name="gioi_tinh" value="0" class="w-4 h-4 text-pink-600 focus:ring-pink-500"
                    {{ old('gioi_tinh', $user->gioi_tinh ?? -1) == 0 ? 'checked' : '' }}>
                <span class="ml-2 font-medium">Nữ</span>
            </label>
        </div>
    </div>

    {{-- 7. Vai trò --}}
    <div class="input-group">
        <label>Vai trò <span class="text-red-500">*</span></label>
        <select name="id_vai_tro" class="w-full px-4 py-2 border rounded-lg">
            <option value="">-- Chọn vai trò --</option>
            <option value="2" {{ (old('id_vai_tro') ?? ($user->id_vai_tro ?? '')) == 2 ? 'selected' : '' }}>Khách
                hàng</option>
            <option value="1" {{ (old('id_vai_tro') ?? ($user->id_vai_tro ?? '')) == 1 ? 'selected' : '' }}>Admin
                (Quản trị)</option>
        </select>
        @error('id_vai_tro')
            <div class="flex items-center mt-2 text-red-600 text-sm">
                <i class="fas fa-exclamation-triangle mr-1"></i> <span>{{ $message }}</span>
            </div>
        @enderror
    </div>

    {{-- 8. Trạng thái --}}
    <div class="input-group">
        <label>Trạng thái <span class="text-red-500">*</span></label>
        <select name="status" class="w-full px-4 py-2 border rounded-lg">
            <option value="1" {{ (old('status') ?? ($user->status ?? 1)) == 1 ? 'selected' : '' }}>Hoạt động
            </option>
            <option value="0" {{ (old('status') ?? ($user->status ?? -1)) == 0 ? 'selected' : '' }}>Tạm khóa
            </option>
        </select>
    </div>

    {{-- 9. Địa chỉ (Chiếm 2 cột) --}}
    <div class="input-group col-span-2">
        <label>Địa chỉ</label>
        <textarea name="dia_chi" rows="3" class="w-full px-4 py-2 border rounded-lg" placeholder="Nhập địa chỉ...">{{ old('dia_chi', $user->dia_chi ?? '') }}</textarea>
    </div>
</div>
@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. Hàm dùng để tắt lỗi (Chỉ chạy khi điều kiện đúng)
            function hideError(input) {
                const parentDiv = input.closest('.input-group') || input.parentElement;
                const errorDiv = parentDiv.querySelector('.text-red-600');

                // Ẩn dòng chữ đỏ
                if (errorDiv) {
                    errorDiv.style.display = 'none';
                }
                // Xóa viền đỏ
                input.classList.remove('border-red-500', 'input-error');
            }

            // 2. Hàm kiểm tra Email bằng Regex (Biểu thức chính quy)
            function isValidEmail(email) {
                return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
            }

            // 3. Lắng nghe sự kiện trên toàn bộ form
            const allInputs = document.querySelectorAll('input, select, textarea');

            allInputs.forEach(input => {
                // QUAN TRỌNG: Dùng sự kiện 'input' (khi gõ) và 'change' (khi chọn select)
                // Thay vì viết rời, ta gộp chung logic xử lý sự kiện
                ['input', 'change'].forEach(eventType => {
                    input.addEventListener(eventType, function() {
                        const val = this.value.trim(); // Giá trị người dùng nhập
                        const name = this.name; // Tên của ô input (để phân loại)

                        // --- LOGIC KIỂM TRA TỪNG TRƯỜNG HỢP ---

                        // CASE 1: HỌ TÊN (Phải >= 2 từ)
                        if (name === 'name') {
                            const words = val.split(/\s+/); // Tách chuỗi bằng khoảng trắng
                            // Logic: Phải có ít nhất 2 từ, và từ thứ 2 phải có ký tự
                            if (words.length >= 2 && words[1].length > 0) {
                                hideError(this);
                            }
                        }

                        // CASE 2: EMAIL (Phải đúng định dạng a@b.c)
                        else if (name === 'email') {
                            if (isValidEmail(val)) {
                                hideError(this);
                            }
                        }

                        // CASE 3: SỐ ĐIỆN THOẠI (Phải >= 10 số)
                        else if (name === 'so_dien_thoai') {
                            // Regex: Bắt đầu bằng 0 (^0), theo sau là 9 chữ số bất kỳ (\d{9})
                            // Tổng cộng là 10 số.
                            const phoneRegex = /^0\d{9}$/;

                            if (phoneRegex.test(val)) {
                                hideError(this);
                            }
                            // Nếu nhập "9382345676" -> phoneRegex.test trả về false -> Lỗi VẪN HIỆN
                        }

                        // CASE 4: MẬT KHẨU (Phải >= 6 ký tự)
                        else if (name === 'password') {
                            if (val.length >= 6) {
                                hideError(this);
                            }
                        }

                        // CASE 5: CÁC THẺ SELECT/DROPDOWN (Phải chọn giá trị khác rỗng)
                        else if (this.tagName === 'SELECT') {
                            if (val !== '') {
                                hideError(this);
                            }
                        }

                        // CASE MẶC ĐỊNH CHO CÁC Ô KHÁC (Địa chỉ, ngày sinh...)
                        // Chỉ cần có nhập dữ liệu là tắt lỗi
                        else {
                            if (val.length > 0) {
                                hideError(this);
                            }
                        }
                    });
                });
            });
        });
    </script>
@endpush
