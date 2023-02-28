@extends('adminpage.layouts.main')
@section('container')
    <div class="container mt-5">
        @if (session('berhasil'))
            <div class="alert alert-success mb-3 col-lg-12 text-center" role="alert">
                {{ session('berhasil') }}
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger mb-3 col-lg-12 text-center" role="alert">
                {{ session('error') }}
            </div>
        @endif

        <div class="card mt-4">
            <div class="card-body">
                <h4 class="card-title">Profile Admin</h4>
                <div class="container rounded bg-white mt-5 mb-5">
                    <div class="row">
                        <div class="col-md-4 border-right">
                            <div class="d-flex flex-column align-items-center text-center p-3 py-5">
                                @if (auth()->user()->foto == null)
                                    <img class="rounded-circle mt-5" style="aspect-ratio: 1/1" width="150px"
                                        src="https://st3.depositphotos.com/15648834/17930/v/600/depositphotos_179308454-stock-illustration-unknown-person-silhouette-glasses-profile.jpg">
                                @else
                                    <img class="rounded-circle mt-5" style="aspect-ratio: 1/1" width="150px"
                                        src="{{ asset('storage/' . auth()->user()->foto) }}">
                                @endif

                                <div class="input-group mt-3">
                                    <form action="/profile-user/{{ auth()->user()->id }}" method="post"
                                        enctype="multipart/form-data" class="col-md-12">
                                        <input type="file" name="foto" class="form-control" id="inputGroupFile02">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-8 border-right">
                            <div class="p-3 py-5">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h4 class="text-right">Pengaturan Profil</h4>
                                </div>
                                <div class="row mt-3">
                                    @csrf
                                    <div class="mb-5">
                                        <label class="labels">Nama</label>
                                        <input type="text" class="form-control" name="name" required
                                            placeholder="Edit Nama" value="{{ auth()->user()->name }}">
                                    </div>
                                    <div class="mb-5">
                                        <label class="labels">Nomor Telepon</label>
                                        <input type="text" class="form-control" name="no_telp" required
                                            placeholder="Edit Phone Number" value="{{ auth()->user()->no_telp }}">
                                    </div>
                                    <div class="mb-5">
                                        <label class="labels">Email</label>
                                        <input type="text" class="form-control" name="email" required
                                            placeholder="Edit Email" value="{{ auth()->user()->email }}">
                                        @error('email')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="mt-5 text-center"><button class="btn btn-primary profile-button"
                                            type="submit">Simpan Profil</button></div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-body">
                <h4 class="card-title">Ganti Password</h4>
                <div class="container rounded bg-white mt-5 mb-5">
                    <form method="POST" action="/changePassword/{{ auth()->user()->id }}">
                        @csrf
                        <div class="mb-3">
                            <label class="small mb-1" for="old_pass">Password Lama</label>
                            <input required class="form-control @error('old_pass') is-invalid @enderror" id="old_pass"
                                name="old_pass" type="password">
                            @error('old_pass')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="small mb-1" for="new_pass">Password Baru</label>
                            <input required class="form-control @error('new_pass') is-invalid @enderror" id="new_pass"
                                name="new_pass" type="password" />
                            @error('new_pass')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="small mb-1" for="konf_pass">Konfirmasi Password Baru</label>
                            <input required class="form-control @error('konf_pass') is-invalid @enderror" id="konf_pass"
                                name="konf_pass" type="password" />
                            @error('konf_pass')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <!-- Submit button-->
                        <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
