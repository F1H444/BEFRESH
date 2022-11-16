@extends('adminpage.layouts.main')
@section('container')
    <div class="container mt-5">
      @if (session('berhasil'))
        <div class="alert alert-success mb-3 col-lg-10" role="alert">
            {{ session('berhasil') }}
        </div>
      @endif
        <div class="card mt-4">
          <div class="card-body">
            <h4 class="card-title">Data Kategori</h4>
            <div class="table-responsive">
              <a href="/data-kategori/create" class="btn btn-primary mb-3">Tambah Data</a>
              <table class="table table-bordered text-light">
                <thead>
                  <tr>
                    <th> No </th>
                    <th> Nama </th>
                    <th> Aksi </th>
                  </tr>
                </thead>
                <tbody>
                    @foreach ($kategoris as $i => $kategori)
                        <tr>
                            <td> {{ $i+1 }} </td>
                            <td> {{ $kategori->nama }} </td>
                            <td>
                              <div class="row d-flex justify-content-around">
                                <form action="/data-kategori/{{ $kategori->id }}" method="post">
                                  @method('delete')
                                  @csrf
                                  <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                  </form>
                                <a href="/data-kategori/{{ $kategori->id }}/edit" class="btn btn-success btn-sm">Edit</a>
                                <a href="/data-kategori/list/{{ $kategori->id }}" class="btn btn-warning btn-sm">List</a>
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