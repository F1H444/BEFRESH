@extends('landingpage.layouts.main')
@section('container')
    <!-- Breadcrumb Begin -->
    <div class="breadcrumb-option">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-6">
                    <div class="breadcrumb__text">
                        <h2>About</h2>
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
                            <span>About Manvey Bakery</span>
                            <h2>Cakes and bakes from the house of Queens!</h2>
                        </div>
                        <p>Manvey Bakery is a Korean Bakery shop chain in Surabaya. </p>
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
