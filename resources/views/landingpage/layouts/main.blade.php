<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Cake Template">
    <meta name="keywords" content="Cake, unica, creative, html">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>BEFRESH</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <link rel="shortcut icon" href="{{ asset('assets/img/gambargrocery.png') }}" type="image/x-icon">

    <!-- Frameworks -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    <!-- Css Styles -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/css/flaticon.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/css/barfiller.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/css/elegant-icons.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/css/nice-select.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.carousel.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/css/slicknav.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" type="text/css">
    <link href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #00a868;
            --primary-dark: #008f58;
            --secondary: #f8f9fa;
            --accent: #1c2e26;
            --dark: #1c2e26;
            --glass: rgba(255, 255, 255, 0.7);
            --glass-dark: rgba(28, 46, 38, 0.9);
            --glass-border: rgba(255, 255, 255, 0.2);
            --font-main: 'Poppins', sans-serif;
            --font-display: 'Poppins', sans-serif;
        }

        body {
            font-family: var(--font-main) !important;
            scroll-behavior: smooth;
            overflow-x: hidden;
            background-color: #ffffff;
            color: var(--dark);
        }

        /* Ensure all elements use the main font */
        *,
        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        p,
        span,
        a,
        button,
        input,
        select {
            font-family: var(--font-main) !important;
        }

        .glass {
            background: var(--glass);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid var(--glass-border);
        }

        .glass-dark {
            background: var(--glass-dark);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .btn-primary-modern {
            background: var(--primary);
            color: white !important;
            padding: 14px 28px;
            border-radius: 16px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.85rem;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 10px 20px rgba(0, 168, 104, 0.2);
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-primary-modern:hover {
            background: var(--primary-dark);
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 15px 30px rgba(0, 168, 104, 0.3);
            color: white;
        }

        .card-modern {
            border-radius: 30px;
            border: 1px solid rgba(0, 0, 0, 0.03);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.05);
            transition: all 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
            overflow: hidden;
            background: white;
        }

        .card-modern:hover {
            transform: translateY(-15px);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.12);
            border-color: var(--primary);
        }

        .section-title-modern {
            font-family: var(--font-display);
            font-size: 3.5rem;
            font-weight: 900;
            color: var(--dark);
            line-height: 1.1;
            margin-bottom: 2rem;
        }

        .text-gradient {
            background: linear-gradient(135deg, var(--dark) 0%, var(--primary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #f8f9fa;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(to bottom, var(--primary), var(--primary-dark));
            border-radius: 10px;
            border: 3px solid #f8f9fa;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-dark);
        }

        /* Preloader Animation */
        .loader {
            width: 50px;
            height: 50px;
            border: 5px solid var(--secondary);
            border-bottom-color: var(--primary);
            border-radius: 50%;
            display: inline-block;
            box-sizing: border-box;
            animation: rotation 1s linear infinite;
        }

        @keyframes rotation {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        /* Float Animation */
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        .text-primary {
            color: var(--primary) !important;
        }

        .text-primary-dark {
            color: var(--primary-dark) !important;
        }

        .bg-primary {
            background-color: var(--primary) !important;
        }

        .bg-primary-dark {
            background-color: var(--primary-dark) !important;
        }

        .border-primary {
            border-color: var(--primary) !important;
        }

        .text-primary-modern {
            color: var(--primary) !important;
        }

        /* Page Reveal */
        .page-reveal {
            animation: reveal 1.5s cubic-bezier(0.77, 0, 0.175, 1);
        }

        @keyframes reveal {
            0% {
                transform: translateY(100px);
                opacity: 0;
            }

            100% {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* Global Hover Fixes */
        .testimonial__slider .owl-item.active .glass-dark:hover {
            background: rgba(0, 168, 104, 0.1) !important;
            border-color: var(--primary) !important;
        }

        .btn-primary-modern:hover {
            background: var(--primary-dark) !important;
            color: white !important;
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 15px 30px rgba(0, 168, 104, 0.3);
        }

        /* Specific fix for white hover sections */
        .hover\:bg-white:hover {
            background-color: var(--primary) !important;
        }

        .hover\:text-dark:hover {
            color: var(--primary) !important;
        }

        button[data-bs-target="#komentarModal"]:hover {
            background-color: var(--primary) !important;
            color: white !important;
            border-color: var(--primary) !important;
        }

        /* Navbar & Dropdown Hover Fixes */
        .dropdown-menu .dropdown-item:hover,
        .dropdown-item:hover {
            background-color: var(--primary) !important;
            color: #ffffff !important;
        }

        .dropdown-menu .dropdown-item:active,
        .dropdown-item:active {
            background-color: var(--primary-dark) !important;
            color: #ffffff !important;
        }

        .dropdown-menu .dropdown-item:hover *,
        .dropdown-item:hover * {
            color: #ffffff !important;
        }

        /* General Header Links (Excluding Buttons and Dropdown Items) */
        #main-header .nav-link:hover,
        #main-header a:not(.btn-primary-modern):not(.dropdown-item):hover,
        #main-header button:not(.btn-primary-modern):hover {
            color: var(--primary) !important;
            background: transparent !important;
        }

        #main-header .nav-link:active,
        #main-header a:not(.btn-primary-modern):not(.dropdown-item):active,
        #main-header button:not(.btn-primary-modern):active {
            color: var(--primary-dark) !important;
            background: transparent !important;
        }

        /* Mobile Menu Hover */
        .slicknav_nav a:hover {
            background: var(--primary) !important;
            color: white !important;
            border-radius: 10px;
        }

        .offcanvas-menu-wrapper .offcanvas__option ul li a:hover {
            color: var(--primary) !important;
        }

        /* Font Strictness */
        *,
        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        p,
        span,
        a,
        button,
        input,
        select,
        textarea {
            font-family: 'Poppins', sans-serif !important;
        }

        /* Prevent navbar background issues */
        #main-header,
        #main-header .glass {
            transition: background-color 0.4s ease, backdrop-filter 0.4s ease, box-shadow 0.4s ease !important;
        }

        #main-header a:active,
        #main-header button:active {
            background-color: transparent !important;
        }

        /* Owl Carousel Premium Navigation */
        .owl-nav button {
            width: 54px !important;
            height: 54px !important;
            background: rgba(255, 255, 255, 0.9) !important;
            color: var(--dark) !important;
            border-radius: 20px !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1) !important;
            margin: 0 8px !important;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05) !important;
            border: 1px solid rgba(0, 0, 0, 0.03) !important;
        }

        .owl-nav button:hover {
            background: var(--primary) !important;
            color: white !important;
            transform: translateY(-5px) scale(1.05) !important;
            box-shadow: 0 15px 30px rgba(0, 168, 104, 0.3) !important;
            border-color: var(--primary) !important;
        }

        .owl-nav button i,
        .owl-nav button span {
            font-size: 24px !important;
            line-height: 1 !important;
        }

        /* Cart Badge Refinement */
        .cart-badge {
            animation: badge-pulse 2s infinite;
        }

        @keyframes badge-pulse {
            0% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(0, 168, 104, 0.4);
            }

            70% {
                transform: scale(1.1);
                box-shadow: 0 0 0 10px rgba(0, 168, 104, 0);
            }

            100% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(0, 168, 104, 0);
            }
        }

        .dropdown-toggle:after {
            display: none;
        }
    </style>
    @yield('style')
