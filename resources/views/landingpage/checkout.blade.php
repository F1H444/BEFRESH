{{-- @dd($keranjangs) --}}
@extends('landingpage.layouts.main')
@section('container')
    <!-- Breadcrumb Begin -->
    <div class="breadcrumb-option">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-6">
                    <div class="breadcrumb__text">
                        <h2>Checkout</h2>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6">
                    <div class="breadcrumb__links">
                        <a href="./index.html">Home</a>
                        <span>Checkout</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->

    <!-- Checkout Section Begin -->
    <section class="checkout spad">
        <div class="container">
            <div class="checkout__form">
                <form action="#">
                    <div class="row">
                        <div class="col-lg-8 col-md-6">
                            {{-- <h6 class="coupon__code"><span class="icon_tag_alt"></span> Have a coupon? <a href="#">Click
                        here</a> to enter your code</h6> --}}
                            <h6 class="checkout__title">Detail Pesanan</h6>
                            <p class="fw-bold">PERHATIAN!!!</p>
                            <p class="text-muted">Kami Tidak Memproses Pesanan diluar Surabaya, Harap Memeriksa Kembali Alamat
                                Yang Anda Masukkan!</p>
                            <p class="text-muted">Diluar Itu, Bukan Tanggung Jawab Kami!</p>
                            <button type="button" class="btn btn-success mt-4" data-bs-toggle="modal"
                                data-bs-target="#daftarAlamat">
                                <i class="fa fa-plus" aria-hidden="true"></i> Tambah Daftar Alamat
                            </button>
                            @include('landingpage.partials.modals.daftarAlamat')

                        </div>

                        <div class="col-lg-4 col-md-6">
                            <div class="checkout__order">
                                <h6 class="order__title">Your order</h6>
                                <div class="checkout__order__products">Product <span>Total</span></div>
                                <ul class="checkout__total__products">
                                    @foreach ($keranjangs as $keranjang)
                                        <li><samp>{{ $loop->iteration }}. </samp>{{ $keranjang->produk->nama }} <span>Rp.
                                                {{ number_format($keranjang->subtotal) }}</span></li>
                                    @endforeach
                                </ul>
                                <ul class="checkout__total__all">
                                    <li>Subtotal <span>Rp. {{ number_format($total) }}</span></li>
                                    <li>Total <span>Rp. {{ number_format($total) }}</span></li>
                                </ul>

                                <button type="submit" class="site-btn">PLACE ORDER</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
    <!-- Checkout Section End -->
@endsection
