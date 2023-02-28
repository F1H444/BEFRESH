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
                <h4 class="card-title">Data Kategori</h4>
                <div class="table-responsive">
                    <a href="/data-kategori/create" class="btn btn-primary mb-3">Tambah Data</a>
                    <table class="table table-striped dt-responsive nowrap stripe" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th class="text-center"> No </th>
                                <th class="text-center"> Nama </th>
                                <th class="text-center"> Aksi </th>
                            </tr>
                        </thead>
                        <tbody class="text-center ">
                            @foreach ($kategoris as $i => $kategori)
                                <tr>
                                    <td> {{ $i + 1 }} </td>
                                    <td> {{ $kategori->nama }} </td>
                                    <td class="d-flex justify-content-center">
                                        <a href="/data-kategori/{{ $kategori->id }}/edit"
                                            class="btn btn-success btn-sm ">Edit<a>
                                                <form action="/data-kategori/{{ $kategori->id }}" method="post"
                                                    class="ms-2">
                                                    @method('delete')
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                                </form>
                                                <a href="/data-kategori/list/{{ $kategori->id }}"
                                                    class="btn btn-warning ms-2 text-light btn-sm">List</a>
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
