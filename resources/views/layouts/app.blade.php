<!doctype html>
<html lang="en">
<head>
<title>@yield('title')</title>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" href="{{ asset('images\wellnest-logo.png') }}" type="image/gif" sizes="20x20">

<!-- Styles -->
<link rel="stylesheet" href="{{ asset('css/jquery.fancybox.min.css') }}">
<link rel="stylesheet" href="{{ asset('css/animate.css') }}">
<link rel="stylesheet" href="{{ asset('css/all.min.css') }}">
<link rel="stylesheet" href="{{ asset('css/jquery-ui.css') }}">
<link rel="stylesheet" href="{{ asset('css/bootstrap-icons.css') }}">
<link rel="stylesheet" href="{{ asset('css/swiper-bundle.min.css') }}">
<link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
<link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
<link rel="stylesheet" href="{{ asset('css/select2.min.css') }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
@yield('styles')
@yield('metas')

<meta name="asset-url" content="{{ asset('') }}">
<meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>

<!-- Start Preloader Area -->
<div class="preloader">
    <div class="loader">
        <img src="{{ asset('asset/wellnest.png') }}" alt="Wellnest Logo">
    </div>
</div>
<!-- End Preloader Area -->


<!-- 🧩 WRAPPER UTAMA -->
<div class="page-wrapper min-vh-100 pb-4" style="background-color: #282828ef;">

    <!-- 🧱 BAGIAN PUTIH DI TENGAH -->
    <div class="content-wrapper mx-auto"
         style="background:#fff; max-width:700px; width:100%;">
         @include('layouts.header')
        {{-- ✅ ISI HALAMAN --}}
        @yield('content')

        {{-- ✅ FOOTER JUGA DI DALAM WRAPPER (opsional, bisa pindahkan ke bawah kalau mau full width) --}}
        @include('layouts.footer')

    </div> <!-- end content-wrapper -->
</div> <!-- end page-wrapper -->


<!-- Custom Cursor -->
<div class="cursor"></div>
<div class="cursor2"></div>

<!-- Scripts -->
<script src="{{ asset('js/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/swiper-bundle.min.js') }}"></script>
<script src="{{ asset('js/jquery-ui.js') }}"></script>
<script src="{{ asset('js/wow.min.js') }}"></script>
<script src="{{ asset('js/jquery.fancybox.min.js') }}"></script>
<script src="{{ asset('js/jquery.counterup.js') }}"></script>
<script src="{{ asset('js/jquery.waypoints.js') }}"></script>
<script src="{{ asset('js/popper.min.js') }}"></script>
<script src="{{ asset('js/select2.min.js') }}"></script>

<!-- Custom JavaScript -->
<script src="{{ asset('js/exhibitor/profile.js') }}"></script>
<script src="{{ asset('js/main.js') }}"></script>
<script src="{{ asset('js/helper.js') }}"></script>

@yield('scripts')
@stack('scripts')
@routes
</body>
</html>
