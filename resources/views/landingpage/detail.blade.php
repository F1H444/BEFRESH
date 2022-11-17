{{-- @dd($produk) --}}
@extends('landingpage.layouts.main')
@section('container')
    <!-- Shop Details Section Begin -->
    <section class="product-details spad my-5">
        <div class="container">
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
                        <h4>{{ $produk->nama }}</h4>
                        <h5>Rp. {{ number_format($produk->harga) }}</h5>
                        <p>{{ $produk->deskripsi }}</p>
                        <ul>
                            <li>Stok: <span>{{ $produk->stock }}</span></li>
                            <li>Category: <span>{{ $produk->kategori->nama }}</span></li>
                        </ul>
                        <div class="product__details__option">
                            <div class="quantity">
                                <div class="pro-qty">
                                    <input type="text" value="2">
                                </div>
                            </div>
                            <a href="/cart" class="primary-btn">Add to cart</a>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </section>
    <!-- Shop Details Section End -->
@endsection
