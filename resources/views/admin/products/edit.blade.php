@extends('admin.layouts.main')
@section('title', 'Cập nhật sản phẩm')

@push('styles')
    <script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
@endpush

@section('content')
    <div class="flex justify-between items-center mb-8 gap-4">
        <h4 class="page-title text-3xl font-bold">
            Cập nhật: <span class="text-blue-600">{{ Str::limit($product->ten_san_pham, 40, '...') }}</span>
        </h4>
        <a href="{{ route('admin.products.index') }}" class="btn btn-info shrink-0 whitespace-nowrap bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
            <i class="fas fa-arrow-left"></i> Quay lại danh sách
        </a>
    </div>

    {{-- TABS --}}
    <div class="tabs flex gap-4 border-b mb-6">
        <button type="button" class="tab-btn active py-2 px-4" data-tab="tab1">1. Thông tin cơ bản</button>
        <button type="button" class="tab-btn py-2 px-4" data-tab="tab2">2. Mô tả & Tính năng</button>
        <button type="button" class="tab-btn py-2 px-4" data-tab="tab3">3. Thư viện ảnh</button>
        <button type="button" class="tab-btn py-2 px-4" data-tab="tab4">4. Thông số kỹ thuật</button>
    </div>

    <form id="productForm" 
          action="{{ route('admin.products.update', $product->slug) }}" 
          method="POST" 
          enctype="multipart/form-data">

        @csrf
        @method('PUT') 

       
        @include('admin.products.form')

        {{-- BUTTONS --}}
       <div class="mt-10 flex justify-end gap-4">
            <a href="{{ route('admin.products.index') }}" class="btn btn-warning"><i class="fas fa-times"></i>Hủy bỏ</a>
            <button type="submit" class="btn btn-success px-8">
                <i class="fas fa-check"></i> Cập nhật sản phẩm
            </button>
        </div>
    </form>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Xóa ảnh cũ gallery
        function removeOldImage(id) {
            Swal.fire({
                title: 'Xóa ảnh này?', text: "Ảnh sẽ bị xóa sau khi bạn bấm Cập nhật.", icon: 'warning',
                showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Đồng ý', cancelButtonText: 'Hủy'
            }).then((result) => {
                if (result.isConfirmed) {
                    const element = document.getElementById('old-img-' + id);
                    if(element) element.remove();
                    let input = document.createElement('input');
                    input.type = 'hidden'; input.name = 'deleted_images[]'; input.value = id;
                    document.getElementById('productForm').appendChild(input);
                }
            })
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Tabs Logic
            const tabs = document.querySelectorAll('.tab-btn');
            const contents = document.querySelectorAll('.tab-content');
            if(document.querySelector('.tab-content.active') === null) document.getElementById('tab1').classList.add('active');
            
            tabs.forEach(btn => {
                btn.addEventListener('click', function() {
                    const tabId = this.dataset.tab;
                    tabs.forEach(b => b.classList.remove('active')); 
                    contents.forEach(c => c.classList.remove('active'));
                    this.classList.add('active'); 
                    const contentDiv = document.getElementById(tabId);
                    if(contentDiv) contentDiv.classList.add('active');
                });
            });

            // CKEditor
            const commonToolbar = ['heading', '|', 'bold', 'italic', 'bulletedList', 'numberedList', 'blockQuote', '|', 'undo', 'redo'];
            if (document.querySelector('#editor-highlights')) ClassicEditor.create(document.querySelector('#editor-highlights'), { toolbar: commonToolbar }).catch(e => {});

            // Tính giá & Format tiền tệ
            const giaBanInput = document.querySelector('input[name="gia_ban"]');
            const giaKMInput = document.querySelector('input[name="gia_khuyen_mai"]');
            const discountBadge = document.getElementById('discount_badge');

            function formatCurrency(input) {
                let value = input.value.replace(/\D/g, '');
                if (value) input.value = new Intl.NumberFormat('vi-VN').format(value);
            }
            function calculateDiscount() {
                if(!giaBanInput || !giaKMInput) return;
                formatCurrency(giaBanInput); formatCurrency(giaKMInput);
                let giaBan = parseFloat(giaBanInput.value.replace(/\./g, '')) || 0;
                let giaKM = parseFloat(giaKMInput.value.replace(/\./g, '')) || 0;

                if (giaBan > 0 && giaKM > 0 && giaKM < giaBan) {
                    let phanTram = Math.round(((giaBan - giaKM) / giaBan) * 100);
                    discountBadge.innerText = `Giảm ${phanTram}%`;
                    discountBadge.className = "absolute right-2 top-2 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded";
                    discountBadge.classList.remove('hidden');
                } else {
                    if(discountBadge) discountBadge.classList.add('hidden');
                }
            }
            if (giaBanInput && giaKMInput) {
                giaBanInput.addEventListener('input', calculateDiscount); 
                giaKMInput.addEventListener('input', calculateDiscount);
                calculateDiscount();
            }
        });
    </script>
    <script src="{{ asset('backend/asset/js/product_ajax.js') }}"></script>
@endpush