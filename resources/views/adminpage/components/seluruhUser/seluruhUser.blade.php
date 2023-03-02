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
                <h4 class="card-title">User Terdaftar</h4>
                <div class="table-responsive">
                    <table class="table dt-responsive" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th class="text-center"> No </th>
                                <th class="text-center"> Nama </th>
                                <th class="text-center"> Email </th>
                                <th class="text-center"> Telepon </th>
                                <th class="text-center"> Foto </th>
                            </tr>
                        </thead>
                        <tbody class="text-center ">
                            @foreach ($users as $i => $user)
                                <tr>
                                    <td> {{ $i + 1 }} </td>
                                    <td> {{ $user->name }} </td>
                                    <td> {{ $user->email }} </td>
                                    <td> {{ $user->no_telp }} </td>
                                    <td>
                                        @if ($user->foto != null)
                                            <img class="rounded-circle" width="70"
                                                src="{{ asset('storage/' . $user->foto) }}"
                                                style="background-size: contain; aspect-ratio: 1/1">
                                        @else
                                            <img class="rounded-circle"
                                                src="https://st3.depositphotos.com/15648834/17930/v/600/depositphotos_179308454-stock-illustration-unknown-person-silhouette-glasses-profile.jpg"
                                                width="70"
                                                style="background-size: contain; border: 0; aspect-ratio: 1/1">
                                        @endif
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
