@extends('adminpage.layouts.main')

@section('container')
    <div class="container-fluid px-6 py-8">
        <!-- Modern Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10">
            <div data-aos="fade-right">
                <h1 class="text-3xl font-black text-gray-900 tracking-tight">Riwayat <span
                        class="text-primary italic">Penjualan</span></h1>
                <p class="text-gray-500 mt-2 font-medium italic text-sm">Arsip lengkap transaksi yang telah berhasil
                    diselesaikan dan terverifikasi.</p>
            </div>
            <div class="flex items-center gap-4" data-aos="fade-left">
                <div
                    class="bg-white/80 backdrop-blur-md px-6 py-4 rounded-3xl border border-gray-100 shadow-sm flex items-center gap-4">
                    <div
                        class="w-12 h-12 bg-green-50 rounded-2xl flex items-center justify-center text-green-600 shadow-inner">
                        <i class="bi bi-patch-check text-xl"></i>
                    </div>
                    <div>
                        <div class="text-2xl font-black text-gray-900 leading-none mb-1">{{ count($checkouts) }}</div>
                        <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Completed Orders</div>
                    </div>
                </div>
            </div>
        </div>

        @if (session('berhasil'))
            <div class="mb-8 animate-fade-in" data-aos="zoom-in">
                <div class="bg-primary text-white px-8 py-4 rounded-3xl shadow-lg flex items-center gap-4 transition-all">
                    <i class="bi bi-check-circle-fill text-xl"></i>
                    <span class="font-bold">{{ session('berhasil') }}</span>
                </div>
            </div>
        @endif

        <!-- Filter & Report Card -->
        <div class="bg-dark rounded-[3rem] p-10 text-white shadow-2xl relative overflow-hidden mb-12 border border-white/5"
            data-aos="fade-up">
            <div class="absolute top-0 right-0 w-64 h-64 bg-primary/20 rounded-full blur-[80px] -mr-32 -mt-32"></div>
            <div class="relative z-10">
                <h3 class="text-xl font-black uppercase tracking-tight italic mb-8 flex items-center gap-3">
                    <i class="bi bi-file-earmark-bar-graph text-primary text-2xl"></i> Cetak Laporan Detail
                </h3>
                <form action="/cetak-pdf" method="get" class="flex flex-wrap items-end gap-6">
                    <div class="flex-1 min-w-[300px]">
                        <label class="block text-[10px] font-black text-white/40 uppercase tracking-[2px] mb-3 ml-1">Rentang
                            Waktu Transaksi</label>
                        <div class="relative group">
                            <i class="bi bi-calendar3 absolute left-5 top-1/2 -translate-y-1/2 text-primary text-lg"></i>
                            <input
                                class="selector w-full bg-white/10 border border-white/10 rounded-[1.5rem] py-5 pl-14 pr-6 text-white outline-none focus:ring-4 focus:ring-primary/20 focus:border-primary/50 transition-all font-bold placeholder:text-white/20 italic"
                                name="timestamp" placeholder="Filter by date range..." required>
                        </div>
                    </div>
                    <button type="submit"
                        class="bg-primary hover:bg-primary-dark text-white px-10 py-5 rounded-[1.5rem] font-black text-sm uppercase tracking-widest transition-all transform hover:scale-[1.05] active:scale-95 shadow-xl shadow-primary/20 flex items-center gap-3">
                        <i class="bi bi-printer text-lg"></i> Export to PDF
                    </button>
                </form>
            </div>
        </div>

        <!-- Premium Table Card -->
        <div class="bg-white rounded-[2.5rem] shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden"
            data-aos="fade-up" data-aos-delay="100">
            <div class="p-8 border-b border-gray-50 flex items-center justify-between bg-gray-50/20">
                <h3 class="text-lg font-black text-gray-800 tracking-tighter uppercase tracking-[1px]">Data Penjualan</h3>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest italic">Stable
                        History</span>
                </div>
            </div>

            <div class="overflow-x-auto p-4">
                <table class="table w-full border-separate border-spacing-y-3" id="dataTable">
                    <thead>
                        <tr class="bg-gray-50/50">
                            <th
                                class="px-6 py-4 text-[11px] font-black uppercase text-gray-400 text-center rounded-l-2xl w-24">
                                ID</th>
                            <th class="px-6 py-4 text-[11px] font-black uppercase text-gray-400">Penerima & Alamat</th>
                            <th class="px-6 py-4 text-[11px] font-black uppercase text-gray-400 text-center">Nominal</th>
                            <th class="px-6 py-4 text-[11px] font-black uppercase text-gray-400 text-center">Status</th>
                            <th
                                class="px-6 py-4 text-[11px] font-black uppercase tracking-widest text-center rounded-r-2xl w-32">
                                Details</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-0">
                        @foreach ($checkouts as $checkout)
                            <tr class="group transition-all duration-300">
                                <td
                                    class="px-6 py-7 text-center bg-white group-hover:bg-gray-50 rounded-l-2xl border-y border-l border-gray-100 transition-colors">
                                    <span
                                        class="text-sm font-black text-gray-300 group-hover:text-primary transition-colors italic">#{{ sprintf('%04d', $checkout->id) }}</span>
                                </td>
                                <td
                                    class="px-6 py-7 bg-white group-hover:bg-gray-50 border-y border-gray-100 transition-colors">
                                    <div class="flex items-center gap-5">
                                        <div
                                            class="w-14 h-14 rounded-2xl bg-primary/5 border border-primary/10 flex items-center justify-center text-primary font-black text-lg shadow-sm group-hover:scale-105 transition-transform duration-500">
                                            {{ substr($checkout->alamat->nama_penerima, 0, 1) }}
                                        </div>
                                        <div>
                                            <div
                                                class="text-base font-black text-gray-800 tracking-tight group-hover:text-primary-dark transition-colors">
                                                {{ $checkout->alamat->nama_penerima }}</div>
                                            <div
                                                class="text-[10px] font-bold text-gray-400 mt-1 max-w-[200px] truncate leading-relaxed">
                                                <i class="bi bi-geo-alt-fill text-gray-300"></i>
                                                {{ $checkout->alamat->alamat }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td
                                    class="px-6 py-7 bg-white group-hover:bg-gray-50 border-y border-gray-100 transition-colors text-center">
                                    <span class="text-sm font-black text-gray-900 leading-none">Rp
                                        {{ number_format($checkout->total) }}</span>
                                </td>
                                <td
                                    class="px-6 py-7 bg-white group-hover:bg-gray-50 border-y border-gray-100 transition-colors text-center">
                                    <span
                                        class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl bg-green-500 text-white text-[10px] font-black uppercase tracking-widest shadow-lg shadow-green-500/20 group-hover:scale-105 transition-all">
                                        <i class="bi bi-check-circle"></i> Selesai
                                    </span>
                                </td>
                                <td
                                    class="px-6 py-7 bg-white group-hover:bg-gray-50 rounded-r-2xl border-y border-r border-gray-100 text-center transition-colors">
                                    <a href="/pesanan/admin/{{ $checkout->id }}"
                                        class="w-12 h-12 bg-gray-50 text-gray-400 rounded-2xl flex items-center justify-center hover:bg-primary hover:text-white transition-all shadow-sm mx-auto">
                                        <i class="bi bi-box-arrow-up-right text-lg"></i>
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

@section('script')
    <script>
        $(document).ready(function() {
            $(".selector").flatpickr({
                enableTime: false,
                mode: "range",
                dateFormat: "Y-m-d",
            });
        });
    </script>
@endsection
