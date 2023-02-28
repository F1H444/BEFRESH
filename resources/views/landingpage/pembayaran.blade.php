@extends('landingpage.layouts.main')
@section('container')
    <!-- products -->
    <div class="container my-5">
        <div class="card p-4" style="border-radius: 1.5rem !important">
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="card"
                            style="background-color: rgb(250, 248, 248); border: none;border-radius: 1.5rem !important">
                            <div class="card-body">
                                <h4 class="my-3 text-dark" style="font-weight: 600">Alamat Pengiriman</h4>
                                <h5>Nama Penerima : <p>{{ $daftar_alamats->nama_penerima }}</p>
                                </h5>
                                <h5>No. Handphone : <p>{{ $daftar_alamats->no_hp }}</p>
                                </h5>
                                <h5>Alamat : <p>{{ $daftar_alamats->alamat }},
                                        {{ $daftar_alamats->kecamatan->nama_kecamatan }}, {{ $daftar_alamats->kode_pos }},
                                        Surabaya.
                                    </p>
                                </h5>
                                <h5>Catatan : <p>{{ $catatan }}</p>
                                </h5>
                                <h5>Tanggal Dipesan : <p>{{ Carbon\Carbon::now()->format('Y-m-d') }}</p>
                                </h5>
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
                                                <th class="border-top-0 product-name">Nama Barang</th>
                                                <th class="border-top-0 product-price">Harga</th>
                                                <th class="border-top-0 product-quantity">Kuantitas</th>
                                                <th class="border-top-0 product-total">Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($keranjangs as $keranjang)
                                                <tr class="table-body-row">
                                                    <td class="product-name">
                                                        {{ $keranjang->produk->nama }}
                                                    </td>
                                                    <td class="product-price">Rp.
                                                        {{ number_format($keranjang->produk->harga) }}
                                                    </td>
                                                    <td class="product-quantity text-center">
                                                        {{ $keranjang->kuantitas }}
                                                    </td>
                                                    <td class="product-total">Rp.
                                                        {{ number_format($keranjang->subtotal) }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot style="border-top: 1px solid rgb(206, 206, 206)">
                                            <tr>
                                                <td colspan="3" class="text-center">Ongkos Kirim</td>
                                                <td>Rp. 7,000</td>
                                            </tr>
                                            <tr>
                                                <td colspan="3" class="text-center border-bottom-0">Total</td>
                                                <td class="border-bottom-0">Rp. {{ number_format($total + 7000) }}</td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <button class="btn btn-lg btn-warning text-light mt-4" id="bayar">Bayar</button>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12 mt-5 text-center">
                        <h3 class="pesan"></h3>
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
    @if ($keranjangs->count() == null)
        <script>
            window.location = "/pesanan";
        </script>
    @else
        <script>
            $('#bayar').on('click', function(e) {
                console.log('tes');
                e.preventDefault();
                $.ajax({
                    url: "{{ route('checkout.charger') }}",
                    method: "POST",
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    },
                    data: {
                        daftar_alamat_id: "{{ request()->daftar_alamat_id }}",
                        courier: "{{ request()->courier }}",
                        layanan: "{{ request()->layanan }}",
                        catatan: "{{ request()->catatan }}",
                        ongkir: "{{ request()->ongkir }}",
                        estimasi: "{{ request()->estimasi }}"
                    },
                    success: function(response) {
                        snap.pay(response.snap_token, {
                            onSuccess: function(result) {
                                console.log(result);
                                window.location.href = '/pesanan'
                            }
                        });
                    }
                })
            })
        </script>
    @endif
@endsection
