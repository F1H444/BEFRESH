@extends('adminpage.layouts.main')

@section('container')
    <div class="container-fluid px-6 py-8">
        <!-- Modern Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10">
            <div data-aos="fade-right">
                <h1 class="text-3xl font-black text-gray-900 tracking-tight">Pesanan <span class="text-red-500 italic">Belum
                        Dibayar</span></h1>
                <p class="text-gray-500 mt-2 font-medium italic text-sm">Monitor pesanan yang sedang menunggu penyelesaian
                    pembayaran dari sisi pelanggan.</p>
            </div>
            <div class="flex items-center gap-4" data-aos="fade-left">
                <div
                    class="bg-white/80 backdrop-blur-md px-6 py-4 rounded-3xl border border-gray-100 shadow-sm flex items-center gap-4">
                    <div class="w-12 h-12 bg-red-50 rounded-2xl flex items-center justify-center text-red-600 shadow-inner">
                        <i class="bi bi-wallet2 text-xl"></i>
                    </div>
                    <div>
                        <div class="text-2xl font-black text-gray-900 leading-none mb-1">{{ count($checkouts) }}</div>
                        <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Unpaid Orders</div>
                    </div>
                </div>
            </div>
        </div>

        @if (session('berhasil'))
            <div class="mb-8 animate-fade-in" data-aos="zoom-in">
                <div
                    class="bg-green-500 text-white px-8 py-4 rounded-3xl shadow-lg shadow-green-200 flex items-center gap-4">
                    <i class="bi bi-check-circle-fill text-xl"></i>
                    <span class="font-bold">{{ session('berhasil') }}</span>
                </div>
            </div>
        @endif

        <!-- Premium Table Card -->
        <div class="bg-white rounded-[2.5rem] shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden"
            data-aos="fade-up">
            <div class="p-8 border-b border-gray-50 flex items-center justify-between bg-gray-50/20">
                <h3 class="text-lg font-black text-gray-800 tracking-tighter uppercase tracking-[1px]">Data Transaksi
                    Tertunda</h3>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 bg-red-500 rounded-full animate-pulse"></span>
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest italic">Action
                        Required</span>
                </div>
            </div>

            <div class="overflow-x-auto p-4">
                <table class="table w-full border-separate border-spacing-y-3" id="dataTable">
                    <thead>
                        <tr class="bg-gray-50/50">
                            <th
                                class="px-6 py-4 text-[11px] font-black uppercase text-gray-400 text-center rounded-l-2xl w-24">
                                Order ID</th>
                            <th class="px-6 py-4 text-[11px] font-black uppercase text-gray-400">Penerima & Alamat</th>
                            <th class="px-6 py-4 text-[11px] font-black uppercase text-gray-400 text-center">Nominal</th>
                            <th class="px-6 py-4 text-[11px] font-black uppercase text-gray-400 text-center">Payment Status
                            </th>
                            <th
                                class="px-6 py-4 text-[11px] font-black uppercase text-gray-400 tracking-widest text-center rounded-r-2xl w-32">
                                Interaction</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-0">
                        @foreach ($checkouts as $checkout)
                            <tr class="group transition-all duration-300">
                                <td
                                    class="px-6 py-7 text-center bg-white group-hover:bg-gray-50 rounded-l-2xl border-y border-l border-gray-100 transition-colors">
                                    <span
                                        class="text-sm font-black text-gray-300 group-hover:text-red-500 transition-colors italic">#{{ sprintf('%04d', $checkout->id) }}</span>
                                </td>
                                <td
                                    class="px-6 py-7 bg-white group-hover:bg-gray-50 border-y border-gray-100 transition-colors">
                                    <div class="flex items-center gap-5">
                                        <div
                                            class="w-14 h-14 rounded-2xl bg-red-50 border border-red-100 flex items-center justify-center text-red-600 font-black text-lg shadow-sm group-hover:scale-105 transition-transform duration-500">
                                            {{ substr($checkout->alamat->nama_penerima, 0, 1) }}
                                        </div>
                                        <div>
                                            <div
                                                class="text-base font-black text-gray-800 tracking-tight group-hover:text-red-700 transition-colors">
                                                {{ $checkout->alamat->nama_penerima }}</div>
                                            <div
                                                class="text-[10px] font-bold text-gray-400 mt-1 max-w-[200px] truncate leading-relaxed italic">
                                                <i class="bi bi-geo-alt"></i> {{ $checkout->alamat->alamat }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td
                                    class="px-6 py-7 bg-white group-hover:bg-gray-50 border-y border-gray-100 transition-colors text-center">
                                    <span class="text-sm font-black text-gray-900">Rp
                                        {{ number_format($checkout->total) }}</span>
                                </td>
                                <td
                                    class="px-6 py-7 bg-white group-hover:bg-gray-50 border-y border-gray-100 transition-colors text-center">
                                    <span
                                        class="inline-flex items-center px-4 py-2 rounded-2xl bg-red-50 text-red-600 text-[10px] font-black uppercase tracking-widest border border-red-100 shadow-sm group-hover:bg-red-600 group-hover:text-white transition-all duration-300">
                                        Belum Bayar
                                    </span>
                                </td>
                                <td
                                    class="px-6 py-7 bg-white group-hover:bg-gray-50 rounded-r-2xl border-y border-r border-gray-100 text-center transition-colors">
                                    <a href="/pesanan/admin/{{ $checkout->id }}"
                                        class="w-12 h-12 bg-gray-50 text-gray-400 rounded-2xl flex items-center justify-center hover:bg-dark hover:text-white transition-all shadow-sm mx-auto">
                                        <i class="bi bi-eye text-lg"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <style>
        .table {
            border-collapse: separate !important;
            border-spacing: 0 12px !important;
        }
    </style>
@endsection
