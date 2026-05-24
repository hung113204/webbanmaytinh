document.addEventListener("DOMContentLoaded", function () {
    const track = document.querySelector(".slides-inner");
    if (!track || track.querySelector("#first-clone")) return;

    let slides = document.querySelectorAll(".slide");
    if (!slides || slides.length === 0) return;
    let getSlideWidth = () =>
        document.querySelector(".main-slider").getBoundingClientRect().width;
    let slideWidth = getSlideWidth();
    const firstClone = slides[0].cloneNode(true);
    const lastClone = slides[slides.length - 1].cloneNode(true);

    firstClone.id = "first-clone";
    lastClone.id = "last-clone";

    track.appendChild(firstClone);
    track.prepend(lastClone);

    slides = document.querySelectorAll(".slide");

    let index = 1;
    let isDragging = false;
    let startPos = 0;
    let currentTranslate = 0;
    let prevTranslate = 0;
    let animationID;
    let autoPlayTimer;

    currentTranslate = -slideWidth * index;
    track.style.transform = `translateX(${currentTranslate}px)`;
    function startAutoPlay() {
        clearInterval(autoPlayTimer);
        autoPlayTimer = setInterval(() => {
            if (!isDragging) {
                index++;
                moveToIndex(true);
            }
        }, 4000);
    }

    function stopAutoPlay() {
        clearInterval(autoPlayTimer);
    }
    function moveToIndex(withTransition = true) {
        track.style.transition = withTransition
            ? "transform 0.5s ease-out"
            : "none";
        currentTranslate = -slideWidth * index;
        prevTranslate = currentTranslate;
        track.style.transform = `translateX(${currentTranslate}px)`;
        updateDots();
    }
    track.addEventListener("transitionend", () => {
        const currentSlideId = slides[index].id;
        if (currentSlideId === "first-clone") {
            track.style.transition = "none";
            index = 1;
            track.style.transform = `translateX(${-slideWidth * index}px)`;
            currentTranslate = -slideWidth * index;
        }
        if (currentSlideId === "last-clone") {
            track.style.transition = "none";
            index = slides.length - 2;
            track.style.transform = `translateX(${-slideWidth * index}px)`;
            currentTranslate = -slideWidth * index;
        }
    });
    const dots = document.querySelectorAll(".dot");

    function updateDots() {
        dots.forEach((d) => d.classList.remove("active"));
        let realIndex = index - 1;
        if (index === 0) realIndex = dots.length - 1;
        if (index === slides.length - 1) realIndex = 0;
        if (dots[realIndex]) dots[realIndex].classList.add("active");
    }

    dots.forEach((dot, i) => {
        dot.addEventListener("click", () => {
            stopAutoPlay();
            index = i + 1;
            moveToIndex(true);
            startAutoPlay();
        });
    });
    slides.forEach((slide) => {
        slide.addEventListener("dragstart", (e) => e.preventDefault());

        // Touch
        slide.addEventListener("touchstart", handleStart);
        slide.addEventListener("touchmove", handleMove);
        slide.addEventListener("touchend", handleEnd);

        // Mouse
        slide.addEventListener("mousedown", handleStart);
        slide.addEventListener("mousemove", handleMove);
        slide.addEventListener("mouseup", handleEnd);
        slide.addEventListener("mouseleave", () => {
            if (isDragging) handleEnd();
        });
    });

    function handleStart(e) {
        stopAutoPlay();
        isDragging = true;
        startPos = e.type.includes("mouse") ? e.pageX : e.touches[0].clientX;
        animationID = requestAnimationFrame(animation);
        track.style.cursor = "grabbing";
        track.style.transition = "none";
    }

    function handleMove(e) {
        if (!isDragging) return;
        const currentPos = e.type.includes("mouse")
            ? e.pageX
            : e.touches[0].clientX;
        currentTranslate = prevTranslate + currentPos - startPos;
        track.style.transform = `translateX(${currentTranslate}px)`;
    }

    function handleEnd() {
        if (!isDragging) return;
        isDragging = false;
        cancelAnimationFrame(animationID);
        track.style.cursor = "grab";
        const movedBy = currentTranslate - prevTranslate;
        if (movedBy < -100) index++;
        if (movedBy > 100) index--;
        moveToIndex(true);
        startAutoPlay();
    }

    function animation() {
        if (isDragging) requestAnimationFrame(animation);
    }

    window.addEventListener("resize", () => {
        slideWidth = getSlideWidth();
        track.style.transition = "none";
        currentTranslate = -slideWidth * index;
        prevTranslate = currentTranslate;
        track.style.transform = `translateX(${currentTranslate}px)`;
    });

    updateDots();
    startAutoPlay();
});

