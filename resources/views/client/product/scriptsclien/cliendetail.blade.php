<script>
// =========================================================
// CHỨC NĂNG ZOOM - PHIÊN BẢN TỐI ƯU VÀ CHÍNH XÁC
// =========================================================
(function() {
    // Lấy các elements
    const box = document.getElementById('bigImageBox');
    const mainImg = document.getElementById('mainImage');
    const lens = document.getElementById('zoomLens');
    const windowBox = document.getElementById('zoomWindow');
    const windowImg = document.getElementById('zoomWindowImage');

    // Kiểm tra tồn tại
    if (!box || !mainImg || !lens || !windowBox || !windowImg) {
        console.warn('⚠️ Thiếu elements cho zoom');
        return;
    }

    // Tắt zoom trên thiết bị cảm ứng
    if ('ontouchstart' in window) {
        return;
    }

    // CẤU HÌNH
    const ZOOM_LEVEL = 2.0; // Phóng to 2 lần

    // =============================================
    // KHỞI TẠO KHI CHUỘT VÀO ẢNH
    // =============================================
    box.addEventListener('mouseenter', function() {
        const imgWidth = mainImg.offsetWidth;
        const imgHeight = mainImg.offsetHeight;
        
        // Kích thước cửa sổ zoom
        const windowWidth = windowBox.offsetWidth || 450;
        const windowHeight = windowBox.offsetHeight || 450;

        // Tính kích thước thấu kính
        lens.style.width = (windowWidth / ZOOM_LEVEL) + 'px';
        lens.style.height = (windowHeight / ZOOM_LEVEL) + 'px';

        // Kích thước ảnh zoom
        windowImg.style.width = (imgWidth * ZOOM_LEVEL) + 'px';
        windowImg.style.height = (imgHeight * ZOOM_LEVEL) + 'px';

        // Hiển thị
        lens.style.display = 'block';
        windowBox.style.display = 'block';
    });

    // =============================================
    // ẨN KHI CHUỘT RỜI KHỎI ẢNH
    // =============================================
    box.addEventListener('mouseleave', function() {
        lens.style.display = 'none';
        windowBox.style.display = 'none';
    });

    // =============================================
    // XỬ LÝ DI CHUYỂN CHUỘT
    // =============================================
    box.addEventListener('mousemove', function(e) {
        e.preventDefault();

        // Lấy thông tin vị trí
        const rect = box.getBoundingClientRect();
        const imgWidth = mainImg.offsetWidth;
        const imgHeight = mainImg.offsetHeight;
        const lensWidth = parseFloat(lens.style.width);
        const lensHeight = parseFloat(lens.style.height);

        // Tọa độ chuột trong box
        let mouseX = e.pageX - rect.left - window.pageXOffset;
        let mouseY = e.pageY - rect.top - window.pageYOffset;

        // Tính vị trí thấu kính (căn giữa chuột)
        let lensX = mouseX - (lensWidth / 2);
        let lensY = mouseY - (lensHeight / 2);

        // Giới hạn không cho ra ngoài ảnh
        lensX = Math.max(0, Math.min(lensX, imgWidth - lensWidth));
        lensY = Math.max(0, Math.min(lensY, imgHeight - lensHeight));

        // Đặt vị trí thấu kính
        lens.style.left = lensX + 'px';
        lens.style.top = lensY + 'px';

        // Di chuyển ảnh zoom (ngược chiều)
        windowImg.style.left = -(lensX * ZOOM_LEVEL) + 'px';
        windowImg.style.top = -(lensY * ZOOM_LEVEL) + 'px';
    });

})();

