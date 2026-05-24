@extends('admin.layouts.main')
@section('title', 'Thêm sản phẩm mới')

@push('styles')
    <script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
@endpush

@section('content')
    <div class="flex justify-between items-center mb-8">
        <h2 class="page-title text-3xl font-bold">Thêm Sản phẩm</h2>
        <a href="{{ route('admin.products.index') }}" class="btn btn-info">
            <i class="fas fa-arrow-left"></i> Quay lại danh sách
        </a>
    </div>

    {{-- MENU TABS --}}
    <div class="tabs flex gap-4 border-b mb-6">
        <button type="button" class="tab-btn active py-2 px-4" data-tab="tab1">1. Thông tin cơ bản</button>
        <button type="button" class="tab-btn py-2 px-4" data-tab="tab2">2. Mô tả & Tính năng</button>
        <button type="button" class="tab-btn py-2 px-4" data-tab="tab3">3. Thư viện ảnh</button>
        <button type="button" class="tab-btn py-2 px-4" data-tab="tab4">4. Thông số kỹ thuật</button>
    </div>

    <form id="productForm" action="{{ route('admin.products.store') }}" method="POST">
        @csrf
        @include('admin.products.form')
        <div class="mt-10 flex justify-end gap-4">
            <a href="{{ route('admin.products.index') }}"
                class="btn btn-warning"> <i class="fas fa-times"></i>Hủy</a>
            <button type="submit"
                class="btn btn-success px-8"><i class="fas fa-save"></i>Lưu
                sản phẩm</button>
        </div>
    </form>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            if (document.querySelector('#editor-highlights')) {
                ClassicEditor
                    .create(document.querySelector('#editor-highlights'), {
                        // Bạn có thể thêm cấu hình toolbar tại đây nếu muốn (hoặc để mặc định)
                        toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList',
                            'blockQuote', 'undo', 'redo'
                        ]
                    })
                    .catch(error => {
                        console.error(error);
                    });
            }

            // 5. TÍNH TOÁN GIÁ & FORMAT TIỀN TỆ (Giữ nguyên)
            const giaBanInput = document.querySelector('input[name="gia_ban"]');
            const giaKMInput = document.querySelector('input[name="gia_khuyen_mai"]');
            const discountBadge = document.getElementById('discount_badge');

            // Hàm định dạng số thành tiền tệ (1000000 => 1.000.000)
            function formatCurrency(input) {
                let value = input.value.replace(/\D/g, '');
                if (value) {
                    input.value = new Intl.NumberFormat('vi-VN').format(value);
                }
                return value;
            }

            function calculateDiscount() {
                formatCurrency(giaBanInput);
                formatCurrency(giaKMInput);

                let giaBan = parseFloat(giaBanInput.value.replace(/\./g, '')) || 0;
                let giaKM = parseFloat(giaKMInput.value.replace(/\./g, '')) || 0;

                if (giaBan > 0 && giaKM > 0) {
                    if (giaKM < giaBan) {
                        let phanTram = ((giaBan - giaKM) / giaBan) * 100;
                        let phanTramTron = Math.round(phanTram);

                        discountBadge.innerText = `Giảm ${phanTramTron}%`;
                        discountBadge.className =
                            "absolute right-2 top-2 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded";
                        discountBadge.classList.remove('hidden');
                    } else {
                        discountBadge.innerText = "Lỗi: Giá KM > Giá gốc!";
                        discountBadge.className =
                            "absolute right-2 top-2 bg-yellow-500 text-black text-xs font-bold px-2 py-1 rounded";
                        discountBadge.classList.remove('hidden');
                    }
                } else {
                    discountBadge.classList.add('hidden');
                }
            }

            if (giaBanInput && giaKMInput) {
                giaBanInput.addEventListener('input', calculateDiscount);
                giaKMInput.addEventListener('input', calculateDiscount);
            }
        });
    </script>

    <script src="{{ asset('backend/asset/js/product_ajax.js') }}"></script>
@endpush
