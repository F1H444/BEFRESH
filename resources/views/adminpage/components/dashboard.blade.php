@extends('adminpage.layouts.main')
@section('container')
    <div class="space-y-12">
        <!-- Welcome Header -->
        <div class="relative overflow-hidden bg-dark rounded-[3rem] p-12 text-white shadow-2xl" data-aos="fade-down">
            <div class="absolute top-0 right-0 w-96 h-96 bg-primary/20 rounded-full blur-[100px] -mr-48 -mt-48"></div>
            <div class="absolute bottom-0 left-0 w-64 h-64 bg-primary/10 rounded-full blur-[80px] -ml-32 -mb-32"></div>

            <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-8">
                <div>
                    <span class="text-primary font-black uppercase tracking-[5px] text-xs mb-4 block">Administrator
                        Control</span>
                    <h1 class="text-4xl md:text-5xl font-black mb-3 tracking-tighter">Ringkasan <span
                            class="text-primary italic">Eksklusif</span></h1>
                    <p class="text-white/60 font-medium italic text-lg">Kelola pertumbuhan bisnis BEFRESH Anda dari satu
                        dashboard terpadu.</p>
                </div>
                <div class="flex items-center gap-4 bg-white/5 backdrop-blur-md p-4 rounded-[2rem] border border-white/10">
                    <div
                        class="w-12 h-12 bg-primary rounded-2xl flex items-center justify-center shadow-lg shadow-primary/20">
                        <i data-lucide="calendar" class="w-6 h-6 text-white"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-black uppercase tracking-widest text-white/40">Hari Ini</p>
                        <p class="text-sm font-black text-white uppercase">{{ date('d M Y') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Major Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8" data-aos="fade-up">
            <!-- Revenue Card -->
            <div
                class="group relative bg-primary rounded-[2.5rem] p-8 text-white shadow-xl overflow-hidden transition-all hover:-translate-y-2">
                <div class="absolute -right-6 -bottom-6 opacity-10 group-hover:scale-120 transition-transform duration-700">
                    <i data-lucide="dollar-sign" class="w-40 h-40"></i>
                </div>
                <div class="relative z-10">
                    <div
                        class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-xl flex items-center justify-center mb-6 border border-white/30">
                        <i data-lucide="trending-up" class="w-6 h-6"></i>
                    </div>
                    <p class="text-[10px] font-bold uppercase tracking-[2px] text-white/70 mb-1">Total Pendapatan</p>
                    <h3 class="text-2xl font-black tracking-tighter">Rp {{ number_format($hasilPenjualan) }}</h3>
                </div>
            </div>

            <!-- Orders Card -->
            <div
                class="group relative bg-white rounded-[2.5rem] p-8 border border-gray-100 shadow-sm overflow-hidden transition-all hover:-translate-y-2">
                <div
                    class="absolute -right-6 -bottom-6 text-gray-50/50 group-hover:scale-120 transition-transform duration-700">
                    <i data-lucide="shopping-bag" class="w-40 h-40 text-gray-50"></i>
                </div>
                <div class="relative z-10">
                    <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center mb-6 text-blue-600">
                        <i data-lucide="shopping-bag" class="w-6 h-6"></i>
                    </div>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-[2px] mb-1">Pesanan Selesai</p>
                    <h3 class="text-3xl font-black text-dark tracking-tighter">{{ count($penjualanSelesai) }}</h3>
                </div>
            </div>

            <!-- Items Card -->
            <div
                class="group relative bg-white rounded-[2.5rem] p-8 border border-gray-100 shadow-sm overflow-hidden transition-all hover:-translate-y-2">
                <div
                    class="absolute -right-6 -bottom-6 text-gray-50/50 group-hover:scale-120 transition-transform duration-700">
                    <i data-lucide="package" class="w-40 h-40 text-gray-50"></i>
                </div>
                <div class="relative z-10">
                    <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center mb-6 text-green-600">
                        <i data-lucide="package" class="w-6 h-6"></i>
                    </div>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-[2px] mb-1">Katalog Produk</p>
                    <h3 class="text-3xl font-black text-dark tracking-tighter">{{ count($barangs) }}</h3>
                </div>
            </div>

            <!-- Users Card -->
            <div
                class="group relative bg-white rounded-[2.5rem] p-8 border border-gray-100 shadow-sm overflow-hidden transition-all hover:-translate-y-2">
                <div
                    class="absolute -right-6 -bottom-6 text-gray-50/50 group-hover:scale-120 transition-transform duration-700">
                    <i data-lucide="users" class="w-40 h-40 text-gray-50"></i>
                </div>
                <div class="relative z-10">
                    <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center mb-6 text-purple-600">
                        <i data-lucide="users" class="w-6 h-6"></i>
                    </div>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-[2px] mb-1">Pelanggan Aktif</p>
                    <h3 class="text-3xl font-black text-dark tracking-tighter">{{ count($users) }}</h3>
                </div>
            </div>
        </div>

        <!-- Sales Chart & Recent Flow -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Chart Section -->
            <div class="lg:col-span-2 bg-white rounded-[3rem] p-10 shadow-sm border border-gray-100" data-aos="fade-up">
                <div class="flex items-center justify-between mb-10">
                    <div>
                        <h2 class="text-xl font-black text-dark uppercase tracking-tight italic flex items-center gap-3">
                            <i data-lucide="trending-up" class="w-6 h-6 text-primary"></i> Statistik Penjualan
                        </h2>
                        <p class="text-xs text-gray-400 font-bold uppercase mt-1">Laporan bulanan real-time</p>
                    </div>
                </div>
                <div class="h-[350px] relative">
                    <canvas id="myChart"></canvas>
                </div>
            </div>

            <!-- Order Flow Tracker -->
            <div class="bg-dark rounded-[3rem] p-10 text-white shadow-2xl relative overflow-hidden" data-aos="fade-left">
                @php
                    $orderStats = [
                        [
                            'label' => 'Belum Dibayar',
                            'count' => count($belumDibayar),
                            'color' => 'red',
                            'icon' => 'wallet2',
                            'link' => '/pesanan-admin/belum-dibayar',
                        ],
                        [
                            'label' => 'Sudah Dibayar',
                            'count' => count($menungguKonfirmasi),
                            'color' => 'blue',
                            'icon' => 'patch-check',
                            'link' => '/pesanan-admin/menunggu-konfirmasi',
                        ],
                        [
                            'label' => 'Diproses',
                            'count' => count($diproses),
                            'color' => 'purple',
                            'icon' => 'cog',
                            'link' => '/pesanan-admin/diproses',
                        ],
                        [
                            'label' => 'Dikirim',
                            'count' => count($dikirim),
                            'color' => 'yellow',
                            'icon' => 'truck',
                            'link' => '/pesanan-admin/dikirim',
                        ],
                    ];
                @endphp
                <div class="relative z-10">
                    <h2 class="text-xl font-black text-white uppercase tracking-tight italic mb-8 flex items-center gap-3">
                        <i data-lucide="refresh-cw" class="w-6 h-6 text-primary"></i> Alur Pesanan
                    </h2>

                    <div class="space-y-6">
                        @foreach ($orderStats as $stat)
                            <a href="{{ $stat['link'] }}"
                                class="group block bg-white/5 hover:bg-white/10 border border-white/5 p-5 rounded-3xl transition-all">
                                <div class="flex items-center gap-4">
                                    <div
                                        class="w-12 h-12 rounded-2xl bg-{{ $stat['color'] }}-500/20 flex items-center justify-center text-{{ $stat['color'] }}-400">
                                        <i data-lucide="{{ $stat['icon'] }}" class="w-6 h-6"></i>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-xs font-black uppercase text-white/40 tracking-widest">
                                            {{ $stat['label'] }}</p>
                                        <div class="flex items-center justify-between">
                                            <h4 class="text-xl font-black">{{ $stat['count'] }} <span
                                                    class="text-[10px] font-bold opacity-30">Pesanan</span></h4>
                                            <i data-lucide="chevron-right"
                                                class="w-4 h-4 text-white/20 group-hover:translate-x-1 transition-transform"></i>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Stats: Engagement -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8" data-aos="fade-up" data-aos-delay="300">
            <a href="/seluruh-user"
                class="flex items-center gap-8 p-8 bg-white rounded-[2.5rem] border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-500 group">
                <div
                    class="w-20 h-20 bg-blue-50 rounded-[1.5rem] flex items-center justify-center text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-all duration-500 shadow-inner">
                    <i data-lucide="users" class="w-10 h-10"></i>
                </div>
                <div>
                    <h4 class="text-4xl font-black text-dark tracking-tighter">{{ count($users) }}</h4>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mt-1">Pelanggan Aktif</p>
                </div>
                <i data-lucide="arrow-up-right"
                    class="ml-auto w-6 h-6 text-gray-200 group-hover:text-blue-600 transition-colors"></i>
            </a>

            <a href="/komentar-admin"
                class="flex items-center gap-8 p-8 bg-white rounded-[2.5rem] border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-500 group">
                <div
                    class="w-20 h-20 bg-purple-50 rounded-[1.5rem] flex items-center justify-center text-purple-600 group-hover:bg-purple-600 group-hover:text-white transition-all duration-500 shadow-inner">
                    <i data-lucide="message-square" class="w-10 h-10"></i>
                </div>
                <div>
                    <h4 class="text-4xl font-black text-dark tracking-tighter">{{ count($komentars) }}</h4>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mt-1">Ulasan Toko</p>
                </div>
                <i data-lucide="arrow-up-right"
                    class="ml-auto w-6 h-6 text-gray-200 group-hover:text-purple-600 transition-colors"></i>
            </a>
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        var labelPesanan = {{ Js::from($labelPesanan) }};
        var dataPesanan = {{ Js::from($dataPesanan) }};

        const ctx = document.getElementById('myChart').getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(0, 168, 104, 0.4)');
        gradient.addColorStop(1, 'rgba(0, 168, 104, 0)');

        const myChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labelPesanan,
                datasets: [{
                    label: 'Penjualan Produk',
                    backgroundColor: gradient,
                    borderColor: '#00a868',
                    borderWidth: 4,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#00a868',
                    pointBorderWidth: 2,
                    pointRadius: 6,
                    pointHoverRadius: 8,
                    fill: true,
                    tension: 0.4,
                    data: dataPesanan,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#1a1a1a',
                        padding: 15,
                        titleFont: {
                            size: 14,
                            weight: 'bold',
                            family: 'Outfit'
                        },
                        bodyFont: {
                            size: 13,
                            family: 'Outfit'
                        },
                        cornerRadius: 12,
                        displayColors: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            font: {
                                family: 'Outfit',
                                weight: 'bold'
                            },
                            color: '#94a3b8'
                        },
                        grid: {
                            color: 'rgba(0,0,0,0.03)',
                            drawBorder: false
                        }
                    },
                    x: {
                        ticks: {
                            font: {
                                family: 'Outfit',
                                weight: 'bold'
                            },
                            color: '#94a3b8'
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    </script>
@endsection
