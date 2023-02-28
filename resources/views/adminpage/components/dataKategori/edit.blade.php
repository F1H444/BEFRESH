{{-- @dd($produk) --}}
@extends('adminpage.layouts.main')
@section('container')
    <div class="container mt-5">
        <div class="card mt-4">
            <div class="card-body">
                <h4 class="card-title">Edit Kategori</h4>
                <form action="/data-kategori/{{ $kategori->id }}" method="post" enctype="multipart/form-data">
                    @method('put')
                    @csrf

                    <div class="mb-3 text-light">
                        <label for="nama_kategori" class="form-label">Nama</label>
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" required
                            id="nama_kategori" name="nama" value="{{ old('nama', $kategori->nama) }}">
                        @error('nama_kategori')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>
@endsection
