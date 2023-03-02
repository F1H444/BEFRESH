{{-- @dd($keranjangs) --}}
@extends('landingpage.layouts.main')
@section('container')
    <!-- Breadcrumb Begin -->
    <div class="breadcrumb-option">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-6">
                    <div class="breadcrumb__text">
                        <h2>Keranjang</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->
    <!-- Shopping Cart Section Begin -->
    <section class="shopping-cart spad">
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
                <div class="col-lg-8">
                    <div class="shopping__cart__table">
                        <div class="table-responsive">
                            <table class="table table-responsive">
                                <thead>
                                    <tr>
                                        <th>Produk</th>
                                        <th>Kuantitas</th>
                                        <th>Total</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($keranjangs as $keranjang)
                                        <tr>
                                            <td class="product__cart__item">
                                                <div class="product__cart__item__pic">
                                                    <img src="{{ asset('storage/' . $keranjang->produk->foto) }}"
                                                        alt="" width="70" height="70">
                                                </div>
                                                <div class="product__cart__item__text">
                                                    <h6>{{ $keranjang->produk->nama }}</h6>
                                                    <h5>Rp. {{ number_format($keranjang->produk->harga) }}</h5>
                                                </div>
                                            </td>
                                            <td class="quantity__item">
                                                <div>Stok <span>{{ $keranjang->produk->stock }}</span></div>
                                                <div class="quantity">
                                                    <form action="/cart/update/{{ $keranjang->produk->id }}" method="post">
                                                        @csrf
                                                        @method('patch')
                                                        <input type="number" min="0" name="kuantitas" class="kuantitas col-lg-6"
                                                            id="kuantitas" data-id="{{ $keranjang->id }}"
                                                            value="{{ $keranjang->kuantitas }}">
                                                    </form>
                                                </div>
                                            </td>
                                            <td class="cart__price">Rp. {{ number_format($keranjang->subtotal) }}</td>
                                            <td class="cart__close">
                                                <form action="/cart/hapus/{{ $keranjang->id }}" method="post">
                                                    @csrf
                                                    @method('delete')
                                                    <button type="submit" class="btn btn-danger"><i class="fa fa-trash"
                                                            aria-hidden="true"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    {{-- <div class="cart__discount">
                    <h6>Discount codes</h6>
                    <form action="#">
                        <input type="text" placeholder="Coupon code">
                        <button type="submit">Apply</button>
                    </form>
                </div> --}}
                    <div class="cart__total">
                        <h6>Total Keranjang</h6>
                        <ul>
                            <li>Total <span>Rp. {{ number_format($total) }}</span></li>
                        </ul>
                        <a href="/checkout" class="primary-btn">checkout</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Shopping Cart Section End -->

    <script>
        function debounce(func, timeout = 1000) {
            let timer;
            return (...args) => {
                clearTimeout(timer);
                timer = setTimeout(() => {
                    func.apply(this, args);
                }, timeout);
            };
        }
        document.querySelectorAll('.kuantitas').forEach(item => {
            item.addEventListener('input', debounce(function() {
                const id = item.dataset.id;
                const kuantitas = item.value;
                const url = `/cart/${id}/update`;
                $.ajax({
                    url: url,
                    method: 'post',
                    headers: {
                        'X-CSRF-TOKEN': '{{ @csrf_token() }}'
                    },
                    data: {
                        kuantitas: kuantitas,
                    },
                    success: function(response) {
                        window.location.reload();
                    }
                });
            }, 1000));
        });
    </script>
@endsection
