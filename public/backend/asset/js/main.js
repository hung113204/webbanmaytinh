document.addEventListener("DOMContentLoaded", () => {
    const menuBtn = document.getElementById("menuBtn");
    if (menuBtn) {
        menuBtn.addEventListener("click", () => {
            document.querySelector(".sidebar").classList.toggle("open");
        });
    }

    const currentPath = window.location.pathname.replace(/\/+$/g, "");
    document.querySelectorAll(".nav-link").forEach((link) => {
        const href = link.getAttribute("href");
        if (!href || href === "#") return;
        const normalizedHref = href.replace(/\/+$/g, "");
        if (normalizedHref === currentPath) {
            link.classList.add("active");
        }
    });

    // 3. Tab functionality (Chuyển tab Thêm sản phẩm)
    document.querySelectorAll(".tab-btn").forEach((btn) => {
        btn.addEventListener("click", () => {
            const tabId = btn.dataset.tab;

            // Remove active cũ
            document
                .querySelectorAll(".tab-btn")
                .forEach((b) => b.classList.remove("active"));
            document
                .querySelectorAll(".tab-content")
                .forEach((c) => c.classList.remove("active"));

            // Add active mới
            btn.classList.add("active");
            const el = document.getElementById(tabId);
            if (el) el.classList.add("active");
        });
    });

    const nameInput =
        document.getElementById("brandName") ||
        document.getElementById("productName") ||
        document.getElementById("categoryName") ||
        document.getElementById("ten_danh_muc") ||
        document.getElementById("newName"); // Đã thêm dòng này

    const slugInput =
        document.getElementById("brandSlug") || document.getElementById("slug");

    if (nameInput && slugInput) {
        nameInput.addEventListener("input", function () {
            const val = this.value.trim();
            const slug = val
                .toLowerCase()
                .normalize("NFD")
                .replace(/[\u0300-\u036f]/g, "")
                .replace(/đ/g, "d")
                .replace(/[^a-z0-9\s-]/g, "")
                .replace(/\s+/g, "-")
                .replace(/-+/g, "-")
                .replace(/^-+|-+$/g, ""); // Xử lý thêm gạch ngang đầu cuối cho sạch
            slugInput.value = slug;
        });
    }

    const modals = document.querySelectorAll('[id$="Modal"]'); // Chọn tất cả id kết thúc bằng Modal
    modals.forEach((modal) => {
        modal.addEventListener("click", function (e) {
            if (e.target === this) {
                this.classList.add("hidden");
            }
        });
    });
});

