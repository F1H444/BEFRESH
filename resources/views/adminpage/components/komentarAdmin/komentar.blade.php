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
                <h4 class="card-title">Komentar Pelanggan</h4>
                <div class="table-responsive">
                    <table class="table table-striped dt-responsive nowrap stripe" id="dataTable" width="100%"
                        cellspacing="0">
                        <thead>
                            <tr>
                                <th class="text-center"> No </th>
                                <th class="text-center"> Nama </th>
                                <th class="text-center"> Komentar </th>
                            </tr>
                        </thead>
                        <tbody class="text-center ">
                            @foreach ($komentars as $i => $komentar)
                                <tr>
                                    <td> {{ $i + 1 }} </td>
                                    <td> {{ $komentar->user->name }} </td>
                                    <td>
                                        {{ Str::limit($komentar->komentar, 50, '...') }}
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
