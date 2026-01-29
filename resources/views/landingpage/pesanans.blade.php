@extends('landingpage.layouts.main')
@section('container')
    <!-- Header Section -->
    <section class="bg-gray-50 py-12">
        <div class="container mx-auto px-4">
            <div data-aos="fade-down">
                <h1 class="text-3xl font-black text-dark mb-2">Riwayat <span class="text-primary italic">Pesanan</span></h1>
                <div class="flex items-center gap-2 text-sm font-bold text-gray-400">
                    <a href="/" class="hover:text-primary transition-colors">Beranda</a>
                    <i data-lucide="chevron-right" class="w-4 h-4 text-gray-300"></i>
                    <span class="text-primary">Pesanan Saya</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Orders Section -->
    <section class="py-16 min-h-[60vh]">
        <div class="container mx-auto px-4">
            <!-- Notifications -->
            @if (session('success'))
                <div class="mb-8 p-4 bg-green-50 border border-green-100 rounded-2xl flex items-center gap-3 text-green-600 animate-fade-in"
                    data-aos="fade-up">
                    <i data-lucide="check-circle" class="w-5 h-5"></i>
                    <span class="text-sm font-bold">{{ session('success') }}</span>
                </div>
            @endif
            @if (session('info'))
                <div class="mb-8 p-4 bg-blue-50 border border-blue-100 rounded-2xl flex items-center gap-3 text-blue-600 animate-fade-in"
                    data-aos="fade-up">
                    <i data-lucide="info" class="w-5 h-5"></i>
                    <span class="text-sm font-bold">{{ session('info') }}</span>
                </div>
            @endif
            @if (session('error'))
                <div class="mb-8 p-4 bg-red-50 border border-red-100 rounded-2xl flex items-center gap-3 text-red-600 animate-fade-in"
                    data-aos="fade-up">
                    <i data-lucide="alert-circle" class="w-5 h-5"></i>
                    <span class="text-sm font-bold">{{ session('error') }}</span>
                </div>
            @endif

            @if ($checkouts->count() > 0)
                <div class="bg-white rounded-[2rem] border border-gray-100 shadow-sm overflow-hidden" data-aos="fade-up">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50/50 border-b border-gray-100">
                                    <th class="px-8 py-6 text-[10px] font-black text-gray-400 uppercase tracking-widest">#
                                    </th>
                                    <th class="px-8 py-6 text-[10px] font-black text-gray-400 uppercase tracking-widest">
                                        Penerima & Alamat</th>
                                    <th class="px-8 py-6 text-[10px] font-black text-gray-400 uppercase tracking-widest">
                                        Total Harga</th>
                                    <th
                                        class="px-8 py-6 text-[10px] font-black text-gray-400 uppercase tracking-widest text-center">
                                        Status</th>
                                    <th
                                        class="px-8 py-6 text-[10px] font-black text-gray-400 uppercase tracking-widest text-right">
                                        Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @foreach ($checkouts as $checkout)
                                    <tr class="group hover:bg-gray-50/30 transition-colors">
                                        <td class="px-8 py-6 font-bold text-gray-400 text-sm">
                                            {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                        </td>
                                        <td class="px-8 py-6">
                                            <h6 class="font-black text-dark text-sm uppercase tracking-tight mb-1">
                                                {{ $checkout->alamat->nama_penerima }}</h6>
                                            <p class="text-xs text-gray-500 font-medium flex items-center gap-1">
                                                <i data-lucide="map-pin" class="w-3 h-3 text-primary"></i>
                                                {{ $checkout->alamat->alamat }}, Surabaya
                                            </p>
                                        </td>
                                        <td class="px-8 py-6">
                                            <span class="font-black text-dark">Rp
                                                {{ number_format($checkout->total) }}</span>
                                        </td>
                                        <td class="px-8 py-6 text-center">
                                            @if ($checkout->payment_status == '1' && $checkout->status == '5')
                                                <span
                                                    class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase bg-red-100 text-red-600">Dibatalkan</span>
                                            @elseif ($checkout->payment_status == '1')
                                                <span
                                                    class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase bg-gray-100 text-gray-600">Belum
                                                    Dibayar</span>
                                            @elseif($checkout->payment_status == '2')
                                                @php
                                                    $statusClasses = [
                                                        '1' => 'bg-blue-100 text-blue-600',
                                                        '2' => 'bg-purple-100 text-purple-600',
                                                        '3' => 'bg-green-100 text-green-600',
                                                        '4' => 'bg-green-100 text-green-600',
                                                    ];
                                                    $statusLabels = [
                                                        '1' => 'Sudah Dibayar',
                                                        '2' => 'Diproses',
                                                        '3' => 'Dikirim',
                                                        '4' => 'Selesai',
                                                    ];
                                                @endphp
                                                <span
                                                    class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase {{ $statusClasses[$checkout->status] ?? 'bg-gray-100 text-gray-600' }}">
                                                    {{ $statusLabels[$checkout->status] ?? 'Unknown' }}
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase bg-gray-200 text-gray-500">Kadaluarsa</span>
                                            @endif
                                        </td>
                                        <td class="px-8 py-6 text-right">
                                            <div class="flex items-center justify-end gap-2">
                                                @if ($checkout->payment_status == '1' && $checkout->status != '5')
                                                    <form action="{{ route('pesanan.cekStatus', $checkout->id) }}"
                                                        method="post" class="m-0">
                                                        @csrf
                                                        <button type="submit"
                                                            class="p-2 bg-blue-50 text-blue-500 hover:bg-blue-500 hover:text-white rounded-xl transition-all"
                                                            title="Sinkronisasi Status">
                                                            <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                                                        </button>
                                                    </form>
                                                @endif

                                                @if ($checkout->payment_status != '3' && $checkout->status != '5')
                                                    <a href="/pesanan/{{ $checkout->id }}"
                                                        class="p-2 bg-primary/10 text-primary hover:bg-primary hover:text-white rounded-xl transition-all"
                                                        title="Detail">
                                                        <i data-lucide="eye" class="w-4 h-4"></i>
                                                    </a>
                                                @endif

                                                @if ($checkout->status == '5' || $checkout->payment_status == '3' || $checkout->status == '4')
                                                    <form action="{{ route('pesanan.changeStatus', $checkout->id) }}"
                                                        method="post" class="m-0">
                                                        @csrf
                                                        <input type="hidden" name="action" value="hapus">
                                                        <button type="submit"
                                                            class="p-2 bg-red-50 text-red-500 hover:bg-red-500 hover:text-white rounded-xl transition-all"
                                                            title="Hapus">
                                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                                        </button>
                                                    </form>
                                                @endif

                                                @if ($checkout->payment_status == '1' && $checkout->status != '5')
                                                    <form action="{{ route('pesanan.changeStatus', $checkout->id) }}"
                                                        method="post" class="m-0">
                                                        @csrf
                                                        <input type="hidden" name="action" value="batal">
                                                        <button type="submit"
                                                            class="p-2 bg-red-50 text-red-500 hover:bg-red-500 hover:text-white rounded-xl transition-all"
                                                            title="Batalkan">
                                                            <i data-lucide="x-circle" class="w-4 h-4"></i>
                                                        </button>
                                                    </form>
                                                @endif

                                                @if ($checkout->status == '3')
                                                    <form action="{{ route('pesanan.changeStatus', $checkout->id) }}"
                                                        method="post" class="m-0">
                                                        @csrf
                                                        <input type="hidden" name="action" value="terima">
                                                        <button type="submit"
                                                            class="px-4 py-2 bg-green-500 text-white rounded-xl font-black text-[10px] uppercase tracking-widest hover:bg-green-600 transition-all">
                                                            Diterima
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <div class="text-center py-20 bg-white rounded-[3rem] border-2 border-dashed border-gray-100"
                    data-aos="zoom-in">
                    <div
                        class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6 text-gray-300">
                        <i data-lucide="package-search" class="w-12 h-12"></i>
                    </div>
                    <h3 class="text-2xl font-black text-dark mb-4">Belum Ada Pesanan</h3>
                    <p class="text-gray-500 mb-8 max-w-sm mx-auto font-medium leading-relaxed">Anda belum memiliki riwayat
                        pesanan. Mulai pilih produk segar favorit Anda sekarang!</p>
                    <a href="/shop" class="btn-primary-modern inline-flex items-center gap-2">
                        Mulai Belanja <i data-lucide="arrow-right" class="w-5 h-5"></i>
                    </a>
                </div>
            @endif
        </div>
    </section>
@endsection
