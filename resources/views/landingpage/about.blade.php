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
                        <p>Manvey Bakery has established an innovative bakery shop that provides various delicious  bread and cake since june 2022
                        </p>
                        <p>The sweetness smell of bread and cake tumbled out around to precise shop visitors. bakery product will be prepared on a daily basis in order to make a delicious taste. High quality of ingredients are retrieved but still affordable  price.</p>
                        <p>The location of Mnanvey Bakey at Jalan Tandes Lor 3 Nomor 2.</p>
                        <p>Manvey Bakery has variation taste and kind of bakery product such as bread, cake, pastry, traditional snack and others. Now on, our product are provided online delivery to reach satisfaction of comfort anaywhere and anytime</p>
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
