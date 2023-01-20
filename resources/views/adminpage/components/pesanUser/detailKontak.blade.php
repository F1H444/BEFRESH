@extends('adminpage.layouts.main')
@section('container')
    @if (session('berhasil'))
        <div class="alert alert-success mb-3 col-lg-10" role="alert">
            {{ session('berhasil') }}
        </div>
    @endif
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Detail Pesan User</h6>
        </div>
        <div class="card-body">
            <div class="container">
                <div class="row mt-5 justify-content-center">
                    <div class="col-lg-4">
                        <h5 class="fw-bold">Nama Pengirim : <p>{{ $contact->nama }}</p>
                        </h5>
                        <h5 class="fw-bold">Email : <p>{{ $contact->email }}</p>
                        </h5>
                        <h5 class="fw-bold">No. Handphone : <p>{{ $contact->no_hp }}</p>
                        </h5>
                    </div>
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header fw-bold">Pesan</div>
                            <div class="card-body p-2">
                                {{ $contact->pesan }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
