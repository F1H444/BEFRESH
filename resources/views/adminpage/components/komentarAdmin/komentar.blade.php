@extends('adminpage.layouts.main')

@section('container')
    <div class="container-fluid px-6 py-8">
        <!-- Modern Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10">
            <div data-aos="fade-right">
                <h1 class="text-3xl font-black text-gray-900 tracking-tight">Komentar <span
                        class="text-primary">Pelanggan</span></h1>
                <p class="text-gray-500 mt-2 font-medium">Pantau dan kelola suara pelanggan Anda untuk pelayanan yang lebih
                    baik.</p>
            </div>
            <div class="flex items-center gap-4" data-aos="fade-left">
                <div class="bg-white px-6 py-4 rounded-3xl shadow-sm border border-gray-100 flex items-center gap-4">
                    <div class="w-12 h-12 bg-green-100 rounded-2xl flex items-center justify-center text-primary">
                        <i class="bi bi-chat-dots-fill text-xl"></i>
                    </div>
                    <div>
                        <div class="text-2xl font-black text-gray-900">{{ $komentars->count() }}</div>
                        <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Total Komentar</div>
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
            <div class="p-8 border-b border-gray-50 flex items-center justify-between bg-gray-50/30">
                <h3 class="text-lg font-black text-gray-800">Daftar Feedback</h3>
                <div
                    class="text-xs font-bold text-primary bg-green-50 px-4 py-2 rounded-full border border-green-100 italic">
                    Live Data Updates
                </div>
            </div>

            <div class="overflow-x-auto p-4">
                <table class="table w-full border-separate border-spacing-y-3" id="dataTable">
                    <thead>
                        <tr>
                            <th
                                class="px-6 py-4 text-[11px] font-black uppercase tracking-widest text-gray-400 text-center rounded-l-2xl bg-gray-50/50">
                                #</th>
                            <th
                                class="px-6 py-4 text-[11px] font-black uppercase tracking-widest text-gray-400 bg-gray-50/50">
                                Identity</th>
                            <th
                                class="px-6 py-4 text-[11px] font-black uppercase tracking-widest text-gray-400 bg-gray-50/50">
                                Customer Opinion</th>
                            <th
                                class="px-6 py-4 text-[11px] font-black uppercase tracking-widest text-gray-400 text-center rounded-r-2xl bg-gray-50/50">
                                Interaction</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($komentars as $i => $komentar)
                            <tr class="group transition-all duration-300">
                                <td
                                    class="px-6 py-5 text-center bg-white group-hover:bg-gray-50 rounded-l-2xl border-y border-l border-gray-50 transition-colors">
                                    <span
                                        class="text-sm font-black text-gray-300 group-hover:text-primary italic transition-colors">
                                        {{ sprintf('%02d', $i + 1) }}
                                    </span>
                                </td>
                                <td
                                    class="px-6 py-5 bg-white group-hover:bg-gray-50 border-y border-gray-50 transition-colors">
                                    <div class="flex items-center gap-4">
                                        <div class="relative">
                                            <div
                                                class="w-12 h-12 rounded-2xl bg-gradient-to-br from-green-50 to-green-100 p-0.5 shadow-sm border border-white">
                                                @if ($komentar->user->foto)
                                                    <img src="{{ asset('storage/' . $komentar->user->foto) }}"
                                                        class="w-full h-full object-cover rounded-[14px]">
                                                @else
                                                    <div
                                                        class="w-full h-full flex items-center justify-center text-primary font-black text-lg">
                                                        {{ substr($komentar->user->name, 0, 1) }}
                                                    </div>
                                                @endif
                                            </div>
                                            <div
                                                class="absolute -top-1 -right-1 w-4 h-4 bg-primary border-2 border-white rounded-full">
                                            </div>
                                        </div>
                                        <div>
                                            <div class="text-sm font-black text-gray-800 leading-none mb-1">
                                                {{ $komentar->user->name }}</div>
                                            <div class="text-[10px] font-bold text-gray-400 uppercase tracking-tighter">
                                                {{ $komentar->user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td
                                    class="px-6 py-5 bg-white group-hover:bg-gray-50 border-y border-gray-50 transition-colors">
                                    <div class="relative">
                                        <i
                                            class="bi bi-quote absolute -top-2 -left-3 text-2xl text-green-100 opacity-50"></i>
                                        <p
                                            class="text-sm text-gray-600 font-medium leading-relaxed pl-4 italic border-l-2 border-green-200">
                                            {{ $komentar->komentar }}
                                        </p>
                                    </div>
                                </td>
                                <td
                                    class="px-6 py-5 bg-white group-hover:bg-gray-50 rounded-r-2xl border-y border-r border-gray-50 text-center transition-colors">
                                    <button
                                        class="w-10 h-10 rounded-xl bg-gray-50 text-gray-400 hover:bg-primary hover:text-white transition-all transform hover:scale-110 active:scale-95 shadow-sm">
                                        <i class="bi bi-eye"></i>
                                    </button>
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

        .paginate_button:hover:not(.current) {
            background: #f0fdf4 !important;
            color: #00a868 !important;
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
