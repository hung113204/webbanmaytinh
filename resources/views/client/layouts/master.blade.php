<!DOCTYPE html>
<html lang="en">

<head>
    @include('client.components.head')
    @yield('styles')
</head>

<body>
    
    <!--Đầu trang-->
    @include('client.components.header')
    @include('client.components.main_menu')

    <!--Phần thân-->
    @yield('contents')
    @include('client.components.bottom-news')
    <!-------------------------Chân trang--------------------------->
    @include('client.components.footer')
    <!------Lên đầu trang------>
    <div id="back-to-top" onclick="scrollToTop()">
        <i class="ri-arrow-up-double-line"></i>
    </div>

    <script src="{{ asset('frontend/asset/js/script.js') }}"></script>
    
    <!----- LOGIC NÚT BACK TO TOP ----->
    <script>
        //Lấy nút
        const backToTopBtn = document.getElementById("back-to-top");

        //Lắng nghe sự kiện cuộn chuột
        window.addEventListener("scroll", () => {
            // Nếu cuộn quá 300px thì hiện nút
            if (window.scrollY > 300) {
                backToTopBtn.classList.add("show");
            } else {
                backToTopBtn.classList.remove("show");
            }
        });

        //Hàm chạy lên đầu trang
        function scrollToTop() {
            window.scrollTo({
                top: 0,
                behavior: "smooth" // Cuộn mượt mà
            });
        }
    </script>
    @stack('scripts')
</body>

</html>
