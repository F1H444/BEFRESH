{{-- @dd($produk) --}}
@extends('adminpage.layouts.main')
@section('container')
    <div class="container mt-5">
        <div class="card mt-4">
            <div class="card-body">
                <h4 class="card-title">Edit Data Produk</h4>
                <form action="/data-produk/{{ $produk->id }}" method="post" enctype="multipart/form-data">
                    @method('put')
                    @csrf
                    <div class="mb-3">
                        <div class="form-group">
                            <label for="exampleSelectGender" class="mb-1">Kategori</label>
                            <select class="form-control" name="kategori_id" required>
                                <option value="">Pilih Kategori Produk</option>
                                @foreach ($kategoris as $kategori)
                                    @if (old('kategori_id', $produk->kategori_id) == $kategori->id)
                                        <option value="{{ $kategori->id }}" selected>{{ $kategori->nama }}</option>
                                    @else
                                        <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="nama_kue" class="form-label">Nama Produk</label>
                        <input required type="text" class="form-control" id="nama_kue" name="nama"
                            value="{{ old('nama', $produk->nama) }}">
                    </div>
                    <div class="mb-3">
                        <label for="berat" class="form-label">Berat</label>
                        <div class="input-group">
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    Gram
                                </span>
                            </div>
                            <input required type="number" min="0" class="form-control" id="berat" name="berat"
                                value="{{ old('berat', $produk->berat) }}">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="harga" class="form-label">Harga</label>
                        <div class="input-group">
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    Rp.
                                </span>
                            </div>
                            <input required type="number" min="0" class="form-control" id="harga" name="harga"
                                value="{{ old('harga', $produk->harga) }}">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="stock" class="form-label">Stok</label>
                        <input required type="number" min="0" class="form-control" id="stock" name="stock"
                            value="{{ old('stock', $produk->stock) }}">
                    </div>
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $produk->foto) }}" class="my-3" width="120">
                        <label for="foto" class="form-label">Foto</label>
                        <input type="file" class="form-control" id="foto" name="foto"
                            value="{{ old('foto', $produk->foto) }}">
                    </div>
                    <div class="mb-3">
                        <label for="tanggal" class="form-label">Exp</label><br>
                        <input type="text" name="tanggal" value="{{ old('tanggal', $produk->tanggal) }}"
                            class="form-control selector @error('tanggal') is-invalid @enderror"
                            style="background-color: #ffffff" id="tanggal" required>
                        @error('tanggal')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" required name="deskripsi" rows="3">{{ $produk->deskripsi }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        $(document).ready(function() {
            $(".selector").flatpickr({
                minDate: "2020-01"
            });
        });
    </script>
@endsection
