{{-- @dd($produks) --}}
@extends('adminpage.layouts.main')
@section('container')
    @if (session('success'))
        <div class="alert alert-success mb-3 col-lg-12 text-center" role="alert">
            {{ session('success') }}
        </div>
    @endif
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Setting Carousel</h6>
        </div>
        <div class="card-body">
            <div class="input-group mt-3">
                <form action="/setting" method="post" enctype="multipart/form-data" class="col-md-12">
                    @csrf
                    <div class="mb-3">
                        @if (!isset($setting->gambar_1))
                            <img class="mt-5 mb-3 imgPreview" width="250px"
                                src="{{ asset('assets/img/hero/hero-1.jpg') }}">
                        @else
                            <img class="mt-5 mb-3 imgPreview" width="250px"
                                src="{{ asset('storage/' . $setting->gambar_1) }}">
                        @endif
                        <img class="imgPreview img-fluid col-sm-5 d-block mb-3" width="250">
                        <input type="file" name="gambar_1" class="form-control" id="imageFile" onchange="tampilImage()">
                    </div>

                    <div class="mb-3">
                        @if (!isset($setting->gambar_2))
                            <img class="mt-5 mb-3 imgPreview1" width="250px"
                                src="{{ asset('assets/img/hero/hero-1.jpg') }}">
                        @else
                            <img class="mt-5 mb-3 imgPreview1" width="250px"
                                src="{{ asset('storage/' . $setting->gambar_2) }}">
                        @endif
                        <img class="imgPreview1 img-fluid col-sm-5 d-block mb-3" width="250">
                        <input type="file" name="gambar_2" class="form-control" id="imageFile1"
                            onchange="tampilImage1()">
                    </div>

                    <div class="mb-3">
                        @if (!isset($setting->gambar_3))
                            <img class="mt-5 mb-3 imgPreview2" width="250px"
                                src="{{ asset('assets/img/hero/hero-1.jpg') }}">
                        @else
                            <img class="mt-5 mb-3 imgPreview2" width="250px"
                                src="{{ asset('storage/' . $setting->gambar_3) }}">
                        @endif
                        <img class="imgPreview2 img-fluid col-sm-5 d-block mb-3" width="250">
                        <input type="file" name="gambar_3" class="form-control" id="imageFile2"
                            onchange="tampilImage2()">
                    </div>
                    <div class="">
                        <button type="submit" class="btn btn-success mt-5">Ubah</button>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <script>
        function tampilImage() {
            const image = document.querySelector('#imageFile');
            const imgPreview = document.querySelector('.imgPreview');
            const oFReader = new FileReader();
            oFReader.readAsDataURL(image.files[0]);
            oFReader.onload = function(oFREvent) {
                imgPreview.src = oFREvent.target.result;
            }
        }

        function tampilImage1() {
            const image = document.querySelector('#imageFile1');
            const imgPreview = document.querySelector('.imgPreview1');
            const oFReader = new FileReader();
            oFReader.readAsDataURL(image.files[0]);
            oFReader.onload = function(oFREvent) {
                imgPreview.src = oFREvent.target.result;
            }
        }

        function tampilImage2() {
            const image = document.querySelector('#imageFile2');
            const imgPreview = document.querySelector('.imgPreview2');
            const oFReader = new FileReader();
            oFReader.readAsDataURL(image.files[0]);
            oFReader.onload = function(oFREvent) {
                imgPreview.src = oFREvent.target.result;
            }
        }
    </script>
@endsection
