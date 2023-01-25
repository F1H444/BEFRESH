@extends('landingpage.layouts.main')
@section('container')
    <div class="container my-4">
        @if (session('berhasil'))
            <div class="alert alert-success mb-3 col-lg-12" role="alert">
                {{ session('berhasil') }}
            </div>
        @endif
    </div>
    <div class="container rounded bg-white mt-5 mb-5">
        <div class="row">
            <div class="col-md-4 border-right">
                <div class="d-flex flex-column align-items-center text-center p-3 py-5">
                    @if (auth()->user()->foto == null)
                        <img class="rounded-circle mt-5" width="150px"
                            src="https://st3.depositphotos.com/15648834/17930/v/600/depositphotos_179308454-stock-illustration-unknown-person-silhouette-glasses-profile.jpg">
                    @else
                        <img class="rounded-circle mt-5" width="150px"
                            src="{{ asset('storage/' . auth()->user()->foto) }}">
                    @endif

                    <div class="input-group mt-3">
                        <form action="/profile-user/{{ auth()->user()->id }}" method="post" enctype="multipart/form-data"
                            class="col-md-12">
                            <input type="file" name="foto" class="form-control" id="inputGroupFile02">
                    </div>
                </div>
            </div>
            <div class="col-md-8 border-right">
                <div class="p-3 py-5">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="text-right">Profile Settings</h4>
                    </div>
                    <div class="row mt-3">
                        @csrf
                        <div class="mb-5">
                            <label class="labels">Name</label>
                            <input type="text" class="form-control" name="name" required placeholder="Edit Nama"
                                value="{{ auth()->user()->name }}">
                        </div>
                        <div class="mb-5">
                            <label class="labels">Phone Number</label>
                            <input type="text" class="form-control" name="no_telp" required
                                placeholder="Edit Phone Number" value="{{ auth()->user()->no_telp }}">
                        </div>
                        <div class="mb-5">
                            <label class="labels">Email </label>
                            <input type="text" class="form-control" name="email" required placeholder="Edit Email"
                                value="{{ auth()->user()->email }}">
                            @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mt-5 text-center"><button class="btn btn-primary profile-button" type="submit">Save
                                Profile</button></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection
