<!DOCTYPE html>
<html lang="vi">

<head>
    @include('admin.parts.head')
</head>

<body>
    <div class="sidebar">
        @include('admin.parts.sidebar')
    </div>


    <div class="main-content">

        @include('admin.parts.header')


        <div class="container py-6">
            <div class="card">
                @include('admin.partials.alert')
                @yield('content')
            </div>
        </div>
    </div>
    <footer>
        @include('admin.parts.footer')
    </footer>
</body>

</html>
