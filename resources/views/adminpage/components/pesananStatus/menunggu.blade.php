@extends('adminpage.layouts.main')

@section('container')
    <div class="container-fluid px-6 py-8">
        <!-- Modern Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10">
            <div data-aos="fade-right">
                <h1 class="text-3xl font-black text-gray-900 tracking-tight">Menunggu <span
                        class="text-primary italic">Konfirmasi</span></h1>
                <p class="text-gray-500 mt-2 font-medium italic text-sm">Review dan validasi transaksi pembayaran yang telah
                    diselesaikan pelanggan.</p>
            </div>
            <div class="flex items-center gap-4" data-aos="fade-left">
                <div
                    class="bg-white/80 backdrop-blur-md px-6 py-4 rounded-3xl border border-gray-100 shadow-sm flex items-center gap-4">
                    <div
                        class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 shadow-inner">
                        <i class="bi bi-clock-history text-xl"></i>
                    </div>
                    <div>
                        <div class="text-2xl font-black text-gray-900 leading-none mb-1">{{ count($checkouts) }}</div>
                        <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Total Antrian</div>
                    </div>
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-8 animate-fade-in" data-aos="zoom-in">
                <div
                    class="bg-primary text-white px-8 py-4 rounded-3xl shadow-lg shadow-green-200 flex items-center gap-4 transition-all">
                    <i class="bi bi-check-circle-fill text-xl"></i>
                    <span class="font-bold tracking-tight">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        <!-- Premium Table Card -->
        <div class="bg-white rounded-[2.5rem] shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden"
            data-aos="fade-up">
            <div class="p-8 border-b border-gray-50 flex items-center justify-between bg-gray-50/20">
                <h3 class="text-lg font-black text-gray-800 tracking-tighter uppercase tracking-[1px]">Data Transaksi</h3>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 bg-indigo-500 rounded-full animate-ping"></span>
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest italic">Waiting
                        Action</span>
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
                            <th class="px-6 py-4 text-[11px] font-black uppercase text-gray-400 text-center">Status</th>
                            <th
                                class="px-6 py-4 text-[11px] font-black uppercase text-gray-400 tracking-widest text-center rounded-r-2xl">
                                Manage</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-0">
                        @foreach ($checkouts as $checkout)
                            <tr class="group transition-all duration-300">
                                <td
                                    class="px-6 py-7 text-center bg-white group-hover:bg-gray-50 rounded-l-2xl border-y border-l border-gray-100 transition-colors">
                                    <span
                                        class="text-sm font-black text-gray-300 group-hover:text-indigo-600 transition-colors italic">#{{ sprintf('%04d', $checkout->id) }}</span>
                                </td>
                                <td
                                    class="px-6 py-7 bg-white group-hover:bg-gray-50 border-y border-gray-100 transition-colors">
                                    <div class="flex items-center gap-5">
                                        <div
                                            class="w-14 h-14 rounded-2xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600 font-black text-lg shadow-sm group-hover:scale-105 transition-transform duration-500">
                                            {{ substr($checkout->alamat->nama_penerima, 0, 1) }}
                                        </div>
                                        <div>
                                            <div
                                                class="text-base font-black text-gray-800 tracking-tight group-hover:text-indigo-700 transition-colors">
                                                {{ $checkout->alamat->nama_penerima }}</div>
                                            <div
                                                class="text-[10px] font-bold text-gray-400 mt-1 max-w-[200px] truncate leading-relaxed">
                                                <i class="bi bi-geo-alt-fill text-red-300"></i>
                                                {{ $checkout->alamat->alamat }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td
                                    class="px-6 py-7 bg-white group-hover:bg-gray-50 border-y border-gray-100 transition-colors text-center">
                                    <div class="inline-flex flex-col items-center">
                                        <span class="text-sm font-black text-gray-900">Rp
                                            {{ number_format($checkout->total) }}</span>
                                        <span class="text-[9px] font-bold text-gray-400 uppercase tracking-tighter">Total
                                            Amount</span>
                                    </div>
                                </td>
                                <td
                                    class="px-6 py-7 bg-white group-hover:bg-gray-50 border-y border-gray-100 transition-colors text-center">
                                    <span
                                        class="inline-flex items-center px-4 py-2 rounded-2xl bg-indigo-100 text-indigo-600 text-[10px] font-black uppercase tracking-widest border border-indigo-200 shadow-sm group-hover:bg-indigo-600 group-hover:text-white transition-all duration-300">
                                        Sudah Bayar
                                    </span>
                                </td>
                                <td
                                    class="px-6 py-7 bg-white group-hover:bg-gray-50 rounded-r-2xl border-y border-r border-gray-100 text-center transition-colors">
                                    <div class="flex items-center justify-center gap-3">
                                        <a href="/pesanan/admin/{{ $checkout->id }}"
                                            class="w-10 h-10 bg-gray-50 text-gray-400 rounded-xl flex items-center justify-center hover:bg-primary hover:text-white transition-all shadow-sm">
                                            <i class="bi bi-eye text-lg"></i>
                                        </a>
                                        <form action="/changeStatus/{{ $checkout->id }}" method="post" class="m-0">
                                            @csrf
                                            <input type="hidden" name="action" value="konfirmasi">
                                            <button type="submit"
                                                class="w-10 h-10 bg-green-50 text-green-600 rounded-xl flex items-center justify-center hover:bg-green-600 hover:text-white transition-all shadow-sm">
                                                <i class="bi bi-check2-all text-lg"></i>
                                            </button>
                                        </form>
                                    </div>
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

        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            padding: 1.5rem 2rem !important;
            border-bottom: 1px solid #f3f4f6;
        }

        .dataTables_filter input {
            background: #ffffff !important;
            border-radius: 12px !important;
            border: 1px solid #e5e7eb !important;
            padding: 0.6rem 1.2rem !important;
            width: 250px !important;
        }
    </style>
@endsection
