    @extends('landingpage.layouts.main')
@section('container')
    <section class="hero">
        <div class="hero__slider owl-carousel">
            @if (!isset($carousel->gambar_1))
                <div class="hero__item set-bg img-fluid" style="background-position: center; background-size: cover"
                    data-setbg="{{ asset('assets/img/hero/hero-1.jpg') }}">
                    <div class="container">
                        <div class="row d-flex justify-content-center">

                        </div>
                    </div>
                </div>
            @else
                <div class="hero__item set-bg img-fluid" style="background-position: center; background-size: cover"
                    data-setbg="{{ asset('storage/' . $carousel->gambar_1) }}">
                    <div class="container">
                        <div class="row d-flex justify-content-center">

                        </div>
                    </div>
                </div>
            @endif
            @if (!isset($carousel->gambar_2))
                <div class="hero__item set-bg img-fluid" style="background-position: center; background-size: cover"
                    data-setbg="{{ asset('assets/img/hero/hero-1.jpg') }}">
                    <div class="container">
                        <div class="row d-flex justify-content-center">

                        </div>
                    </div>
                </div>
            @else
                <div class="hero__item set-bg img-fluid" style="background-position: center; background-size: cover"
                    data-setbg="{{ asset('storage/' . $carousel->gambar_2) }}">
                    <div class="container">
                        <div class="row d-flex justify-content-center">

                        </div>
                    </div>
                </div>
            @endif
            @if (!isset($carousel->gambar_3))
                <div class="hero__item set-bg img-fluid" style="background-position: center; background-size: cover"
                    data-setbg="{{ asset('assets/img/hero/hero-1.jpg') }}">
                    <div class="container">
                        <div class="row d-flex justify-content-center">

                        </div>
                    </div>
                </div>
            @else
                <div class="hero__item set-bg img-fluid" style="background-position: center; background-size: cover"
                    data-setbg="{{ asset('storage/' . $carousel->gambar_3) }}">
                    <div class="container">
                        <div class="row d-flex justify-content-center">

                        </div>
                    </div>
                </div>
            @endif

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
    <div class="container my-5">
        <h2 class="mb-4 text-center" style="font-weight: bold">Produk Terfavorit</h2>
    </div>
    <section class="product spad">
        <div class="container">
            
            <div class="row">
                @foreach ($kues as $kue)
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="product__item">
                            <div class="product__item__pic set-bg" data-setbg="{{ asset('storage/' . $kue->foto) }}" style="background-size: contain">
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
                                    <a href="/shop">Lihat Produk</a>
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
                        <span>Testimoni</span>
                        <h2>Kata Pelanggan Kami</h2>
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
                                            <img width="100" style="aspect-ratio: 1/1" src="{{ asset('storage/' . $komentar->user->foto) }}">
                                        @else
                                            <img src="{{ asset('assets/img/profilebakery.png') }}"
                                                width="50" style="aspect-ratio: 1/1">
                                        @endif
                                    </div>
                                    <div class="testimonial__author__text">
                                        <h5>{{ $komentar->user->name }}</h5>
                                    </div>
                                </div>
                                {{ $komentar->komentar }}
                            </div>
                        </div>
                    @endforeach
                </div>
                <button type="button" class="btn mt-5 fs-4" style="color: #813c3c" data-bs-toggle="modal"
                    data-bs-target="#komentarModal">
                    <i class="fa fa-comment" aria-hidden="true"></i> Tulis Komentar
                </button>
            </div>
        </div>
    </section>
    <!-- Testimonial Section End -->
    @include('landingpage.partials.modals.komentar')
@endsection
