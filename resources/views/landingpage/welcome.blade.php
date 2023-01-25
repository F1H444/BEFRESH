@extends('landingpage.layouts.main')
@section('container')
    <section class="hero">
        <div class="hero__slider owl-carousel">
            <div class="hero__item set-bg " data-setbg="assets/img/hero/hero-1.jpg">
                <div class="container">
                    <div class="row d-flex justify-content-center">

                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Categories Section Begin -->
    <div class="categories mt-5">
        <div class="container">
            <div class="row">
                <div class="categories__slider owl-carousel">
                    @foreach ($kategoris as $kategori)
                        <a href="/shop/{{ $kategori->id }}">
                            <div class="categories__item">
                                <div class="categories__item__icon">
                                    <span class="flaticon-029-cupcake-3"></span>
                                    <h5>{{ $kategori->nama }}</h5>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <!-- Categories Section End -->

    <!-- Product Section Begin -->
    <section class="product spad">
        <div class="container">
            <div class="row">
                @foreach ($kues as $kue)
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="product__item">
                            <div class="product__item__pic set-bg" data-setbg="{{ asset('storage/' . $kue->foto) }}">
                                <div class="product__label">
                                    <span>{{ $kue->kategori->nama }}</span>
                                </div>
                            </div>
                            <div class="product__item__text">
                                <h6><a href="/produk/{{ $kue->id }}">{{ $kue->nama }} <p><i
                                                class="fa fa-star-half-o text-warning" aria-hidden="true"></i>
                                            {{ $kue->rating == 0 ? '0' : $kue->rating }} / 5</p></a></h6>
                                <div class="product__item__price">Rp. {{ number_format($kue->harga) }}</div>
                                <div class="cart_add">
                                    <a href="/shop">See Product</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <!-- Product Section End -->


    <!-- Testimonial Section Begin -->
    <section class="testimonial spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="section-title">
                        <span>Testimonial</span>
                        <h2>Our client say</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="testimonial__slider owl-carousel">
                    @foreach ($komentars as $komentar)
                        <div class="col-lg-6">
                            <div class="testimonial__item">
                                <div class="testimonial__author">
                                    <div class="testimonial__author__pic">
                                        @if ($komentar->user->foto != null)
                                            <img width="100" src="{{ asset('storage/' . $komentar->user->foto) }}">
                                        @else
                                            <img src="https://st3.depositphotos.com/15648834/17930/v/600/depositphotos_179308454-stock-illustration-unknown-person-silhouette-glasses-profile.jpg"
                                                width="100">
                                        @endif
                                    </div>
                                    <div class="testimonial__author__text">
                                        <h5>{{ $komentar->user->name }}</h5>
                                    </div>
                                </div>
                                <p>{{ $komentar->komentar }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
                <button type="button" class="btn mt-5 fs-4" style="color: #813c3c" data-bs-toggle="modal"
                    data-bs-target="#komentarModal">
                    <i class="fa fa-comment" aria-hidden="true"></i> Komentar
                </button>
            </div>
        </div>
    </section>
    <!-- Testimonial Section End -->
    @include('landingpage.partials.modals.komentar')
@endsection