// =========================================================
// LIGHTBOX & THUMBNAIL CLICK (Giữ nguyên - Không đổi)
// =========================================================
(function() {
    const mainImage = document.getElementById('mainImage');
    const thumbnails = document.querySelectorAll('.thumbnail');
    const descImages = document.querySelectorAll('.content-desc img');

    const overlay = document.getElementById('lightboxOverlay');
    const lbImage = document.getElementById('lightboxImage');
    const btnClose = document.getElementById('lightboxClose');
    const btnPrev = document.getElementById('lightboxPrev');
    const btnNext = document.getElementById('lightboxNext');
    const lbCounter = document.getElementById('lightboxCounter');

    let gallery = [];
    let currentIndex = 0;

    if (!overlay) return;

    // Hàm mở Lightbox
    function openLightbox(src, isGallery = false) {
        lbImage.src = src;
        overlay.classList.add('active');

        const display = isGallery ? 'flex' : 'none';
        if (btnPrev) btnPrev.style.display = display;
        if (btnNext) btnNext.style.display = display;
        if (lbCounter) lbCounter.style.display = display;
    }

    // A. Xử lý khi click Thumbnail (Đổi ảnh chính)
    thumbnails.forEach(thumb => {
        thumb.addEventListener('click', function() {
            const imgTag = this.querySelector('img');
            if (!imgTag) return;

            thumbnails.forEach(t => t.classList.remove('active'));
            this.classList.add('active');

            mainImage.style.opacity = 0;
            setTimeout(() => {
                mainImage.src = imgTag.src;
                // CẬP NHẬT ẢNH ZOOM WINDOW KHI ĐỔI THUMBNAIL
                const zoomImg = document.getElementById('zoomWindowImage');
                if (zoomImg) zoomImg.src = imgTag.src;
                mainImage.style.opacity = 1;
            }, 200);
        });
    });

    // B. Xử lý khi click Ảnh Chính (Mở Album)
    if (mainImage) {
        mainImage.addEventListener('click', (e) => {
            e.preventDefault();
            gallery = [];
            
            thumbnails.forEach(t => {
                const i = t.querySelector('img');
                if (i) gallery.push(i.src);
            });
            
            if (gallery.length === 0) gallery.push(mainImage.src);

            currentIndex = gallery.indexOf(mainImage.src);
            if (currentIndex === -1) currentIndex = 0;

            openLightbox(gallery[currentIndex], true);
            updateCounter();
        });
    }

    // C. Xử lý khi click Ảnh Mô Tả (Mở ảnh lẻ)
    if (descImages.length > 0) {
        descImages.forEach(img => {
            img.style.cursor = 'zoom-in';
            img.addEventListener('click', function() {
                openLightbox(this.src, false);
            });
        });
    }

    // Các hàm hỗ trợ Gallery
    function updateCounter() {
        if (lbCounter) lbCounter.innerText = `${currentIndex + 1} / ${gallery.length}`;
    }

    function changeImage(step) {
        currentIndex = (currentIndex + step + gallery.length) % gallery.length;
        lbImage.src = gallery[currentIndex];
        updateCounter();
    }

    if (btnPrev) btnPrev.addEventListener('click', (e) => {
        e.stopPropagation();
        changeImage(-1);
    });
    
    if (btnNext) btnNext.addEventListener('click', (e) => {
        e.stopPropagation();
        changeImage(1);
    });
    
    if (btnClose) btnClose.addEventListener('click', () => overlay.classList.remove('active'));
    
    overlay.addEventListener('click', (e) => {
        if (e.target === overlay) overlay.classList.remove('active');
    });
})();

// =========================================================
// THUMBNAIL SCROLL (Giữ nguyên)
// =========================================================
(function() {
    const container = document.getElementById('thumbnail-container');
    const leftBtn = document.getElementById('thumb-scroll-left');
    const rightBtn = document.getElementById('thumb-scroll-right');

    if (!container || !leftBtn || !rightBtn) return;

    const scrollStep = 100;

    leftBtn.addEventListener('click', () => {
        container.scrollBy({
            left: -scrollStep,
            behavior: 'smooth'
        });
    });

    rightBtn.addEventListener('click', () => {
        container.scrollBy({
            left: scrollStep,
            behavior: 'smooth'
        });
    });
})();

// =========================================================
// REQUIRE LOGIN (Giữ nguyên)
// =========================================================
function requireLogin() {
    Swal.fire({
        title: 'Bạn chưa đăng nhập!',
        text: "Vui lòng đăng nhập để thực hiện mua hàng và hưởng các ưu đãi thành viên.",
        imageUrl: '{{ asset('frontend/asset/images/img/rong_tf_like.png') }}',
        imageWidth: 250,
        imageHeight: 150,
        imageAlt: 'Logo LaptopTF',
        showCancelButton: true,
        confirmButtonColor: '#d32f2f',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="fas fa-sign-in-alt"></i> Đăng nhập ngay',
        cancelButtonText: 'Đăng ký tài khoản',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "{{ route('client.login') }}";
        } else if (result.dismiss === Swal.DismissReason.cancel) {
            window.location.href = "{{ route('client.register') }}";
        }
    });
}
</script>