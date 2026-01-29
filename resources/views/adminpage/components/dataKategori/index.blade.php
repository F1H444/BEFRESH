@extends('adminpage.layouts.main')
@section('container')
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6" data-aos="fade-down">
            <div>
                <h1 class="text-3xl font-black text-dark mb-2 uppercase tracking-tighter">Manajemen <span
                        class="text-primary italic">Kategori</span></h1>
                <p class="text-gray-500 font-medium italic">Atur kategori produk untuk mempermudah pencarian bagi pelanggan.
                </p>
            </div>
            <a href="/data-kategori/create" class="btn-primary-modern flex items-center gap-2 px-6 py-4">
                <i data-lucide="plus-circle" class="w-5 h-5"></i>
                Tambah Kategori
            </a>
        </div>

        @if (session('berhasil'))
            <div class="p-4 bg-green-50 border border-green-100 rounded-2xl flex items-center gap-3 text-green-600 shadow-sm"
                data-aos="fade-up">
                <i data-lucide="check-circle" class="w-5 h-5"></i>
                <span class="text-sm font-bold">{{ session('berhasil') }}</span>
            </div>
        @endif

        <!-- Table Card -->
        <div class="bg-white rounded-[2rem] shadow-lg border border-gray-100 overflow-hidden" data-aos="fade-up"
            data-aos-delay="100">
            <div class="p-8">
                <div class="table-responsive">
                    <table class="w-full" id="dataTable" style="border-collapse: separate; border-spacing: 0 10px;">
                        <thead>
                            <tr class="bg-primary/5 text-left">
                                <th
                                    class="py-4 px-6 text-[11px] font-black text-primary uppercase tracking-widest rounded-l-2xl">
                                    No</th>
                                <th class="py-4 px-6 text-[11px] font-black text-primary uppercase tracking-widest">Detail
                                    Kategori</th>
                                <th class="py-4 px-6 text-[11px] font-black text-primary uppercase tracking-widest">
                                    Statistik Produk</th>
                                <th
                                    class="py-4 px-6 text-[11px] font-black text-primary uppercase tracking-widest text-right rounded-r-2xl">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($kategoris as $i => $kategori)
                                <tr class="group hover:bg-gray-50 transition-all duration-300">
                                    <td
                                        class="py-4 px-6 font-bold text-gray-400 italic rounded-l-2xl align-middle border-y border-l border-transparent group-hover:border-gray-100">
                                        #{{ $i + 1 }}</td>
                                    <td
                                        class="py-4 px-6 align-middle border-y border-transparent group-hover:border-gray-100">
                                        <div class="flex items-center gap-4">
                                            <div
                                                class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center text-primary text-xl font-black group-hover:bg-primary group-hover:text-white transition-all shadow-sm">
                                                {{ substr($kategori->nama, 0, 1) }}
                                            </div>
                                            <div>
                                                <h4
                                                    class="font-black text-dark text-sm uppercase tracking-tight mb-1 group-hover:text-primary transition-colors">
                                                    {{ $kategori->nama }}</h4>
                                                <span class="text-[10px] font-bold text-gray-400">Total:
                                                    {{ count($kategori->produks ?? []) }} Item</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td
                                        class="py-4 px-6 align-middle border-y border-transparent group-hover:border-gray-100">
                                        <div class="w-full bg-gray-100 rounded-full h-2.5 max-w-[150px]">
                                            <div class="bg-primary h-2.5 rounded-full"
                                                style="width: {{ min(count($kategori->produks ?? []) * 10, 100) }}%"></div>
                                        </div>
                                        <span class="text-[10px] font-bold text-gray-400 mt-1 block">
                                            {{ count($kategori->produks ?? []) }} Produk Terdaftar
                                        </span>
                                    </td>
                                    <td
                                        class="py-4 px-6 align-middle rounded-r-2xl border-y border-r border-transparent group-hover:border-gray-100">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="/data-kategori/list/{{ $kategori->id }}"
                                                class="w-8 h-8 flex items-center justify-center bg-white border border-gray-200 text-gray-600 rounded-lg hover:bg-yellow-500 hover:border-yellow-500 hover:text-white transition-all shadow-sm group/btn"
                                                data-toggle="tooltip" title="Lihat Produk">
                                                <i data-lucide="layout-grid" class="w-4 h-4"></i>
                                            </a>
                                            <a href="/data-kategori/{{ $kategori->id }}/edit"
                                                class="w-8 h-8 flex items-center justify-center bg-white border border-gray-200 text-gray-600 rounded-lg hover:bg-primary hover:border-primary hover:text-white transition-all shadow-sm group/btn"
                                                data-toggle="tooltip" title="Edit Kategori">
                                                <i data-lucide="edit-3" class="w-4 h-4"></i>
                                            </a>
                                            <form action="/data-kategori/{{ $kategori->id }}" method="post"
                                                class="m-0 inline">
                                                @method('delete')
                                                @csrf
                                                <button type="button"
                                                    onclick="if(confirm('Hapus kategori ini? Semua produk di kategori ini akan kehilangan kategorinya.')) this.form.submit()"
                                                    class="w-8 h-8 flex items-center justify-center bg-white border border-gray-200 text-gray-600 rounded-lg hover:bg-red-500 hover:border-red-500 hover:text-white transition-all shadow-sm"
                                                    data-toggle="tooltip" title="Hapus Kategori">
                                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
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
    </div>
@endsection
