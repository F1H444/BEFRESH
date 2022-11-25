@extends('adminpage.layouts.main')
@section('container')
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card  mt-4">
            <div class="card-body">
                <h4 class="card-title">Data {{ $kategori->nama }}</h4>
                <div class="table-responsive">
                    <table class="table table-bordered text-light">
                        <thead>
                            <tr>
                                <th> No </th>
                                <th> Nama Kue </th>
                                <th> Harga </th>
                                <th> Stok </th>
                                <th> Aksi </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($produks as $i => $produk)
                                <tr>
                                    <td> {{ $i + 1 }} </td>
                                    <td> {{ $produk->nama }} </td>
                                    <td> {{ $produk->harga }} </td>
                                    <td> {{ $produk->stock }} </td>
                                    <td>
                                        <div class="row d-flex justify-content-around">
                                            <form action="/data-kategori/{{ $kategori->id }}" method="post">
                                                @method('delete')
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                            </form>
                                            <a href="/data-kue/{{ $produk->id }}/edit"
                                                class="btn btn-success btn-sm">Edit</a>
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