</head>

<body>
    <!-- Offcanvas Menu Begin -->
    <div class="offcanvas-menu-overlay"></div>
    <div class="offcanvas-menu-wrapper">
        <div class="offcanvas__cart">
            <div class="offcanvas__cart__links">
                <a href="#" class="search-switch"><img src="{{ asset('assets/img/icon/search.png') }}"
                        alt=""></a>
                <a href="#"><img src="img/icon/heart.png" alt=""></a>
            </div>
            <div class="offcanvas__cart__item">
                <a href="/cart"><img src="{{ asset('assets/img/icon/cart.png') }}" alt=""></a>
                <a href="/pesanan" class="text-dark">
                    <i class="fa fa-list-alt ms-3" style="font-size: 30px; transform:translateY(8px)"
                        aria-hidden="true"></i>
                </a>
            </div>
        </div>
        <div class="offcanvas__logo">
            <a href="/"><img src="{{ asset('assets/img/gambargrocery.png') }}" width="120px" height="72px"
                    alt=""></a>
        </div>
        <div id="mobile-menu-wrap"></div>
        <div class="offcanvas__option">
            <ul>
                @guest
                    <li><a href="/login" class="btn text-light fw-bold" style="background-color: var(--primary)">Sign
                            in</a></li>
                @endguest
                @auth
                    <li>
                        <form action="/logout" method="post">
                            @csrf
                            <button type="submit" class="dropdown-item" data-toggle="modal">
                                <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                Logout
                            </button>
                        </form>
                    </li>
                    <li><a href="/profile-user" class="btn text-dark">Profile</a></li>
                @endauth
            </ul>
        </div>
    </div>
    <!-- Offcanvas Menu End -->

    <!-- Header Section Begin -->
    @include('landingpage.partials.header')
    <!-- Header Section End -->

    <!-- Hero Section Begin -->
    {{-- @include('partials.hero') --}}
    <!-- Hero Section End -->

    @yield('container')

    <!-- Footer Section Begin -->
    @include('landingpage.partials.footer')
    <!-- Footer Section End -->



    <!-- jquery -->
    <script src="https://code.jquery.com/jquery-1.12.4.js" integrity="sha256-Qw82+bXyGq6MydymqBxNPYTaUXXq7c8v3CwiYwLLNXU="
        crossorigin="anonymous"></script>
    <!-- Js Plugins -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>
    <script src="{{ asset('assets/js/jquery-3.3.1.min.js') }}"></script>
    {{-- <script src="{{ asset('assets/js/jquery.nice-select.min.js') }}"></script> --}}
    <script src="{{ asset('assets/js/jquery.barfiller.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.slicknav.js') }}"></script>
    <script src="{{ asset('assets/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.nicescroll.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.js" integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk="
        crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-1.12.4.js" integrity="sha256-Qw82+bXyGq6MydymqBxNPYTaUXXq7c8v3CwiYwLLNXU="
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        lucide.createIcons();
        AOS.init({
            duration: 1000,
            once: true,
            easing: 'ease-in-out',
        });
    </script>
    @yield('script')
</body>

</html>
