@extends('landingpage.layouts.main')
@section('container')
    <!-- Breadcrumb Begin -->
    <div class="breadcrumb-option">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-6">
                    <div class="breadcrumb__text">
                        <h2>Shop | {{ $title }}</h2>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6">
                    <div class="breadcrumb__links">
                        <a href="/">Home</a>
                        <span>Shop</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->
    <!-- Shop Section Begin -->
    <section class="shop spad">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success mb-3 col-lg-10" role="alert">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger mb-3 col-lg-10" role="alert">
                    {{ session('error') }}
                </div>
            @endif
            <div class="shop__option">
                <div class="row">
                    <div class="col-lg-7 col-md-7">
                        {{-- <div class="shop__option__search">
                        <form action="#">
                            <select>
                                <option value="">Categories</option>
                                <option value="">Red Velvet</option>
                                <option value="">Cup Cake</option>
                                <option value="">Biscuit</option>
                            </select>
                            <input type="text" placeholder="Search">
                            <button type="submit"><i class="fa fa-search"></i></button>
                        </form>
                    </div> --}}
                        <div class="dropdown">
                            <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton1"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                Kategori Kue
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                                <li><a class="dropdown-item" href="/shop">Semua</a></li>
                                @foreach ($kategoris as $kategori)
                                    <li><a class="dropdown-item" href="/shop/{{ $kategori->id }}">{{ $kategori->nama }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                </div>
            </div>
            <div class="row">
                @foreach ($produks as $produk)
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="product__item">
                            <div class="product__item__pic set-bg" data-setbg="{{ asset('storage/' . $produk->foto) }}"
                                style="background-size: contain">
                                <div class="product__label">
                                    <span>{{ $produk->kategori->nama }}</span>
                                </div>
                            </div>
                            <div class="product__item__text">
                                <h6><a href="/produk/{{ $produk->id }}">{{ $produk->nama }} <p><i
                                                class="fa fa-star-half-o text-warning" aria-hidden="true"></i>
                                            {{ $produk->rating == 0 ? '0' : $produk->rating }}/5</p></a></h6>
                                <div class="product__item__price">Rp {{ number_format($produk->harga) }}</div>
                                <div class="cart_add">
                                    <form action="/cart/{{ $produk->id }}" method="post">
                                        @csrf
                                        <input type="hidden" name="type" value="many">
                                        <button type="submit" class="btn"><i class="fa fa-shopping-cart"
                                                aria-hidden="true"></i> Add to
                                            Cart</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
            <div class="shop__last__option">

            </div>
        </div>
    </section>
    <!-- Shop Section End -->
@endsection
