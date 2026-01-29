<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>BEFRESH | Admin</title>

    <!-- Favicons -->
    <link href="{{ asset('assets/img/gambargrocery.png') }}" rel="icon">

    <!-- Google Fonts -->
    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <!-- Frameworks -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#00a868',
                        'primary-dark': '#008f58',
                        dark: '#1c2e26',
                        accent: '#00d084',
                    },
                    borderRadius: {
                        '4xl': '2rem',
                        '5xl': '2.5rem',
                    }
                }
            }
        }
    </script>

    <!-- Vendor CSS Files -->
    <link href="{{ asset('assets_adminR/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets_adminR/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets_adminR/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets_adminR/vendor/quill/quill.snow.css') }}" rel="stylesheet">
    <link href="{{ asset('assets_adminR/vendor/quill/quill.bubble.css') }}" rel="stylesheet">
    <link href="{{ asset('assets_adminR/vendor/remixicon/remixicon.css') }}" rel="stylesheet">
    <link href="{{ asset('assets_adminR/vendor/simple-datatables/style.css') }}" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="{{ asset('assets_adminR/css/style.css') }}" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.1/css/jquery.dataTables.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.1/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.4.0/css/responsive.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <style>
        :root {
            --primary: #00a868;
            --primary-dark: #008f58;
            --dark: #1c2e26;
            --secondary: #00d084;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #f0fdf4 100%);
            color: #1a1a1a;
        }

        .sidebar {
            background-color: #fff;
            box-shadow: 20px 0 60px rgba(0, 0, 0, 0.02);
            border-right: 1px solid rgba(0, 0, 0, 0.05);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .header {
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.02);
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.8) !important;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .card {
            border-radius: 2rem;
            border: 1px solid rgba(0, 0, 0, 0.03);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.02);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.05);
        }

        #main {
            padding: 40px 30px;
            min-height: 100vh;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* ==========================================================================
           SIDEBAR STYLING FIXES (MINIMAL)
           ========================================================================== */
        #sidebar.sidebar {
            background-color: #ffffff !important;
        }

        /* 1. Reset Text Colors */
        .sidebar-nav .nav-link,
        .sidebar-nav .nav-content a {
            color: #4b5563 !important;
            /* Gray-600 */
            transition: all 0.2s ease !important;
        }

        .sidebar-nav .nav-link i,
        .sidebar-nav .nav-link span {
            color: inherit !important;
        }

        /* 2. Active State (Only for .active class) */
        .sidebar-nav .nav-link.active {
            background-color: #00a868 !important;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(0, 168, 104, 0.15) !important;
        }

        .sidebar-nav .nav-link.active i,
        .sidebar-nav .nav-link.active span {
            color: #ffffff !important;
        }

        /* 3. Hover State */
        .sidebar-nav .nav-link:hover {
            background-color: #f0fdf4 !important;
            /* Light Green */
            color: #00a868 !important;
        }

        .sidebar-nav .nav-link:hover i,
        .sidebar-nav .nav-link:hover span {
            color: #00a868 !important;
        }

        /* 4. Submenu Styling */
        .sidebar-nav .nav-content {
            padding-left: 10px !important;
        }

        .sidebar-nav .nav-content a {
            font-size: 14px !important;
            padding: 8px 10px !important;
        }

        .sidebar-nav .nav-content a:hover,
        .sidebar-nav .nav-content a.active {
            color: #00a868 !important;
            background-color: transparent !important;
            font-weight: 700 !important;
        }

        .sidebar-nav .nav-content a i {
            font-size: 8px !important;
            margin-right: 8px !important;
        }

        /* Chevron Icon */
        .sidebar-nav .nav-link .bi-chevron-down {
            margin-right: 0 !important;
            transition: transform 0.3s ease !important;
        }

        .sidebar-nav .nav-link:not(.collapsed) .bi-chevron-down {
            transform: rotate(180deg) !important;
        }
    </style>
</head>

<body>

    @include('adminpage.partials.navbar')
    @include('adminpage.partials.sidebar')

    <main id="main" class="main">
        @yield('container')
    </main>

    <a href="#"
        class="back-to-top d-flex align-items-center justify-content-center bg-primary rounded-full shadow-lg transition-all hover:scale-110">
        <i class="bi bi-arrow-up-short text-white text-2xl"></i>
    </a>

    <!-- Vendor JS Files -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('assets_adminR/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets_adminR/vendor/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets_adminR/vendor/chart.js/chart.umd.js') }}"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <script>
        // Initialize everything
        lucide.createIcons();
        AOS.init({
            duration: 800,
            once: true,
            easing: 'ease-out-cubic'
        });

        $(document).ready(function() {
            if ($('#dataTable').length) {
                $('#dataTable').DataTable({
                    responsive: true,
                    language: {
                        search: "_INPUT_",
                        searchPlaceholder: "Cari data..."
                    }
                });
            }
        });
    </script>

    @yield('script')

    <!-- Template Main JS File -->
    <script src="{{ asset('assets_adminR/js/main.js') }}"></script>

</body>

</html>
