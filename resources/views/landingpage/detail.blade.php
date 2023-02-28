@extends('landingpage.layouts.main')
@section('container')
    <style>
        .addBtn {
            background-color: #dda5a5;
        }
    </style>
    <!-- Shop Details Section Begin -->
    <section class="product-details spad my-5">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success mb-3 col-lg-12 text-center" role="alert">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger mb-3 col-lg-12 text-center" role="alert">
                    {{ session('error') }}
                </div>
            @endif
            <div class="row">
                <div class="col-lg-6">
                    <div class="product__details__img">
                        <div class="product__details__big__img">
                            <img class="big_img" src="{{ asset('storage/' . $produk->foto) }}" alt="">
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="product__details__text">
                        <h4>{{ $produk->nama }} <i class="fa fa-star-half-o text-warning" aria-hidden="true"></i>
                            {{ $produk->rating == 0 ? '0' : $produk->rating }} / 5
                        </h4>
                        <h5>Rp. {{ number_format($produk->harga) }}</h5>
                        <p>{{ $produk->deskripsi }}</p>
                        <ul>
                            <li>Stok: <span>{{ $produk->stock }}</span></li>
                            <li>Kategori: <span>{{ $produk->kategori->nama }}</span></li>
                        </ul>
                        <div class="product__details__option">
                            <div class="quantity">
                                <form action="/cart/{{ $produk->id }}" method="post" autocomplete="off">
                                    @csrf
                                    <input type="hidden" name="type" value="single">
                                    <input type="number" min="0" name="kuantitas" id="kuantitas" value="0" min="0"
                                        max="{{ $produk->stock }}"><br>
                                    <button type="submit" class="btn addBtn text-light mb-3 mt-2"><i
                                            class="fa fa-shopping-cart" aria-hidden="true"></i> Masukkan Keranjang</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </section>
    <!-- Shop Details Section End -->
@endsection
@section('script')
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
@endsection
