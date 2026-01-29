@extends('adminpage.layouts.main')

@section('container')
    <div class="container-fluid px-6 py-8">
        <!-- Modern Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10">
            <div data-aos="fade-right">
                <h1 class="text-3xl font-black text-gray-900 tracking-tight">Manajemen <span
                        class="text-primary">Pengguna</span></h1>
                <p class="text-gray-500 mt-2 font-medium">Lihat dan kelola seluruh daftar pelanggan terdaftar di platform
                    Anda.</p>
            </div>
            <div class="flex items-center gap-4" data-aos="fade-left">
                <div class="bg-white px-6 py-4 rounded-3xl shadow-sm border border-gray-100 flex items-center gap-4">
                    <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600">
                        <i class="bi bi-people-fill text-xl"></i>
                    </div>
                    <div>
                        <div class="text-2xl font-black text-gray-900">{{ $users->count() }}</div>
                        <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">User Aktif</div>
                    </div>
                </div>
            </div>
        </div>

        @if (session('berhasil'))
            <div class="mb-8 animate-fade-in" data-aos="zoom-in">
                <div class="bg-primary text-white px-8 py-4 rounded-3xl shadow-lg shadow-green-200 flex items-center gap-4">
                    <i class="bi bi-patch-check-fill text-xl"></i>
                    <span class="font-bold">{{ session('berhasil') }}</span>
                </div>
            </div>
        @endif

        <!-- Premium Table Card -->
        <div class="bg-white rounded-[2.5rem] shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden"
            data-aos="fade-up">
            <div class="p-8 border-b border-gray-50 flex items-center justify-between bg-gray-50/30">
                <h3 class="text-lg font-black text-gray-800">Database Pelanggan</h3>
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></span>
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Real-time System</span>
                </div>
            </div>

            <div class="overflow-x-auto p-4">
                <table class="table w-full border-separate border-spacing-y-3" id="dataTable">
                    <thead>
                        <tr>
                            <th
                                class="px-6 py-4 text-[11px] font-black uppercase tracking-widest text-gray-400 text-center rounded-l-2xl bg-gray-50/50">
                                Rank</th>
                            <th
                                class="px-6 py-4 text-[11px] font-black uppercase tracking-widest text-gray-400 bg-gray-50/50">
                                Personal Details</th>
                            <th
                                class="px-6 py-4 text-[11px] font-black uppercase tracking-widest text-gray-400 bg-gray-50/50 text-center">
                                Contact Hub</th>
                            <th
                                class="px-6 py-4 text-[11px] font-black uppercase tracking-widest text-gray-400 text-center rounded-r-2xl bg-gray-50/50">
                                Account Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $i => $user)
                            <tr class="group transition-all duration-300">
                                <td
                                    class="px-6 py-5 text-center bg-white group-hover:bg-gray-50 rounded-l-2xl border-y border-l border-gray-50 transition-colors">
                                    <div class="flex flex-col items-center">
                                        <span
                                            class="text-xs font-black text-gray-300 group-hover:text-primary transition-colors italic">#{{ $i + 1 }}</span>
                                        <div
                                            class="w-1 h-4 bg-gray-50 rounded-full mt-1 group-hover:bg-green-100 transition-colors">
                                        </div>
                                    </div>
                                </td>
                                <td
                                    class="px-6 py-5 bg-white group-hover:bg-gray-50 border-y border-gray-50 transition-colors">
                                    <div class="flex items-center gap-4">
                                        <div class="relative">
                                            <div
                                                class="w-14 h-14 rounded-2xl bg-gradient-to-br from-gray-50 to-gray-100 p-0.5 border border-white shadow-sm overflow-hidden group-hover:scale-105 transition-transform duration-500">
                                                @if ($user->foto != null)
                                                    <img class="w-full h-full object-cover rounded-[14px]"
                                                        src="{{ asset('storage/' . $user->foto) }}">
                                                @else
                                                    <div
                                                        class="w-full h-full flex items-center justify-center bg-green-50 text-primary font-black text-xl">
                                                        {{ substr($user->name, 0, 1) }}
                                                    </div>
                                                @endif
                                            </div>
                                            <div
                                                class="absolute -bottom-1 -right-1 w-5 h-5 bg-white rounded-full flex items-center justify-center shadow-sm">
                                                <div class="w-3 h-3 bg-green-500 rounded-full border-2 border-white"></div>
                                            </div>
                                        </div>
                                        <div>
                                            <div
                                                class="text-base font-black text-gray-800 leading-tight group-hover:text-primary transition-colors tracking-tight">
                                                {{ $user->name }}</div>
                                            <div class="flex items-center gap-2 mt-1">
                                                <span
                                                    class="px-2 py-0.5 rounded-lg bg-gray-100 text-[10px] font-black text-gray-400 uppercase tracking-tighter">Member</span>
                                                <span class="text-[10px] text-gray-300 font-bold italic">Registered
                                                    2024</span>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td
                                    class="px-6 py-5 bg-white group-hover:bg-gray-50 border-y border-gray-50 transition-colors text-center">
                                    <div class="inline-flex flex-col items-start gap-1">
                                        <div class="flex items-center gap-2 text-xs font-bold text-gray-600">
                                            <div
                                                class="w-6 h-6 rounded-lg bg-gray-100 flex items-center justify-center text-primary group-hover:bg-white transition-colors">
                                                <i class="bi bi-envelope"></i>
                                            </div>
                                            <span class="font-mono text-[11px]">{{ $user->email }}</span>
                                        </div>
                                        <div class="flex items-center gap-2 text-xs font-bold text-gray-600">
                                            <div
                                                class="w-6 h-6 rounded-lg bg-gray-100 flex items-center justify-center text-primary group-hover:bg-white transition-colors">
                                                <i class="bi bi-phone"></i>
                                            </div>
                                            <span>{{ $user->no_telp ?? 'Not Provided' }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td
                                    class="px-6 py-5 bg-white group-hover:bg-gray-50 rounded-r-2xl border-y border-r border-gray-50 text-center transition-colors">
                                    <span
                                        class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl bg-green-50 text-primary text-[10px] font-black uppercase tracking-widest border border-green-100 shadow-sm group-hover:bg-primary group-hover:text-white group-hover:border-primary transition-all duration-300">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Verified
                                    </span>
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
