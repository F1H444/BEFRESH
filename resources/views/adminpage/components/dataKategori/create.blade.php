@extends('adminpage.layouts.main')
@section('container')
<div class="container mt-5">
    <div class="card mt-4">
      <div class="card-body">
        <h4 class="card-title">Tambah Kategori</h4>
        <form action="/data-kategori" method="post" enctype="multipart/form-data">
          @csrf
            <div class="mb-3 ">
              <label for="nama_kategori" class="form-label">Nama Kategori</label>
              <input type="text" class="form-control" id="nama_kategori" name="nama">
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
          </form>
      </div>
    </div>
</div>
@endsection