@extends('landingpage.layouts.main')
@section('container')
    <!-- Breadcrumb Begin -->
    <div class="breadcrumb-option" style="margin-bottom: -40px">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-6">
                    <div class="breadcrumb__text">
                        <h2>Pesanan</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->
    <!-- Shopping Cart Section Begin -->
    <section class="shopping-cart spad">
        <div class="container">
            <div class="table-responsive">
                <table class="table text-center">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Nama Penerima</th>
                            <th scope="col">Alamat</th>
                            <th scope="col">Total Harga</th>
                            <th scope="col">Status</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($checkouts->count() > 0)
                            @foreach ($checkouts as $checkout)
                                <tr>
                                    <th scope="row">{{ $loop->iteration }}</th>
                                    <td>{{ $checkout->alamat->nama_penerima }}</td>
                                    <td>{{ $checkout->alamat->alamat }}, Surabaya</td>
                                    <td>Rp. {{ number_format($checkout->total) }}</td>
                                    @if ($checkout->payment_status == '1' && $checkout->status == '5')
                                        <td>
                                            <h5><span class="badge bg-danger">Dibatalkan</span></h5>
                                        </td>
                                    @elseif ($checkout->payment_status == '1')
                                        <td>
                                            <h5><span class="badge bg-warning">Belum Dibayar</span></h5>
                                        </td>
                                    @elseif($checkout->payment_status == '2')
                                        @if ($checkout->status == '1')
                                            <td>
                                                <h5><span class="badge bg-dark">Menunggu Konfirmasi</span></h5>
                                            </td>
                                        @elseif($checkout->status == '2')
                                            <td>
                                                <h5><span class="badge bg-secondary">Diproses</span></h5>
                                            </td>
                                        @elseif($checkout->status == '3')
                                            <td>
                                                <h5><span class="badge bg-info text-light">Dikirim</span></h5>
                                            </td>
                                        @elseif($checkout->status == '4')
                                            <td>
                                                <h5><span class="badge bg-success">Selesai</span></h5>
                                            </td>
                                        @endif
                                    @else
                                        <td>
                                            <h5><span class="badge bg-danger">Kadaluarsa</span></h5>
                                        </td>
                                    @endif
                                    <td class="d-flex justify-content-center">
                                        @if ($checkout->payment_status != '3' && $checkout->status != '5')
                                            <a href="/pesanan/{{ $checkout->id }}" class="btn btn-primary">Detail</a>
                                        @endif
                                        @if ($checkout->status == '5' || $checkout->payment_status == '3' || $checkout->status == '4')
                                            <form action="/changeStatus/{{ $checkout->id }}" method="post" class="ms-2">
                                                @csrf
                                                <input type="hidden" name="action" value="hapus">
                                                <button type="submit" class="btn btn-danger">Hapus</button>
                                            </form>
                                        @endif
                                        @if ($checkout->payment_status == '1' && $checkout->status != '5')
                                            <form action="/changeStatus/{{ $checkout->id }}" method="post" class="ms-2">
                                                @csrf
                                                <input type="hidden" name="action" value="batal">
                                                <button type="submit" class="btn btn-danger">Batalkan</button>
                                            </form>
                                        @endif
                                        @if ($checkout->status == '3')
                                            <form action="/changeStatus/{{ $checkout->id }}" method="post" class="ms-2">
                                                @csrf
                                                <input type="hidden" name="action" value="terima">
                                                <button type="submit" class="btn btn-success">Diterima</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="6">Anda Belum Memesan</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