// PHẦN ACER: CHỨC NĂNG SẮP XẾP & SLIDER
document.addEventListener("DOMContentLoaded", function () {
    const sortButtons = document.querySelectorAll(".sort-buttons .sort-btn");
    const productContainer = document.querySelector(".full-product-grid-new");
    if (productContainer && sortButtons.length > 0) {
        const products = Array.from(
            productContainer.querySelectorAll(".product-card")
        );
        const originalProducts = [...products]; // Lưu thứ tự gốc
        function getPrice(product) {
            const priceElement = product.querySelector(".current-price");
            return priceElement
                ? parseInt(
                      priceElement.innerText.replace(/\./g, "").replace("đ", "")
                  )
                : 0;
        }

        // Hàm lấy % giảm giá
        function getDiscount(product) {
            const discountElement = product.querySelector(".badge-sale");
            return discountElement
                ? parseInt(discountElement.innerText.replace(/\D/g, ""))
                : 0;
        }

        sortButtons.forEach((btn) => {
            btn.addEventListener("click", function () {
                // Đổi màu nút active
                sortButtons.forEach((b) => b.classList.remove("active"));
                this.classList.add("active");

                let sortedProducts = [];
                const type = this.innerText.trim(); // Lấy chữ trong nút

                if (type.includes("Giá Thấp - Cao")) {
                    sortedProducts = [...products].sort(
                        (a, b) => getPrice(a) - getPrice(b)
                    );
                } else if (type.includes("Giá Cao - Thấp")) {
                    sortedProducts = [...products].sort(
                        (a, b) => getPrice(b) - getPrice(a)
                    );
                } else if (type.includes("Khuyến mãi HOT")) {
                    sortedProducts = [...products].sort(
                        (a, b) => getDiscount(b) - getDiscount(a)
                    );
                } else {
                    sortedProducts = originalProducts; // Mặc định (Phổ biến)
                }

                // Render lại ra màn hình
                productContainer.innerHTML = "";
                sortedProducts.forEach((product) =>
                    productContainer.appendChild(product)
                );
            });
        });
    }

    // 2. XỬ LÝ SLIDER ACER (SWIPER)
    var sliders = document.querySelectorAll(".block-sliding .banner-slide");
    if (typeof Swiper !== "undefined" && sliders.length > 0) {
        sliders.forEach(function (sliderElement) {
            new Swiper(sliderElement, {
                loop: true,
                speed: 800,
                autoplay: {
                    delay: 3000,
                    disableOnInteraction: false,
                    pauseOnMouseEnter: true,
                },
                navigation: {
                    nextEl: sliderElement.querySelector(".swiper-button-next"),
                    prevEl: sliderElement.querySelector(".swiper-button-prev"),
                },
                pagination: {
                    el: sliderElement.querySelector(".swiper-pagination"),
                    clickable: true,
                },
                effect: "slide",
            });
        });
    }
});
// ========================================
// 3. XỬ LÝ NÚT ĐIỀU HƯỚNG SẢN PHẨM (NÂNG CẤP: ẨN/HIỆN NÚT)
// ========================================
document.addEventListener("DOMContentLoaded", function () {
    const productList = document.querySelector(
        "#laptop-promo-section .product-list"
    );
    const nextBtn = document.getElementById("btn-next-laptop");
    const prevBtn = document.getElementById("btn-prev-laptop");

    if (productList && nextBtn && prevBtn) {
        function updateButtonState() {
            const scrollLeft = productList.scrollLeft;
            const maxScrollLeft =
                productList.scrollWidth - productList.clientWidth;
            if (scrollLeft <= 5) {
                prevBtn.classList.add("hidden-btn");
            } else {
                prevBtn.classList.remove("hidden-btn");
            }
            if (scrollLeft >= maxScrollLeft - 5) {
                nextBtn.classList.add("hidden-btn");
            } else {
                nextBtn.classList.remove("hidden-btn");
            }
        }

        // --- HÀM 2: XỬ LÝ CUỘN ---
        function scrollProducts(direction) {
            const cardItem = productList.querySelector(".product-card");
            if (cardItem) {
                const GAP = 25; // Khớp với CSS
                const scrollAmount = cardItem.offsetWidth + GAP;

                if (direction === "next") {
                    productList.scrollBy({
                        left: scrollAmount,
                        behavior: "smooth",
                    });
                } else {
                    productList.scrollBy({
                        left: -scrollAmount,
                        behavior: "smooth",
                    });
                }
            }
        }
        nextBtn.addEventListener("click", () => scrollProducts("next"));
        prevBtn.addEventListener("click", () => scrollProducts("prev"));
        productList.addEventListener("scroll", updateButtonState);
        updateButtonState();
        window.addEventListener("resize", updateButtonState);
    }
});

