@extends('landingpage.layouts.main')
@section('style')
    <style>
        @import url(https://netdna.bootstrapcdn.com/font-awesome/3.2.1/css/font-awesome.css);
        @import url(http://fonts.googleapis.com/css?family=Calibri:400,300,700);

        fieldset,
        label {
            margin: 0;
            padding: 0;
        }

        /****** Style Star Rating Widget *****/

        .rating {
            border: none;
            /* margin-right: 49px; */
        }

        .myratings {
            font-size: 20px;
            margin-right: 10px;
            color: green;
        }

        .rating>[id^="star"] {
            display: none;
        }

        .rating>label:before {
            margin: 5px;
            font-size: 1.5em;
            font-family: FontAwesome;
            display: inline-block;
            content: "\f005";
        }

        .rating>.half:before {
            content: "\f089";
            position: absolute;
        }

        .rating>label {
            color: #ddd;
            float: right;
        }

        /***** CSS Magic to Highlight Stars on Hover *****/

        .rating>[id^="star"]:checked~label,
        /* show gold star when clicked */
        .rating:not(:checked)>label:hover,
        /* hover current star */
        .rating:not(:checked)>label:hover~label {
            color: #ffd700;
        }

        /* hover previous stars in list */

        .rating>[id^="star"]:checked+label:hover,
        /* hover current star when changing rating */
        .rating>[id^="star"]:checked~label:hover,
        .rating>label:hover~[id^="star"]:checked~label,
        /* lighten current selection */
        .rating>[id^="star"]:checked~label:hover~label {
            color: #ffed85;
        }

        .reset-option {
            display: none;
        }

        .reset-button {
            margin: 6px 12px;
            background-color: rgb(255, 255, 255);
            text-transform: uppercase;
        }

        .mt-100 {
            margin-top: 100px;
        }

        .borderless td,
        .borderless th {
            border: none;
        }
    </style>
@endsection
@section('container')
    <div class="product-section my-5 mt-150 mb-150">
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
            <div class="card p-4" style="border-radius: 1.5rem !important">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="card"
                                style="background-color: rgb(250, 248, 248); border: none;border-radius: 1.5rem !important">
                                <div class="card-body">
                                    <h4 class="my-3 text-dark" style="font-weight: 600">Alamat Pengiriman</h4>
                                    <h5>Nama Penerima : <p>{{ $checkout->alamat->nama_penerima }}</p>
                                    </h5>
                                    <h5>No. Handphone : <p>{{ $checkout->alamat->no_hp }}</p>
                                    </h5>
                                    <h5>Alamat : <p>{{ $checkout->alamat->alamat }},
                                            {{ $checkout->alamat->kode_pos }},
                                            Surabaya

                                        </p>
                                    </h5>
                                    <h5>Catatan : <p>{{ $checkout->catatan }}</p>
                                    </h5>
                                    <h5>Tanggal Pesan : <p>
                                            {{ \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $checkout->created_at)->format('Y-m-d') }}
                                        </p>
                                    </h5>

                                    @if ($checkout->payment_status == '1' && $checkout->status == '5')
                                        <h5 class="mt-4">Status : <span
                                                class="badge bg-danger text-light">Dibatalkan</span>
                                        </h5>
                                    @elseif($checkout->payment_status == '1' && $checkout->status != '5')
                                        <h5 class="mt-4">Status : <span class="badge bg-warning text-light">Belum
                                                Dibayar</span></h5>
                                    @endif
                                    @if ($checkout->status == '1')
                                        <h5 class="mt-4">Status : <span class="badge bg-dark text-light">Menunggu
                                                Konfirmasi</span></h5>
                                    @endif
                                    @if ($checkout->status == '2')
                                        <h5 class="mt-4">Status : <span class="badge bg-secondary text-light">Sedang
                                                Diproses</span></h5>
                                    @endif
                                    @if ($checkout->status == '3')
                                        <h5 class="mt-4">Status : <span class="badge bg-info text-light">Dikirim</span>
                                        </h5>
                                    @endif
                                    @if ($checkout->status == '4')
                                        <h5 class="mt-4">Status : <span class="badge bg-success text-light">Selesai</span>
                                        </h5>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="card"
                                style="background-color: rgb(250, 248, 248); border: none;border-radius: 1.5rem !important">
                                <div class="card-body">
                                    <div class="card-details">
                                        <table class="table borderless text-center">
                                            <thead>
                                                <tr class="table-head-row">
                                                    <th class="product-name">Nama Barang</th>
                                                    <th class="product-price">Harga</th>
                                                    <th class="product-quantity">Kuantitas</th>
                                                    <th class="product-total">Subtotal</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($checkout->pesanans as $pesanan)
                                                    <tr class="table-body-row">
                                                        <td class="product-name">
                                                            {{ $pesanan->produk->nama }}
                                                        </td>
                                                        <td class="product-price">Rp.
                                                            {{ number_format($pesanan->produk->harga) }}
                                                        </td>
                                                        <td class="product-quantity text-center">
                                                            {{ $pesanan->kuantitas }}
                                                        </td>
                                                        <td class="product-total">Rp.
                                                            {{ number_format($pesanan->sub_total) }}
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                            <tfoot style="border-top: 1px solid rgb(206, 206, 206)">
                                                <tr>
                                                    <td colspan="3" class="text-center">Ongkos Kirim</td>
                                                    <td>Rp. {{ number_format($checkout->ongkir) }}</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="3" class="text-center">Total</td>
                                                    <td>Rp. {{ number_format($checkout->total) }}</td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            @if ($checkout->payment_status == '1')
                                <button class="btn btn-lg btn-warning text-light mt-4" id="bayar">Bayar</button>
                            @endif
                        </div>
                        @if ($checkout->status == '4')
                            <div class="col-lg-6 mt-5">
                                <h4 class="fw-bold mb-4">Beri Rating</h4>
                                <table class="table align-items-center borderless">
                                    <tbody>
                                        @foreach ($checkout->pesanans as $pesanan)
                                            <tr style="border-bottom: 1px solid rgb(177, 177, 177)">
                                                <td>{{ $pesanan->produk->nama }}</td>
                                                <td>
                                                    <div class="container-xl">
                                                        <div class="row">
                                                            <div class="col-xl-12 p-0">
                                                                <form method="POST" action="/rating" class="text-center">
                                                                    @csrf
                                                                    @if (isset($pesanan->rating->pesanan_id))
                                                                        <div class="d-flex align-items-center">
                                                                            <span
                                                                                class="myratings me-3">{{ $pesanan->rating->rating }}</span>
                                                                            <fieldset class="rating">
                                                                                <input disabled type="radio"
                                                                                    id="star5-{{ $pesanan->id }}"
                                                                                    name="rating" value="5"
                                                                                    {{ $pesanan->rating->rating == 5 ? 'checked' : null }} /><label
                                                                                    class="full"
                                                                                    for="star5-{{ $pesanan->id }}"
                                                                                    title="Awesome - 5 stars"></label>
                                                                                <input disabled type="radio"
                                                                                    id="star4half-{{ $pesanan->id }}"
                                                                                    name="rating" value="4.5"
                                                                                    {{ $pesanan->rating->rating == 4.5 ? 'checked' : null }} /><label
                                                                                    class="half"
                                                                                    for="star4half-{{ $pesanan->id }}"
                                                                                    title="Pretty good - 4.5 stars"></label>
                                                                                <input disabled type="radio"
                                                                                    id="star4-{{ $pesanan->id }}"
                                                                                    name="rating" value="4"
                                                                                    {{ $pesanan->rating->rating == 4 ? 'checked' : null }} /><label
                                                                                    class="full"
                                                                                    for="star4-{{ $pesanan->id }}"
                                                                                    title="Pretty good - 4 stars"></label>
                                                                                <input disabled type="radio"
                                                                                    id="star3half-{{ $pesanan->id }}"
                                                                                    name="rating" value="3.5"
                                                                                    {{ $pesanan->rating->rating == 3.5 ? 'checked' : null }} /><label
                                                                                    class="half"
                                                                                    for="star3half-{{ $pesanan->id }}"
                                                                                    title="Meh - 3.5 stars"></label>
                                                                                <input disabled type="radio"
                                                                                    id="star3-{{ $pesanan->id }}"
                                                                                    name="rating" value="3"
                                                                                    {{ $pesanan->rating->rating == 3 ? 'checked' : null }} /><label
                                                                                    class="full"
                                                                                    for="star3-{{ $pesanan->id }}"
                                                                                    title="Meh - 3 stars"></label>
                                                                                <input disabled type="radio"
                                                                                    id="star2half-{{ $pesanan->id }}"
                                                                                    name="rating" value="2.5"
                                                                                    {{ $pesanan->rating->rating == 2.5 ? 'checked' : null }} /><label
                                                                                    class="half"
                                                                                    for="star2half-{{ $pesanan->id }}"
                                                                                    title="Kinda bad - 2.5 stars"></label>
                                                                                <input disabled type="radio"
                                                                                    id="star2-{{ $pesanan->id }}"
                                                                                    name="rating" value="2"
                                                                                    {{ $pesanan->rating->rating == 2 ? 'checked' : null }} /><label
                                                                                    class="full"
                                                                                    for="star2-{{ $pesanan->id }}"
                                                                                    title="Kinda bad - 2 stars"></label>
                                                                                <input disabled type="radio"
                                                                                    id="star1half-{{ $pesanan->id }}"
                                                                                    name="rating" value="1.5"
                                                                                    {{ $pesanan->rating->rating == 1.5 ? 'checked' : null }} /><label
                                                                                    class="half"
                                                                                    for="star1half-{{ $pesanan->id }}"
                                                                                    title="Meh - 1.5 stars"></label>
                                                                                <input disabled type="radio"
                                                                                    id="star1-{{ $pesanan->id }}"
                                                                                    name="rating" value="1"
                                                                                    {{ $pesanan->rating->rating == 1 ? 'checked' : null }} /><label
                                                                                    class="full"
                                                                                    for="star1-{{ $pesanan->id }}"
                                                                                    title="Sucks big time - 1 star"></label>
                                                                                <input disabled type="radio"
                                                                                    id="starhalf-{{ $pesanan->id }}"
                                                                                    name="rating" value="0.5"
                                                                                    {{ $pesanan->rating->rating == 0.5 ? 'checked' : null }} /><label
                                                                                    class="half"
                                                                                    for="starhalf-{{ $pesanan->id }}"
                                                                                    title="Sucks big time - 0.5 stars"></label>
                                                                                <input disabled type="radio"
                                                                                    class="reset-option" name="rating"
                                                                                    value="reset" />
                                                                            </fieldset>
                                                                        </div>
                                                                    @else
                                                                        <div class="d-flex align-items-center">
                                                                            <input type="hidden" name="produk_id"
                                                                                value="{{ $pesanan->produk->id }}">
                                                                            <input type="hidden" name="pesanan_id"
                                                                                value="{{ $pesanan->id }}">
                                                                            <span class="myratings me-3">0</span>
                                                                            <fieldset class="rating">
                                                                                <input type="radio"
                                                                                    id="star5-{{ $pesanan->id }}"
                                                                                    name="rating" value="5" /><label
                                                                                    class="full"
                                                                                    for="star5-{{ $pesanan->id }}"
                                                                                    title="Awesome - 5 stars"></label>
                                                                                <input type="radio"
                                                                                    id="star4half-{{ $pesanan->id }}"
                                                                                    name="rating" value="4.5" /><label
                                                                                    class="half"
                                                                                    for="star4half-{{ $pesanan->id }}"
                                                                                    title="Pretty good - 4.5 stars"></label>
                                                                                <input type="radio"
                                                                                    id="star4-{{ $pesanan->id }}"
                                                                                    name="rating" value="4" /><label
                                                                                    class="full"
                                                                                    for="star4-{{ $pesanan->id }}"
                                                                                    title="Pretty good - 4 stars"></label>
                                                                                <input type="radio"
                                                                                    id="star3half-{{ $pesanan->id }}"
                                                                                    name="rating" value="3.5" /><label
                                                                                    class="half"
                                                                                    for="star3half-{{ $pesanan->id }}"
                                                                                    title="Meh - 3.5 stars"></label>
                                                                                <input type="radio"
                                                                                    id="star3-{{ $pesanan->id }}"
                                                                                    name="rating" value="3" /><label
                                                                                    class="full"
                                                                                    for="star3-{{ $pesanan->id }}"
                                                                                    title="Meh - 3 stars"></label>
                                                                                <input type="radio"
                                                                                    id="star2half-{{ $pesanan->id }}"
                                                                                    name="rating" value="2.5" /><label
                                                                                    class="half"
                                                                                    for="star2half-{{ $pesanan->id }}"
                                                                                    title="Kinda bad - 2.5 stars"></label>
                                                                                <input type="radio"
                                                                                    id="star2-{{ $pesanan->id }}"
                                                                                    name="rating" value="2" /><label
                                                                                    class="full"
                                                                                    for="star2-{{ $pesanan->id }}"
                                                                                    title="Kinda bad - 2 stars"></label>
                                                                                <input type="radio"
                                                                                    id="star1half-{{ $pesanan->id }}"
                                                                                    name="rating" value="1.5" /><label
                                                                                    class="half"
                                                                                    for="star1half-{{ $pesanan->id }}"
                                                                                    title="Meh - 1.5 stars"></label>
                                                                                <input type="radio"
                                                                                    id="star1-{{ $pesanan->id }}"
                                                                                    name="rating" value="1" /><label
                                                                                    class="full"
                                                                                    for="star1-{{ $pesanan->id }}"
                                                                                    title="Sucks big time - 1 star"></label>
                                                                                <input type="radio"
                                                                                    id="starhalf-{{ $pesanan->id }}"
                                                                                    name="rating" value="0.5" /><label
                                                                                    class="half"
                                                                                    for="starhalf-{{ $pesanan->id }}"
                                                                                    title="Sucks big time - 0.5 stars"></label>
                                                                                <input type="radio" class="reset-option"
                                                                                    name="rating" value="reset" />
                                                                            </fieldset>
                                                                            <div class="ms-3">
                                                                                <button class="btn btn-sm"
                                                                                    style="border: 2px solid #dda5a5; color: #dda5a5"
                                                                                    type="submit">Simpan</button>
                                                                            </div>
                                                                        </div>
                                                                    @endif

                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end products -->
@endsection


@section('script')
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}">
    </script>

    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

    <script>
        $(document).ready(function() {
            $("input[type='radio']").click(function() {
                var sim = $(this).val();
                //alert(sim);
                if (sim < 3) {
                    $(this).parent().prev().css('color', 'red');
                    $(this).parent().prev().text(sim);
                } else {
                    $(this).parent().prev().css('color', 'green');
                    $(this).parent().prev().text(sim);
                }
            });
        });
    </script>

    @if ($checkout->payment_status == '1')
        <script>
            $('#bayar').on('click', function(e) {
                e.preventDefault();
                snap.pay('{{ $checkout->snap_token }}', {
                    onSuccess: function(result) {
                        console.log(result);
                        window.location.href = '/pesanan'
                    }
                });
            })
        </script>
    @endif
@endsection
