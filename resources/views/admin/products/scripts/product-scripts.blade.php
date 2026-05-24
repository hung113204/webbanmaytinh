<script>
    // Cấu hình Ajax Setup
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });

    // (ĐÃ XÓA PHẦN DELETE ĐỂ TRÁNH XUNG ĐỘT VỚI FILE admin-custom.js)

    // =================================================
    // 2. CHỨC NĂNG MỞ MODAL XEM THÔNG SỐ
    // =================================================
    // Lưu ý: Tham số nhận vào là SLUG (chuỗi), không phải ID
    function openSpecsModal(slug) {
        const modal = document.getElementById('specsModal');
        const contentArea = document.getElementById('modalContentArea');
        modal.classList.remove('hidden');

        // Hiện loading
        contentArea.innerHTML = `
            <div class="bg-white p-8 rounded-xl text-center shadow-2xl">
                <i class="fas fa-spinner fa-spin fa-3x text-blue-500 mb-4"></i>
                <p class="text-lg font-semibold text-gray-600">Đang tải thông số...</p>
            </div>
        `;

        // Gọi Ajax: chú ý URL dùng slug
        $.ajax({
            url: '/admin/products/' + slug + '/thongso',
            type: 'GET',
            success: function(response) {
                contentArea.innerHTML = response;
            },
            error: function() {
                contentArea.innerHTML = `
                    <div class="bg-white p-8 rounded-xl text-center text-red-500">
                        <p>Lỗi tải dữ liệu hoặc không tìm thấy sản phẩm!</p>
                        <button onclick="closeSpecsModal()" class="btn btn-secondary mt-2">Đóng</button>
                    </div>
                `;
            }
        });
    }

    // =================================================
    // 3. CHỨC NĂNG ĐÓNG MODAL
    // =================================================
    function closeSpecsModal() {
        document.getElementById('specsModal').classList.add('hidden');
    }

    document.getElementById('specsModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeSpecsModal();
        }
    });

    // =================================================
    // 4. CHỨC NĂNG LƯU NHANH THÔNG SỐ
    // =================================================
    function saveQuickSpecs(slug) {
        let formData = $('#quickSpecsForm').serialize();
        const btnSave = document.querySelector('#quickSpecsForm button.btn-success');

        if (btnSave) {
            var oldText = btnSave.innerHTML;
            btnSave.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang lưu...';
            btnSave.disabled = true;
        }

        $.ajax({
            url: '/admin/products/' + slug + '/updatethongso',
            type: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    // Dùng SweetAlert cho đẹp thay vì alert thường
                    Swal.fire({
                        icon: 'success',
                        title: 'Thành công!',
                        text: 'Cập nhật thông số thành công!',
                        timer: 1500,
                        showConfirmButton: false
                    });
                    closeSpecsModal();
                } else {
                    Swal.fire('Lỗi!', 'Có lỗi xảy ra', 'error');
                }
            },
            error: function(xhr) {
                console.log(xhr.responseText);
                Swal.fire('Lỗi hệ thống!', 'Xem console để biết chi tiết.', 'error');
            },
            complete: function() {
                if (btnSave) {
                    btnSave.innerHTML = oldText;
                    btnSave.disabled = false;
                }
            }
        });
    }
    // =================================================
    // 5. CHỨC NĂNG TÌM KIẾM AJAX (AUTOCOMPLETE)
    // =================================================
    // =================================================
    // CHỨC NĂNG TÌM KIẾM AJAX AUTOCOMPLETE - CẢI TIẾN
    // =================================================
    $(document).ready(function() {

        // 1. Bắt sự kiện khi gõ phím vào ô input
        $('#search_product').on('keyup', function() {
            var query = $(this).val().trim();

            // Chỉ tìm khi gõ nhiều hơn 1 ký tự
            if (query.length > 1) {
                $.ajax({
                    url: "{{ route('admin.products.ajax_search') }}",
                    type: "GET",
                    data: {
                        'query': query
                    },
                    success: function(data) {
                        $('#search_list').html(data);
                        $('#search_list').fadeIn(200); // Hiện với animation
                    },
                    error: function(xhr) {
                        console.error('Lỗi tìm kiếm:', xhr);
                        $('#search_list').html(
                            '<p class="dropdown-item text-center">Có lỗi xảy ra!</p>');
                        $('#search_list').fadeIn(200);
                    }
                });
            } else {
                // Xóa hết chữ thì ẩn dropdown
                $('#search_list').html('');
                $('#search_list').fadeOut(150);
            }
        });

        // 2. Click ra ngoài thì ẩn danh sách gợi ý
        $(document).on('click', function(e) {
            // Kiểm tra click có nằm trong vùng search hay không
            if (!$(e.target).closest('#search_list').length &&
                !$(e.target).is('#search_product')) {
                $('#search_list').fadeOut(150);
            }
        });

        // 3. Khi click vào lại ô input thì hiện lại gợi ý cũ (nếu có)
        $('#search_product').on('focus', function() {
            var content = $('#search_list').html().trim();
            if (content !== '' && $(this).val().trim().length > 1) {
                $('#search_list').fadeIn(200);
            }
        });

        // 4. Khi nhấn ESC thì đóng dropdown
        $('#search_product').on('keydown', function(e) {
            if (e.key === 'Escape') {
                $('#search_list').fadeOut(150);
            }
        });

        // 5. (Optional) Điều hướng bằng phím mũi tên lên/xuống
        var currentIndex = -1;
        var items = [];

        $('#search_product').on('keydown', function(e) {
            items = $('#search_list .dropdown-item').not('.text-center');

            if (items.length === 0) return;

            // Phím xuống
            if (e.key === 'ArrowDown') {
                e.preventDefault();
                currentIndex = (currentIndex + 1) % items.length;
                highlightItem(currentIndex);
            }
            // Phím lên
            else if (e.key === 'ArrowUp') {
                e.preventDefault();
                currentIndex = (currentIndex - 1 + items.length) % items.length;
                highlightItem(currentIndex);
            }
            // Enter
            else if (e.key === 'Enter' && currentIndex >= 0) {
                e.preventDefault();
                items.eq(currentIndex)[0].click();
            }
        });

        function highlightItem(index) {
            items.removeClass('active').css('background-color', '');
            items.eq(index).addClass('active').css('background-color', '#eff6ff');
        }

        // Reset index khi gõ lại
        $('#search_product').on('input', function() {
            currentIndex = -1;
            items = [];
        });
    });
</script>
