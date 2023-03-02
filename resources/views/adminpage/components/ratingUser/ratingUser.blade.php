{{-- @dd($produks) --}}
@extends('adminpage.layouts.main')
@section('container')
    @if (session('berhasil'))
        <div class="alert alert-success mb-3 col-lg-12 text-center" role="alert">
            {{ session('berhasil') }}
        </div>
    @endif
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Rating Produk</h6>
        </div>
        <div class="container">
            <a href="/cetak-rating" class="btn btn-success my-4">Cetak PDF</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped dt-responsive nowrap stripe" id="dataTable" width="100%" cellspacing="0">
                    <thead class="text-center">
                        <tr>
                            <th class="text-center">No</th>
                            <th class="text-center">Nama Produk</th>
                            <th class="text-center">User</th>
                            <th class="text-center">Rating</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        @foreach ($produks as $produk)
                            <tr>
                                <th scope="row">{{ $loop->iteration }}</th>
                                <td>{{ $produk->nama }}</td>
                                <td>{{ $produk->user }}</td>
                                <td><i class="fa fa-star-half-o text-warning" aria-hidden="true"></i>
                                    {{ $produk->rating }} / 5</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
