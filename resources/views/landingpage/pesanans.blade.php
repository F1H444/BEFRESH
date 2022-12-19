@extends('landingpage.layouts.main')
@section('container')

    <div class="container my-5">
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
                                @if ($checkout->payment_status == '1')
                                    <td>
                                        <h5><span class="badge bg-warning">Belum Dibayar</span></h5>
                                    </td>
                                @elseif($checkout->payment_status == '2')
                                    <td>
                                        <h5><span class="badge bg-success">Sudah Dibayar</span></h5>
                                    </td>
                                @else
                                    <td>
                                        <h5><span class="badge bg-danger">Dibatalkan</span></h5>
                                    </td>
                                @endif
                                <td>
                                    <a href="/pesanan/{{ $checkout->id }}" class="btn btn-primary">Detail</a>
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
@endsection
