<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

        <li class="nav-item">
            <a class="nav-link " href="/dashboard-admin">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>
        </li><!-- End Dashboard Nav -->



        <li class="nav-heading">Admin</li>

        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#data-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-database"></i><span>Data Admin</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="data-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
                <li>
                    <a class="nav-link" href="/data-kategori"><i class="bi bi-circle"></i><span>Data Kategori</span></a>
                </li>
                <li>
                    <a class="nav-link" href="/data-kue"><i class="bi bi-circle"></i><span>Data Kue</span></a>
                </li>
            </ul>
        </li><!-- End data Nav -->

        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#pesanan-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-cart"></i><span>Pesanan</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="pesanan-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
                <li>
                    <a href="/pesanan-admin/belum-dibayar"><i class="bi bi-circle"></i><span>Belum Dibayar</span>
                        <span class="top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            {{ App\Models\Checkout::where('payment_status', '1')->count() }}
                        </span>
                    </a>
                </li>
                <li>
                    <a href="/pesanan-admin/menunggu-konfirmasi"><i class="bi bi-circle"></i><span>Menunggu
                            Konfirmasi</span>
                        <span class="top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            {{ App\Models\Checkout::where('status', '1')->count() }}
                        </span>
                    </a>
                </li>
                <li>
                    <a href="/pesanan-admin/diproses"><i class="bi bi-circle"></i><span>Diproses</span>
                        <span class="top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            {{ App\Models\Checkout::where('status', '2')->count() }}
                        </span>
                    </a>
                </li>
                <li>
                    <a href="/pesanan-admin/dikirim"><i class="bi bi-circle"></i><span>Dikirim</span>
                        <span class="top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            {{ App\Models\Checkout::where('status', '3')->count() }}
                        </span>
                    </a>
                </li>
                <li>
                    <a href="/pesanan-admin/selesai"><i class="bi bi-circle"></i><span>Selesai</span>
                        <span class="top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            {{ App\Models\Checkout::where('status', '4')->count() }}
                        </span>
                    </a>
                </li>
                <li>
                    <a href="/pesanan-admin/dibatalkan"><i class="bi bi-circle"></i><span>Dibatalkan</span>
                        <span class="top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            {{ App\Models\Checkout::where('status', '5')->count() }}
                        </span>
                    </a>
                </li>
            </ul>
        </li><!-- End pesanan Nav -->

        <li class="nav-item">
            <a class="nav-link collapsed" href="/komentar-admin">
                <i class="bi bi-chat"></i>
                <span>Komentar</span>
            </a>
        </li><!-- End Komentar Page Nav -->

        <li class="nav-item">
            <a class="nav-link collapsed" href="/rating-produk">
                <i class="bi bi-star"></i>
                <span>Rating</span>
            </a>
        </li><!-- End Rating Page Nav -->


        <li class="nav-item">
            <a class="nav-link collapsed" href="/seluruh-user">
                <i class="fa fa-users" aria-hidden="true"></i>
                <span>Seluruh User</span>
            </a>
        </li><!-- End User Page Nav -->

        <li class="nav-item">
            <a class="nav-link collapsed" href="/setting">
                <i class="bi bi-gear"></i>
                <span>Pengaturan</span>
            </a>
        </li><!-- End Settings Page Nav -->

        

    </ul>

</aside>
