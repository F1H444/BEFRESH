@extends('adminpage.layouts.main')
@section('container')
    <div class="card shadow mb-4">
        @if (session('success'))
            <div class="alert alert-success mb-3 col-lg-12 text-center" role="alert">
                {{ session('success') }}
            </div>
        @endif
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Pesanan Menunggu Konfirmasi</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped dt-responsive nowrap stripe" id="dataTable" width="100%" cellspacing="0">
                    <thead class="text-center">
                        <tr>
                            <th class="text-center">No</th>
                            <th class="text-center">Nama Penerima</th>
                            <th class="text-center">Alamat</th>
                            <th class="text-center">Total Harga</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        @foreach ($checkouts as $checkout)
                            <tr>
                                <th scope="row">{{ $loop->iteration }}</th>
                                <td>{{ $checkout->alamat->nama_penerima }}</td>
                                <td>{{ $checkout->alamat->alamat }}, Surabaya</td>
                                <td>Rp. {{ number_format($checkout->total) }}</td>
                                @if ($checkout->status == '1')
                                    <td>
                                        <h5><span class="badge bg-dark text-light">Menunggu Konfirmasi</span></h5>
                                    </td>
                                @endif
                                <td class="d-flex justify-content-center">
                                    <a href="/pesanan/admin/{{ $checkout->id }}" class="btn btn-primary btn-sm">Detail</a>
                                    <form action="/changeStatus/{{ $checkout->id }}" method="post" class="ms-2">
                                        @csrf
                                        <input type="hidden" name="action" value="konfirmasi">
                                        <button type="submit" class="btn btn-success btn-sm">Konfirmasi</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
