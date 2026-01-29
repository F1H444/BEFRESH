@extends('adminpage.layouts.main')
@section('container')
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6" data-aos="fade-down">
            <div>
                <h1 class="text-3xl font-black text-dark mb-2 uppercase tracking-tighter">Manajemen <span
                        class="text-primary italic">Produk</span></h1>
                <p class="text-gray-500 font-medium italic">Kelola persediaan barang dan harga produk Anda.</p>
            </div>
            <a href="/data-produk/create" class="btn-primary-modern flex items-center gap-2 px-6 py-4">
                <i data-lucide="plus-circle" class="w-5 h-5"></i>
                Tambah Produk Baru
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
                                <th class="py-4 px-6 text-[11px] font-black text-primary uppercase tracking-widest">Info
                                    Produk</th>
                                <th class="py-4 px-6 text-[11px] font-black text-primary uppercase tracking-widest">Kategori
                                </th>
                                <th class="py-4 px-6 text-[11px] font-black text-primary uppercase tracking-widest">Harga
                                    Satuan</th>
                                <th
                                    class="py-4 px-6 text-[11px] font-black text-primary uppercase tracking-widest text-center">
                                    Stok</th>
                                <th
                                    class="py-4 px-6 text-[11px] font-black text-primary uppercase tracking-widest text-right rounded-r-2xl">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($produks as $i => $produk)
                                <tr class="group hover:bg-gray-50 transition-all duration-300">
                                    <td
                                        class="py-4 px-6 font-bold text-gray-400 italic rounded-l-2xl align-middle border-y border-l border-transparent group-hover:border-gray-100">
                                        #{{ $i + 1 }}</td>
                                    <td
                                        class="py-4 px-6 align-middle border-y border-transparent group-hover:border-gray-100">
                                        <div class="flex items-center gap-4">
                                            <div
                                                class="w-14 h-14 rounded-2xl bg-gray-50 overflow-hidden border border-gray-100 shadow-sm group-hover:shadow-md transition-all">
                                                <img src="{{ asset('storage/' . $produk->foto) }}"
                                                    class="w-full h-full object-cover transform hover:scale-110 transition-transform duration-500">
                                            </div>
                                            <div>
                                                <h4
                                                    class="font-black text-dark text-sm uppercase tracking-tight mb-1 group-hover:text-primary transition-colors">
                                                    {{ $produk->nama }}</h4>
                                                <span
                                                    class="inline-block px-2 py-0.5 rounded bg-gray-100 text-[10px] font-mono font-bold text-gray-500 border border-gray-200">ID:
                                                    {{ substr($produk->id, 0, 8) }}..</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td
                                        class="py-4 px-6 align-middle border-y border-transparent group-hover:border-gray-100">
                                        <div class="flex items-center gap-2">
                                            <span class="w-2 h-2 rounded-full bg-primary/20"></span>
                                            <span
                                                class="text-xs font-bold text-gray-600 uppercase tracking-wider">{{ $produk->kategori->nama }}</span>
                                        </div>
                                    </td>
                                    <td
                                        class="py-4 px-6 align-middle border-y border-transparent group-hover:border-gray-100">
                                        <span class="text-sm font-black text-dark">Rp
                                            {{ number_format($produk->harga) }}</span>
                                    </td>
                                    <td
                                        class="py-4 px-6 text-center align-middle border-y border-transparent group-hover:border-gray-100">
                                        @if ($produk->stock <= 5)
                                            <div class="inline-flex flex-col items-center">
                                                <span
                                                    class="px-3 py-1 bg-red-50 text-red-500 rounded-full text-xs font-black border border-red-100">{{ $produk->stock }}
                                                    unit</span>
                                                <span
                                                    class="text-[9px] font-extrabold text-red-400 mt-1 uppercase tracking-tight animate-pulse">Running
                                                    Low!</span>
                                            </div>
                                        @else
                                            <span
                                                class="px-3 py-1 bg-green-50 text-green-600 rounded-full text-xs font-black border border-green-100">{{ $produk->stock }}
                                                unit</span>
                                        @endif
                                    </td>
                                    <td
                                        class="py-4 px-6 align-middle rounded-r-2xl border-y border-r border-transparent group-hover:border-gray-100">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="/data-produk/{{ $produk->id }}/edit"
                                                class="w-8 h-8 flex items-center justify-center bg-white border border-gray-200 text-gray-600 rounded-lg hover:bg-primary hover:border-primary hover:text-white transition-all shadow-sm group/btn"
                                                data-toggle="tooltip" title="Edit Data">
                                                <i data-lucide="edit-3" class="w-4 h-4"></i>
                                            </a>
                                            <form action="/data-produk/{{ $produk->id }}" method="post" class="m-0">
                                                @method('delete')
                                                @csrf
                                                <button type="button"
                                                    onclick="if(confirm('Hapus produk ini?')) this.form.submit()"
                                                    class="w-8 h-8 flex items-center justify-center bg-white border border-gray-200 text-gray-600 rounded-lg hover:bg-red-500 hover:border-red-500 hover:text-white transition-all shadow-sm"
                                                    data-toggle="tooltip" title="Hapus Produk">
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