function previewImage(event) {
    const file = event.target.files[0];
    const preview = document.getElementById("previewAvatar");
    if (file && preview) {
        const reader = new FileReader();
        reader.onload = function (e) {
            preview.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
}

function openAddBrandModal() {
    const form = document.getElementById("brandForm");
    if (form) form.reset(); // Reset form khi mở mới

    const title = document.getElementById("modalTitle");
    if (title) title.textContent = "Thêm hãng mới";

    document.getElementById("brandModal").classList.remove("hidden");
}

function closeBrandModal() {
    document.getElementById("brandModal").classList.add("hidden");
}

// Hàm này hỗ trợ điền dữ liệu vào form khi bấm Sửa (Edit)
function editBrand(id, name, slug) {
    document.getElementById("modalTitle").textContent = "Sửa hãng";

    document.getElementById("brandId").value = id;
    document.getElementById("brandName").value = name;
    document.getElementById("brandSlug").value = slug;

    document.getElementById("brandModal").classList.remove("hidden");
}

function openSpecsModal() {
    document.getElementById("specsModal").classList.remove("hidden");
}

function closeSpecsModal() {
    document.getElementById("specsModal").classList.add("hidden");
}

// js của trang đăng nhập đăng ký
document.addEventListener("DOMContentLoaded", () => {
    const slides = document.querySelector(".slides");

    // Chỉ chạy nếu tìm thấy class .slides (tức là đang ở trang Login/Register)
    if (slides) {
        const bars = document.querySelectorAll(".bar");
        const prevBtn = document.querySelector(".prev-btn");
        const nextBtn = document.querySelector(".next-btn");
        let currentSlide = 0;
        const totalSlides = bars.length;

        function goToSlide(index) {
            currentSlide = index;
            // Dùng template literal (dấu backtick `)
            slides.style.transform = `translateX(-${currentSlide * 100}%)`;

            bars.forEach((bar, i) => {
                bar.classList.toggle("active", i === currentSlide);
            });
        }

        if (nextBtn)
            nextBtn.onclick = () => goToSlide((currentSlide + 1) % totalSlides);
        if (prevBtn)
            prevBtn.onclick = () =>
                goToSlide((currentSlide - 1 + totalSlides) % totalSlides);

        bars.forEach((bar) => {
            bar.onclick = () => goToSlide(parseInt(bar.dataset.slide));
        });

        // Auto play
        let autoPlay = setInterval(() => {
            goToSlide((currentSlide + 1) % totalSlides);
        }, 6000);

        const sliderContainer = document.querySelector(".slider");
        if (sliderContainer) {
            sliderContainer.addEventListener("mouseenter", () =>
                clearInterval(autoPlay)
            );
            sliderContainer.addEventListener("mouseleave", () => {
                autoPlay = setInterval(
                    () => goToSlide((currentSlide + 1) % totalSlides),
                    6000
                );
            });
        }
    }
});
document.addEventListener("DOMContentLoaded", () => {
    // --- XỬ LÝ NÚT MENU SIDEBAR ---
    const menuBtn = document.getElementById("menuBtn");
    const sidebar = document.querySelector(".sidebar");
    const mainContent = document.querySelector(".main-content");
    const overlay = document.createElement("div");

    // Tạo overlay cho mobile
    overlay.className = "sidebar-overlay";
    overlay.style.cssText = `
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 999;
        display: none;
        opacity: 0;
        transition: opacity 0.3s ease;
    `;
    document.body.appendChild(overlay);

    if (menuBtn && sidebar) {
        // Xử lý click vào nút menu
        menuBtn.addEventListener("click", function (e) {
            e.stopPropagation();

            if (window.innerWidth <= 992) {
                // --- MOBILE: Toggle sidebar open/close ---
                const isOpen = sidebar.classList.toggle("open");

                if (isOpen) {
                    overlay.style.display = "block";
                    setTimeout(() => (overlay.style.opacity = "1"), 10);
                    document.body.style.overflow = "hidden"; // Ngăn scroll
                } else {
                    overlay.style.opacity = "0";
                    setTimeout(() => (overlay.style.display = "none"), 300);
                    document.body.style.overflow = "";
                }
            } else {
                // --- DESKTOP: Toggle collapsed state ---
                sidebar.classList.toggle("collapsed");
                if (mainContent) {
                    mainContent.classList.toggle("collapsed");
                }
            }
        });

        // Click overlay để đóng sidebar (mobile)
        overlay.addEventListener("click", function () {
            sidebar.classList.remove("open");
            overlay.style.opacity = "0";
            setTimeout(() => (overlay.style.display = "none"), 300);
            document.body.style.overflow = "";
        });

        // Click ra ngoài sidebar để đóng (mobile)
        document.addEventListener("click", function (e) {
            if (
                window.innerWidth <= 992 &&
                sidebar.classList.contains("open")
            ) {
                if (
                    !sidebar.contains(e.target) &&
                    !menuBtn.contains(e.target)
                ) {
                    sidebar.classList.remove("open");
                    overlay.style.opacity = "0";
                    setTimeout(() => (overlay.style.display = "none"), 300);
                    document.body.style.overflow = "";
                }
            }
        });

        // Xử lý khi resize window
        let resizeTimer;
        window.addEventListener("resize", function () {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(() => {
                if (window.innerWidth > 992) {
                    // Chuyển sang desktop: reset mobile states
                    sidebar.classList.remove("open");
                    overlay.style.display = "none";
                    document.body.style.overflow = "";
                } else {
                    // Chuyển sang mobile: reset desktop states
                    sidebar.classList.remove("collapsed");
                    if (mainContent) {
                        mainContent.classList.remove("collapsed");
                    }
                }
            }, 250);
        });
    }
});
