@extends('adminpage.layouts.main')
@section('container')
    @if (session('berhasil'))
        <div class="alert alert-success mb-3 col-lg-12 text-center" role="alert">
            {{ session('berhasil') }}
        </div>
    @endif
    <a href="javascript:history.back()" class="btn btn-danger mb-4"><i class="fa fa-chevron-left" aria-hidden="true"></i>
        Kembali</a>
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Detail Pesanan</h6>
            <div class="product-section my-5 mt-150 mb-150">
                <div class="container">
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

                                        @if ($checkout->payment_status == '1')
                                            <button class="btn btn-lg btn-warning text-light mt-4"
                                                id="bayar">Bayar</button>
                                        @endif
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
                                            <h5 class="mt-4">Status : <span
                                                    class="badge bg-info text-light">Dikirim</span></h5>
                                        @endif
                                        @if ($checkout->status == '4')
                                            <h5 class="mt-4">Status : <span
                                                    class="badge bg-success text-light">Selesai</span>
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
                            </div>
                        </div>
                    </div>
                @endsection
