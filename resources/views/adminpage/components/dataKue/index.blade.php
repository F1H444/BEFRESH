@extends('adminpage.layouts.main')
@section('container')
    <div class="container mt-5">
        @if (session('berhasil'))
            <div class="alert alert-success mb-3 col-lg-12 text-center" role="alert">
                {{ session('berhasil') }}
            </div>
        @endif
        <div class="card mt-4">
            <div class="card-body">
                <h4 class="card-title">Data Kue</h4>
                <div class="table-responsive ">
                    <a href="/data-kue/create" class="btn btn-primary mb-3">Tambah Data</a>
                    <table class="table table-striped dt-responsive nowrap stripe" id="dataTable" width="100%"
                        cellspacing="0">
                        <thead class="text-center">
                            <tr>
                                <th class="text-center"> No </th>
                                <th class="text-center"> Nama </th>
                                <th class="text-center"> Kategori </th>
                                <th class="text-center"> Harga </th>
                                <th class="text-center"> Stok </th>
                                <th class="text-center"> Aksi </th>
                            </tr>
                        </thead>
                        <tbody class="text-center ">
                            @foreach ($produks as $i => $produk)
                                <tr>
                                    <td> {{ $i + 1 }} </td>
                                    <td> {{ $produk->nama }} </td>
                                    <td> {{ $produk->kategori->nama }} </td>
                                    <td> {{ $produk->harga }} </td>
                                    <td> {{ $produk->stock }} </td>
                                    <td>
                                        <div class="d-flex justify-content-center">
                                            <form action="/data-kue/{{ $produk->id }}" method="post">
                                                @method('delete')
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                            </form>
                                            <a href="/data-kue/{{ $produk->id }}/edit"
                                                class="btn btn-success ms-2 btn-sm">Edit</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