document.addEventListener("DOMContentLoaded", function () {
    // 1. Khai báo các phần tử cần xử lý
    const header = document.querySelector("header");
    const mainMenu = document.querySelector(".main-menu");
    const body = document.body; // Dùng để bù khoảng trống khi header bị nhấc ra

    if (header && mainMenu) {
        // Lấy chiều cao động của Header và Menu
        // (Để dù bạn có đổi style CSS sau này code vẫn chạy đúng)
        const headerHeight = header.offsetHeight;
        const menuHeight = mainMenu.offsetHeight;
        const totalHeight = headerHeight + menuHeight;

        window.addEventListener("scroll", function () {
            // Kiểm tra nếu đã cuộn xuống (dù chỉ 1px)
            if (window.scrollY > 0) {
                // --- A. XỬ LÝ HEADER (Dính trên cùng) ---
                header.style.position = "fixed";
                header.style.top = "0";
                header.style.left = "0";
                header.style.width = "100%";
                header.style.zIndex = "1001"; // Layer cao nhất
                header.style.boxShadow = "0 2px 5px rgba(0,0,0,0.05)"; // Bóng nhẹ

                // --- B. XỬ LÝ MENU (Dính ngay dưới Header) ---
                mainMenu.style.position = "fixed";
                // Quan trọng: Menu cách top một khoảng bằng chiều cao Header
                mainMenu.style.top = headerHeight + "px";
                mainMenu.style.left = "0";
                mainMenu.style.width = "100%";
                mainMenu.style.zIndex = "1000"; // Thấp hơn header 1 chút
                mainMenu.style.boxShadow = "0 4px 10px rgba(0,0,0,0.1)";

                // --- C. XỬ LÝ BODY (Chống giật layout) ---
                // Khi header fixed, nó mất diện tích => nội dung dưới bị tụt lên
                // Ta bù padding cho body bằng đúng tổng chiều cao đã mất
                body.style.paddingTop = totalHeight + "px";
            } else {
                // --- TRẢ VỀ TRẠNG THÁI BAN ĐẦU KHI VỀ ĐỈNH ---

                // Reset Header
                header.style.removeProperty("position");
                header.style.removeProperty("top");
                header.style.removeProperty("left");
                header.style.removeProperty("width");
                header.style.removeProperty("z-index");
                header.style.removeProperty("box-shadow");

                // Reset Menu
                mainMenu.style.removeProperty("position");
                mainMenu.style.removeProperty("top");
                mainMenu.style.removeProperty("left");
                mainMenu.style.removeProperty("width");
                mainMenu.style.removeProperty("z-index");
                mainMenu.style.removeProperty("box-shadow");

                // Reset Body padding
                body.style.removeProperty("padding-top");
            }
        });
    }
});
