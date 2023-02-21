@extends('adminpage.layouts.main')
@section('container')
    <div class="container mb-4">
        <div class="container my-5">
            <h2 class="mb-4 text-center" style="font-weight: bold">Total Penjualan Kue</h2>
            <canvas id="myChart" class="mb-5" height="100px"></canvas>
        </div>
        <h2 class="fw-bolder" style="font-weight: bold">Master Data</h2>
        <div class="row mt-3">
            <div class="col-xl-3 col-md-6 mb-4">
              <a href="/data-kategori" class="text-dark">
                <div class="card shadow h-100 py-2" style="border-left: 4px solid yellowgreen">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: yellowgreen">
                                    Total Kategori
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ count($kategoris) }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fa fa-list-ul fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
              </a>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
            <a href="/data-kue" class="text-dark">
                <div class="card shadow h-100 py-2" style="border-left: 4px solid cyan">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: cyan">
                                    Total Produk (Seluruh)
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ count($barangs) }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fa fa-dropbox fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
            <a href="/data-kue" class="text-dark">
                <div class="card shadow h-100 py-2" style="border-left: 4px solid green">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: green">
                                    Total Produk (Tersedia)
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ count($barangSiap) }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fa fa-dropbox fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
      </a>
    </div>
    <div class="container mb-4">
        <h2 class="fw-bolder" style="font-weight: bold">Data Pesanan</h2>
        <div class="row mt-3">
            <a href="/pesanan-admin/belum-dibayar" class="text-dark">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card shadow h-100 py-2" style="border-left: 4px solid coral">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: coral">
                                    Belum Dibayar
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ count($belumDibayar) }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fa fa-usd fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <a href="/pesanan-admin/menunggu-konfirmasi" class="text-dark">
                    <div class="card shadow h-100 py-2" style="border-left: 4px solid crimson">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: crimson">
                                        Menunggu Konfirmasi
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ count($menungguKonfirmasi) }}
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fa fa-clock-o fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <a href="/pesanan-admin/diproses" class="text-dark">
                <div class="card shadow h-100 py-2" style="border-left: 4px solid violet">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: violet">
                                    Diproses
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ count($diproses) }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fa fa-spinner fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
                </a>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <a href="/pesanan-admin/dikirim" class="text-dark">
                <div class="card shadow h-100 py-2" style="border-left: 4px solid goldenrod">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: goldenrod">
                                    Dikirim
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ count($dikirim) }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fa fa-truck fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
                </a>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <a href="/pesanan-admin/selesai" class="text-dark">
                <div class="card shadow h-100 py-2" style="border-left: 4px solid magenta">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: magenta">
                                    Selesai
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ count($penjualanSelesai) }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fa fa-check-square-o fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
                </a>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card shadow h-100 py-2" style="border-left: 4px solid mediumseagreen">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: mediumseagreen">
                                    Hasil Penjualan
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">Rp.
                                    {{ number_format($hasilPenjualan) }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fa fa-money fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container mb-4">
        <h2 class="fw-bolder" style="font-weight: bold">Data Lainnya</h2>
        <div class="row mt-3">
            <div class="col-xl-3 col-md-6 mb-4">
                <a href="/seluruh-user" class="text-dark">
                <div class="card shadow h-100 py-2" style="border-left: 4px solid olive">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: olive">
                                    User Terdaftar
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ count($users) }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fa fa-users fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
                </a>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <a href="/komentar-admin" class="text-dark">
                <div class="card shadow h-100 py-2" style="border-left: 4px solid purple">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: purple">
                                    Total Ulasan User
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ count($komentars) }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fa fa-comments fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
                </a>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script type="text/javascript">
        var labelPesanan = {{ Js::from($labelPesanan) }};
        var dataPesanan = {{ Js::from($dataPesanan) }};
        const data = {
            labels: labelPesanan,
            datasets: [{
                label: 'Total Penjualan Kue',
                backgroundColor: 'rgb(255, 99, 132)',
                borderColor: 'rgb(255, 99, 132)',
                data: dataPesanan,
            }, ]
        };
        const config = {
            type: 'line',
            data: data,
            options: {
                scale: {
                    ticks: {
                        precision: 0
                    }
                }
            }
        };
        const myChart = new Chart(
            document.getElementById('myChart'),
            config,
        );
    </script>
@endsection
