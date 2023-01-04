<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Admin Page</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->
    <link href="{{ asset('assets_adminR/img/favicon.png') }}" rel="icon">
    <link href="{{ asset('assets_adminR/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

    <!-- Google Fonts -->
    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link
        href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{ asset('assets_adminR/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets_adminR/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets_adminR/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets_adminR/vendor/quill/quill.snow.css') }}" rel="stylesheet">
    <link href="{{ asset('assets_adminR/vendor/quill/quill.bubble.css') }}" rel="stylesheet">
    <link href="{{ asset('assets_adminR/vendor/remixicon/remixicon.css') }}" rel="stylesheet">
    <link href="{{ asset('assets_adminR/vendor/simple-datatables/style.css') }}" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="{{ asset('assets_adminR/css/style.css') }}" rel="stylesheet">

    <!-- =======================================================
  * Template Name: NiceAdmin - v2.5.0
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body>

    <!-- ======= Header ======= -->
    @include('adminpage.partials.navbar')
    <!-- End Header -->

    <!-- ======= Sidebar ======= -->
    @include('adminpage.partials.sidebar')
    <!-- End Sidebar-->

    <main id="main" class="main">
        @yield('container')
    </main><!-- End #main -->

    <!-- ======= Footer ======= -->
    @include('adminpage.partials.footer')
    <!-- End Footer -->

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Vendor JS Files -->
    <script src="{{ asset('assets_adminR/vendor/apexcharts/apexcharts.min.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome.min.css') }}" type="text/css">
    <script src="{{ asset('assets_adminR/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets_adminR/vendor/chart.js/chart.umd.js') }}"></script>
    <script src="{{ asset('assets_adminR/vendor/echarts/echarts.min.js') }}"></script>
    <script src="{{ asset('assets_adminR/vendor/quill/quill.min.js') }}"></script>
    <script src="{{ asset('assets_adminR/vendor/simple-datatables/simple-datatables.js') }}"></script>
    <script src="{{ asset('assets_adminR/vendor/tinymce/tinymce.min.js') }}"></script>
    <script src="{{ asset('assets_adminR/vendor/php-email-form/validate.js') }}"></script>

    <!-- Template Main JS File -->
    <script src="{{ asset('assets_adminR/js/main.js') }}"></script>

</body>

</html>
