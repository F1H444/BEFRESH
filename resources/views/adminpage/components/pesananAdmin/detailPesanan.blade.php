@extends('adminpage.layouts.main')
@section('container')
    <div class="space-y-8">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6" data-aos="fade-down">
            <div>
                <a href="javascript:history.back()"
                    class="inline-flex items-center gap-2 text-sm font-black text-primary uppercase tracking-widest mb-4 hover:gap-3 transition-all">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali Ke Daftar
                </a>
                <h1 class="text-3xl font-black text-dark mb-2 uppercase tracking-tighter">Detail <span
                        class="text-primary italic">Pesanan</span></h1>
                <p class="text-gray-500 font-medium italic">ID Transaksi: #{{ $checkout->id }}</p>
            </div>

            <div class="flex items-center gap-4">
                @php
                    $statusLabels = [
                        '1' => ['label' => 'Menunggu Konfirmasi', 'color' => 'bg-blue-100 text-blue-600'],
                        '2' => ['label' => 'Sedang Diproses', 'color' => 'bg-purple-100 text-purple-600'],
                        '3' => ['label' => 'Sedang Dikirim', 'color' => 'bg-green-100 text-green-600'],
                        '4' => ['label' => 'Selesai', 'color' => 'bg-green-100 text-green-600'],
                        '5' => ['label' => 'Dibatalkan', 'color' => 'bg-red-100 text-red-600'],
                    ];
                    $badge = $statusLabels[$checkout->status] ?? [
                        'label' => 'Unknown',
                        'color' => 'bg-gray-100 text-gray-600',
                    ];
                    if ($checkout->payment_status == '1' && $checkout->status != '5') {
                        $badge = ['label' => 'Belum Dibayar', 'color' => 'bg-green-100 text-green-600'];
                    }
                @endphp
                <span
                    class="px-6 py-3 rounded-2xl text-xs font-black uppercase tracking-[2px] {{ $badge['color'] }} shadow-sm">
                    {{ $badge['label'] }}
                </span>
            </div>
        </div>

        @if (session('berhasil'))
            <div class="p-4 bg-green-50 border border-green-100 rounded-2xl flex items-center gap-3 text-green-600 shadow-sm"
                data-aos="fade-up">
                <i data-lucide="check-circle" class="w-5 h-5"></i>
                <span class="text-sm font-bold">{{ session('berhasil') }}</span>
            </div>
        @endif

        <div class="flex flex-wrap -mx-4">
            <!-- Left Side: Shipping & Buyer -->
            <div class="w-full lg:w-1/2 px-4 mb-8 lg:mb-0">
                <div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-sm overflow-hidden h-full"
                    data-aos="fade-right" data-aos-delay="100">
                    <div class="p-8 border-b border-gray-50 bg-gray-50/50">
                        <h3 class="text-xl font-black text-dark flex items-center gap-3 uppercase tracking-tight italic">
                            <i data-lucide="user" class="w-6 h-6 text-primary"></i> Data Penerima
                        </h3>
                    </div>
                    <div class="p-8 space-y-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div>
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Nama Lengkap
                                </p>
                                <p class="font-bold text-dark text-lg italic">{{ $checkout->alamat->nama_penerima }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Kontak</p>
                                <p class="font-bold text-dark text-lg italic">{{ $checkout->alamat->no_hp }}</p>
                            </div>
                        </div>

                        <div>
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Alamat Pengiriman
                            </p>
                            <p
                                class="font-semibold text-gray-600 leading-relaxed bg-gray-50 p-6 rounded-2xl border border-gray-100 italic">
                                {{ $checkout->alamat->alamat }}, {{ $checkout->alamat->kode_pos }}, Surabaya
                            </p>
                        </div>

                        <div class="p-6 bg-primary/5 rounded-[2rem] border border-primary/10">
                            <p class="text-[10px] font-black text-primary uppercase tracking-widest mb-2">Catatan Pesanan
                            </p>
                            <p class="text-sm font-medium text-primary/80 italic">
                                "{{ $checkout->catatan ?: 'Tidak ada catatan dari pelanggan' }}"</p>
                        </div>

                        <div class="pt-6 border-t border-gray-50">
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Waktu Pemesanan
                            </p>
                            <p class="font-bold text-dark italic">
                                {{ \Carbon\Carbon::parse($checkout->created_at)->format('d F Y, H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Items & Financial -->
            <div class="w-full lg:w-1/2 px-4">
                <div class="bg-dark rounded-[2.5rem] p-10 text-white shadow-2xl h-full flex flex-col" data-aos="fade-left"
                    data-aos-delay="200">
                    <h3 class="text-xl font-black mb-10 flex items-center gap-3 uppercase tracking-tight italic">
                        <i data-lucide="shopping-bag" class="w-6 h-6 text-primary"></i> Rincian Produk
                    </h3>

                    <div class="space-y-6 mb-10 flex-1">
                        @foreach ($checkout->pesanans as $pesanan)
                            <div class="flex items-center gap-6 group">
                                <div
                                    class="w-16 h-16 bg-white/10 rounded-2xl overflow-hidden shadow-sm shrink-0 border border-white/5">
                                    <img src="{{ asset('storage/' . $pesanan->produk->foto) }}"
                                        class="w-full h-full object-cover transition-transform group-hover:scale-110">
                                </div>
                                <div class="flex-1">
                                    <h6 class="font-black text-gray-100 uppercase tracking-tight line-clamp-1 italic">
                                        {{ $pesanan->produk->nama }}</h6>
                                    <p class="text-xs text-gray-400 font-bold">Qty: {{ $pesanan->kuantitas }} @ Rp
                                        {{ number_format($pesanan->produk->harga) }}</p>
                                </div>
                                <span class="font-black text-primary italic">Rp
                                    {{ number_format($pesanan->sub_total) }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="space-y-5 pt-8 border-t border-white/10">
                        <div class="flex justify-between items-center text-gray-400">
                            <span class="text-xs font-black uppercase tracking-widest">Ongkos Kirim</span>
                            <span class="text-white font-black italic">Rp {{ number_format($checkout->ongkir) }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-lg font-black uppercase tracking-widest text-primary italic">Total
                                Akhir</span>
                            <span class="text-4xl font-black text-primary tracking-tighter">Rp
                                {{ number_format($checkout->total) }}</span>
                        </div>

                        <div class="pt-8 flex flex-col gap-4">
                            @if ($checkout->payment_status == '1' && $checkout->status != '5')
                                <div
                                    class="p-4 bg-green-500/10 rounded-2xl border border-green-500/20 text-green-400 text-center text-xs font-black uppercase tracking-widest flex items-center justify-center gap-2">
                                    <i data-lucide="alert-circle" class="w-4 h-4"></i> Menunggu Pembayaran
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
