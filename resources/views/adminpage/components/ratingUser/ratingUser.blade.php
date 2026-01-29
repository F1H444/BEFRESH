@extends('adminpage.layouts.main')

@section('container')
    <div class="container-fluid px-6 py-8">
        <!-- Modern Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10">
            <div data-aos="fade-right">
                <h1 class="text-3xl font-black text-gray-900 tracking-tight">Rating <span class="text-primary">&
                        Reviews</span></h1>
                <p class="text-gray-500 mt-2 font-medium">Analisis kepuasan pelanggan melalui penilaian produk katalog.</p>
            </div>
            <div class="flex items-center gap-4" data-aos="fade-left">
                <a href="/cetak-rating"
                    class="group relative px-8 py-4 bg-primary text-white rounded-3xl font-bold shadow-lg shadow-green-200 overflow-hidden transition-all hover:scale-105 active:scale-95">
                    <div
                        class="absolute inset-0 bg-white/10 translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                    </div>
                    <span class="relative flex items-center gap-2">
                        <i class="bi bi-file-earmark-pdf-fill"></i>
                        Export Analytics (PDF)
                    </span>
                </a>
            </div>
        </div>

        @if (session('berhasil'))
            <div class="mb-8 animate-fade-in" data-aos="zoom-in">
                <div class="bg-primary text-white px-8 py-4 rounded-3xl shadow-lg flex items-center gap-4">
                    <i class="bi bi-star-fill text-xl"></i>
                    <span class="font-bold">{{ session('berhasil') }}</span>
                </div>
            </div>
        @endif

        <!-- Premium Table Card -->
        <div class="bg-white rounded-[2.5rem] shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden"
            data-aos="fade-up">
            <div class="p-8 border-b border-gray-50 flex items-center justify-between bg-gray-50/30">
                <h3 class="text-lg font-black text-gray-800">Product Performance</h3>
                <div class="bg-white px-4 py-2 rounded-2xl border border-gray-100 shadow-sm flex items-center gap-3">
                    <div class="flex items-center gap-1">
                        @for ($i = 0; $i < 5; $i++)
                            <i class="bi bi-star-fill text-yellow-400 text-xs"></i>
                        @endfor
                    </div>
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Customer
                        Satisfaction</span>
                </div>
            </div>

            <div class="overflow-x-auto p-4">
                <table class="table w-full border-separate border-spacing-y-3" id="dataTable">
                    <thead>
                        <tr>
                            <th
                                class="px-6 py-4 text-[11px] font-black uppercase tracking-widest text-gray-400 text-center rounded-l-2xl bg-gray-50/50 w-20">
                                No</th>
                            <th
                                class="px-6 py-4 text-[11px] font-black uppercase tracking-widest text-gray-400 bg-gray-50/50">
                                Product Catalogue</th>
                            <th
                                class="px-6 py-4 text-[11px] font-black uppercase tracking-widest text-gray-400 text-center bg-gray-50/50">
                                Engagement</th>
                            <th
                                class="px-6 py-4 text-[11px] font-black uppercase tracking-widest text-gray-400 text-center rounded-r-2xl bg-gray-50/50">
                                Quality Score</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($produks as $i => $produk)
                            <tr class="group transition-all duration-300">
                                <td
                                    class="px-6 py-7 text-center bg-white group-hover:bg-gray-50 rounded-l-2xl border-y border-l border-gray-50 transition-colors">
                                    <span
                                        class="text-2xl font-black text-gray-100 group-hover:text-primary transition-colors duration-500">
                                        {{ sprintf('%02d', $i + 1) }}
                                    </span>
                                </td>
                                <td
                                    class="px-6 py-7 bg-white group-hover:bg-gray-50 border-y border-gray-50 transition-colors">
                                    <div class="flex items-center gap-5">
                                        <div
                                            class="w-20 h-20 rounded-[2rem] bg-gray-50 p-1 border border-gray-100 overflow-hidden shadow-sm group-hover:scale-110 group-hover:rotate-3 transition-all duration-500">
                                            @if ($produk->foto)
                                                <img src="{{ asset('storage/' . $produk->foto) }}"
                                                    class="w-full h-full object-cover rounded-[1.8rem]">
                                            @else
                                                <div
                                                    class="w-full h-full flex items-center justify-center bg-white text-gray-200">
                                                    <i class="bi bi-image" style="font-size: 30px;"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <div
                                                class="text-lg font-black text-gray-800 tracking-tight group-hover:text-primary transition-colors">
                                                {{ $produk->nama }}</div>
                                            <div class="flex items-center gap-2 mt-1">
                                                <span
                                                    class="px-2 py-0.5 rounded-lg bg-green-50 text-[10px] font-black text-primary uppercase tracking-tighter">Premium
                                                    Item</span>
                                                <span
                                                    class="text-[10px] font-medium text-gray-400 italic">SKU-{{ $produk->id }}{{ rand(100, 999) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td
                                    class="px-6 py-7 bg-white group-hover:bg-gray-50 border-y border-gray-50 transition-colors text-center">
                                    <div
                                        class="inline-flex flex-col items-center gap-1 bg-gray-50 px-5 py-3 rounded-3xl border border-gray-100 group-hover:bg-white transition-colors">
                                        <div class="text-xl font-black text-gray-800 tracking-tighter">{{ $produk->user }}
                                        </div>
                                        <div class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Reviewers
                                        </div>
                                    </div>
                                </td>
                                <td
                                    class="px-6 py-7 bg-white group-hover:bg-gray-50 rounded-r-2xl border-y border-r border-gray-50 text-center transition-colors">
                                    <div class="flex flex-col items-center gap-2">
                                        <div
                                            class="flex items-center gap-1.5 p-2 bg-yellow-50/50 rounded-2xl border border-yellow-100/50">
                                            @php
                                                $fullStars = floor($produk->rating);
                                                $hasHalfStar = $produk->rating - $fullStars >= 0.5;
                                            @endphp
                                            @for ($j = 1; $j <= 5; $j++)
                                                @if ($j <= $fullStars)
                                                    <i class="bi bi-star-fill text-[#ffc107] text-lg"></i>
                                                @elseif($j == $fullStars + 1 && $hasHalfStar)
                                                    <i class="bi bi-star-half text-[#ffc107] text-lg"></i>
                                                @else
                                                    <i class="bi bi-star text-gray-200 text-lg"></i>
                                                @endif
                                            @endfor
                                        </div>
                                        <div class="flex items-center gap-1.5">
                                            <span
                                                class="text-2xl font-black text-gray-900 leading-none tracking-tighter">{{ number_format($produk->rating, 1) }}</span>
                                            <span class="text-xs font-bold text-gray-400 uppercase italic">score</span>
                                        </div>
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
        /* DataTable Override for Premium Feel */
        .dataTables_wrapper {
            padding: 0 !important;
        }

        .dataTables_length,
        .dataTables_filter {
            padding: 1.5rem 2rem !important;
            background: rgba(249, 250, 251, 0.5);
            margin: 0 !important;
            border-bottom: 1px solid #f3f4f6;
        }

        .dataTables_filter input {
            background: #ffffff !important;
            border: 1px solid #e5e7eb !important;
            border-radius: 1rem !important;
            padding: 0.6rem 1.2rem !important;
            font-size: 0.875rem !important;
            width: 250px !important;
            transition: all 0.3s !important;
        }

        .dataTables_filter input:focus {
            border-color: #00a868 !important;
            box-shadow: 0 0 0 4px rgba(0, 168, 104, 0.1) !important;
            outline: none !important;
        }

        .dataTables_info,
        .dataTables_paginate {
            padding: 1.5rem 2rem !important;
            border-top: 1px solid #f3f4f6;
        }

        .paginate_button {
            border-radius: 0.75rem !important;
            padding: 0.5rem 1rem !important;
            margin: 0 0.25rem !important;
            border: 1px solid #f3f4f6 !important;
            background: #ffffff !important;
            transition: all 0.2s !important;
        }

        .paginate_button.current {
            background: #00a868 !important;
            color: #ffffff !important;
            border-color: #00a868 !important;
        }

        /* Premium Table Spacing */
        .table {
            border-collapse: separate !important;
            border-spacing: 0 12px !important;
        }

        .table thead th {
            border: none !important;
        }
    </style>
@endsection
