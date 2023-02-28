@extends('landingpage.layouts.main')
@section('container')
    <!-- Breadcrumb Begin -->
    <div class="breadcrumb-option">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-6">
                    <div class="breadcrumb__text">
                        <h2>Tentang Kami</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->

    <!-- About Section Begin -->
    <section class="about spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="about__video set-bg" data-setbg="{{ asset('assets/img/about-video.jpg') }}" class="img-fluid rounded-3">
                        
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6 col-md-6">
                    <div class="about__text">
                        <div class="section-title">
                            <span>Tentang Manvey Bakery</span>
                            <h2>Cakes and bakes from the house of Queens!</h2>
                        </div>
                        <p>Manvey Bakery adalah Toko Roti yang menjual roti berkualitas dan 100% Halal, yang berdiri sejak Juni 2022.
                        </p>
                        <p>Produk kami selalu dibuat fresh from oven setiap harinya, pesanan dibuat 24 jam sebelum dikirim agar fresh sampai di tangan pelanggan </p>
                        <p>Manvey Bakery terus menjaga kualitas kue dan layanan agar pelanggan kami puas.</p>
                        <p>Manvey Bakery  menyediakan  banyak varian roti, kami juga mengeluarkan produk baru setiap bulannya</p>
                        <p>Kami menyediakan layanan antar ke seluruh wilayah Surabaya dengan ongkos kirim terjangkau</p>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <img src="{{ asset('assets/img/breakfast.jpg') }}" alt="" class="img-fluid rounded-3">
                </div>
            </div>
        </div>
    </section>
    <!-- About Section End -->
@endsection
