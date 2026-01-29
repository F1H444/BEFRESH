@extends('adminpage.layouts.main')
@section('container')
    <div class="space-y-8">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6" data-aos="fade-down">
            <div>
                <h1 class="text-3xl font-black text-dark mb-2 uppercase tracking-tighter">Pesanan <span
                        class="text-primary italic">Dibatalkan</span></h1>
                <p class="text-gray-500 font-medium italic">Daftar transaksi yang dibatalkan oleh sistem atau pelanggan.</p>
            </div>
            <div class="flex items-center gap-3">
                <div
                    class="bg-white/80 backdrop-blur-md px-6 py-4 rounded-[1.5rem] border border-gray-100 shadow-sm flex items-center gap-4">
                    <div class="w-10 h-10 bg-red-50 rounded-xl flex items-center justify-center text-red-600 font-bold">
                        {{ count($checkouts) }}
                    </div>
                    <div>
                        <p class="text-[10px] font-black uppercase tracking-widest text-gray-400">Total Batal</p>
                    </div>
                </div>
            </div>
        </div>

        @if (session('berhasil'))
            <div
                class="p-4 bg-green-50 border border-green-100 rounded-2xl flex items-center gap-3 text-green-600 shadow-sm animate-fade-in">
                <i data-lucide="check-circle" class="w-5 h-5"></i>
                <span class="text-sm font-bold">{{ session('berhasil') }}</span>
            </div>
        @endif

        <!-- Table Card -->
        <div class="bg-white rounded-[2.5rem] shadow-xl border border-gray-100 overflow-hidden" data-aos="fade-up"
            data-aos-delay="100">
            <div class="p-8">
                <div class="table-responsive">
                    <table class="w-full" id="dataTable" style="border-collapse: separate; border-spacing: 0 10px;">
                        <thead>
                            <tr class="bg-gray-50/50 text-left">
                                <th
                                    class="py-4 px-6 text-[10px] font-black text-gray-400 uppercase tracking-widest rounded-l-2xl">
                                    ID</th>
                                <th class="py-4 px-6 text-[10px] font-black text-gray-400 uppercase tracking-widest">
                                    Penerima</th>
                                <th class="py-4 px-6 text-[10px] font-black text-gray-400 uppercase tracking-widest">Alamat
                                    Pengiriman</th>
                                <th class="py-4 px-6 text-[10px] font-black text-gray-400 uppercase tracking-widest">Total
                                    Bayar</th>
                                <th
                                    class="py-4 px-6 text-[10px] font-black text-gray-400 uppercase tracking-widest text-center">
                                    Status</th>
                                <th
                                    class="py-4 px-6 text-[10px] font-black text-gray-400 uppercase tracking-widest text-right rounded-r-2xl">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($checkouts as $checkout)
                                <tr class="group hover:bg-gray-50 transition-all duration-300">
                                    <td
                                        class="py-4 px-6 font-bold text-gray-400 italic rounded-l-2xl border-y border-l border-transparent group-hover:border-gray-100">
                                        #{{ str_pad($loop->iteration, 3, '0', STR_PAD_LEFT) }}
                                    </td>
                                    <td class="py-4 px-6 border-y border-transparent group-hover:border-gray-100">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center text-red-600 font-black">
                                                {{ substr($checkout->alamat->nama_penerima, 0, 1) }}
                                            </div>
                                            <span
                                                class="font-black text-dark text-sm uppercase tracking-tight">{{ $checkout->alamat->nama_penerima }}</span>
                                        </div>
                                    </td>
                                    <td
                                        class="py-4 px-6 border-y border-transparent group-hover:border-gray-100 italic font-medium text-gray-500 text-sm">
                                        {{ $checkout->alamat->alamat }}, Surabaya
                                    </td>
                                    <td class="py-4 px-6 border-y border-transparent group-hover:border-gray-100">
                                        <span class="font-black text-dark">Rp {{ number_format($checkout->total) }}</span>
                                    </td>
                                    <td
                                        class="py-4 px-6 border-y border-transparent group-hover:border-gray-100 text-center">
                                        <span
                                            class="inline-flex items-center px-4 py-2 rounded-full text-[10px] font-black uppercase tracking-widest bg-red-50 text-red-600 border border-red-100">
                                            Dibatalkan
                                        </span>
                                    </td>
                                    <td
                                        class="py-4 px-6 rounded-r-2xl border-y border-r border-transparent group-hover:border-gray-100 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="/pesanan/admin/{{ $checkout->id }}"
                                                class="w-10 h-10 bg-gray-100 text-gray-400 rounded-xl flex items-center justify-center hover:bg-primary hover:text-white transition-all shadow-sm">
                                                <i data-lucide="eye" class="w-5 h-5"></i>
                                            </a>
                                        </div>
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
