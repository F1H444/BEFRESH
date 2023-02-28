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
                @if (session('berhasil'))
                    <div class="container">
                        <div class="alert alert-success mb-3 col-lg-12 text-center" role="alert">
                            {{ session('berhasil') }}
                        </div>
                    </div>
                @endif

                <div class="row">
                    <div class="col-lg-8 col-md-6">
                        {{-- <h6 class="coupon__code"><span class="icon_tag_alt"></span> Have a coupon? <a href="#">Click
                        here</a> to enter your code</h6> --}}
                        <h6 class="checkout__title">Detail Pesanan</h6>
                        <p class="fw-bold">PERHATIAN!!!</p>
                        <p class="text-muted">Kami tidak memproses pesanan diluar Surabaya, Harap memeriksa kembali
                            alamat yang anda masukkan!</p>
                        <button type="button" class="btn btn-success mt-4" data-bs-toggle="modal"
                            data-bs-target="#daftarAlamat">
                            <i class="fa fa-plus" aria-hidden="true"></i> Tambah Daftar Alamat
                        </button>
                        @include('landingpage.partials.modals.daftarAlamat')
                        <form action="/pembayaran" method="POST">
                            @csrf
                            <div class="row">
                                @if ($daftar_alamats->count() > 0)
                                    <div class="d-flex flex-column col-lg-12 mt-5 mb-3">
                                        <label for="">Daftar Alamat</label>
                                        <select class="form-select" name="daftar_alamat_id" required id="daftar_alamat_id">
                                            <option value="">-- Pilih Alamat Tujuan --</option>
                                            @foreach ($daftar_alamats as $daftar_alamat)
                                                <option value="{{ $daftar_alamat->id }}">
                                                    {{ $daftar_alamat->nama_penerima }} |
                                                    {{ $daftar_alamat->alamat }},
                                                    {{ $daftar_alamat->kode_pos }},
                                                    {{ $daftar_alamat->kecamatan->nama_kecamatan }}, Surabaya |
                                                    {{ $daftar_alamat->no_hp }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                @endif

                                <div class="col-lg-12 d-flex flex-column mt-4">
                                    <label for="catatan" class="form-label">Catatan :</label>
                                    <textarea class="form-control" id="catatan" name="catatan" rows="3" style="resize: none"></textarea>
                                </div>
                                <input type="hidden" name="courier" value="manvey_bakery" />
                                <input type="hidden" name="ongkir" value="7000" />
                                <input type="hidden" name="estimasi" value="1" />
                            </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="checkout__order">
                            <h6 class="order__title">Pesananmu</h6>
                            <div class="checkout__order__products">Produk <span>Total</span></div>
                            <ul class="checkout__total__products">
                                @foreach ($keranjangs as $keranjang)
                                    <li><samp>{{ $loop->iteration }}. </samp>{{ $keranjang->produk->nama }} <span>Rp.
                                            {{ number_format($keranjang->subtotal) }}</span></li>
                                @endforeach
                            </ul>
                            <ul class="checkout__total__all">
                                <li>Pengiriman <span id="ongkir">Rp. 7,000</span></li>
                                <li>Total <span id="total">Rp. {{ number_format($total + 7000) }}</span></li>
                            </ul>
                            @if ($daftar_alamats->count() > 0)
                                <button type="submit" class="site-btn">PESAN SEKARANG</button>
                            @endif

                        </div>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </section>
    <!-- Checkout Section End -->

@endsection
@section('script')
    <script src="https://code.jquery.com/jquery-1.12.4.js" integrity="sha256-Qw82+bXyGq6MydymqBxNPYTaUXXq7c8v3CwiYwLLNXU="
        crossorigin="anonymous"></script>
    <script>
        $('#daftar_alamat_id').on('change', function(e) {
            console.log('tes');
            const inp = $('#layanan')
            const ongkir = $('#ongkir')
            let total = document.querySelector('#total').innerText.replaceAll("Rp. ", "").replaceAll(",", "");
            inp.prop("disabled", true);
            $.ajax({
                url: "/checkout/cek_ongkir",
                method: "POST",
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                data: {
                    daftar_alamat_id: $('[name="daftar_alamat_id"]').val(),
                    courier: $('[name="courier"]').val(),
                },
                dataType: 'json',
                success: function({
                    results
                }) {
                    const data = results[0];
                    inp.empty()
                    inp.append(new Option('-- Pilih Layanan --', ''))
                    data.costs.forEach(cost => {
                        inp.append(new Option(cost.service + ' | ' + cost
                            .description + ' | ' + cost.cost[0].value, cost.service));
                        // console.log(cost);
                        // console.log(cost);
                    })
                    inp.on('change', function(e) {
                        // ongkir.html(cost);
                        const selected = data.costs.find(cost => cost.service === e.target
                            .value);
                        ongkir.html('Rp. ' + selected.cost[0].value);
                        document.querySelector('[name="ongkir"]').value = selected.cost[0]
                            .value;
                        document.querySelector('[name="estimasi"]').value = selected.cost[0]
                            .etd;
                        document.querySelector('#total').innerText =
                            'Rp. ' + (parseInt(total) + parseInt(selected.cost[0].value))
                            .toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                    })
                    inp.prop("disabled", false);
                }
            })
        });
    </script>
@endsection
