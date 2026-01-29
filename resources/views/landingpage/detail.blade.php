@extends('landingpage.layouts.main')
@section('container')
    <!-- Header Section -->
    <section class="bg-gray-50 py-12">
        <div class="container mx-auto px-4">
            <div data-aos="fade-down">
                <div class="flex items-center gap-2 text-sm font-bold text-gray-400 mb-4">
                    <a href="/" class="hover:text-primary transition-colors">Beranda</a>
                    <i data-lucide="chevron-right" class="w-4 h-4 text-gray-300"></i>
                    <a href="/shop" class="hover:text-primary transition-colors">Belanja</a>
                    <i data-lucide="chevron-right" class="w-4 h-4 text-gray-300"></i>
                    <span class="text-primary">{{ $produk->nama }}</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Product Details Section -->
    <section class="py-16">
        <div class="container mx-auto px-4">
            <!-- Notifications -->
            @if (session('success'))
                <div class="mb-8 p-4 bg-green-50 border border-green-100 rounded-2xl flex items-center gap-3 text-green-600"
                    data-aos="fade-up">
                    <i data-lucide="check-circle" class="w-5 h-5"></i>
                    <span class="text-sm font-bold">{{ session('success') }}</span>
                </div>
            @endif
            @if (session('error'))
                <div class="mb-8 p-4 bg-red-50 border border-red-100 rounded-2xl flex items-center gap-3 text-red-600"
                    data-aos="fade-up">
                    <i data-lucide="alert-circle" class="w-5 h-5"></i>
                    <span class="text-sm font-bold">{{ session('error') }}</span>
                </div>
            @endif

            <div class="flex flex-wrap -mx-4 items-center">
                <!-- Product Image -->
                <div class="w-full lg:w-1/2 px-4 mb-12 lg:mb-0" data-aos="fade-right">
                    <div class="relative group">
                        <div
                            class="absolute -inset-4 bg-primary/5 rounded-[3rem] blur-2xl opacity-50 group-hover:opacity-100 transition-opacity">
                        </div>
                        <div class="relative bg-white rounded-[3rem] p-8 shadow-xl border border-gray-100">
                            <img src="{{ asset('storage/' . $produk->foto) }}"
                                class="w-full h-auto object-contain rounded-2xl" alt="{{ $produk->nama }}">
                        </div>
                        <div class="absolute top-8 left-8">
                            <span
                                class="bg-primary text-white px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest shadow-lg">
                                {{ $produk->kategori->nama }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Product Info -->
                <div class="w-full lg:w-1/2 px-4" data-aos="fade-left">
                    <div class="lg:pl-12">
                        <div class="flex items-center gap-2 mb-4">
                            <div class="flex text-yellow-500">
                                @for ($i = 0; $i < 5; $i++)
                                    <i data-lucide="star"
                                        class="w-5 h-5 {{ $i < ($produk->rating ?: 4) ? 'fill-current' : 'text-gray-200' }}"></i>
                                @endfor
                            </div>
                            <span
                                class="text-sm font-black text-dark ml-2">{{ $produk->rating == 0 ? '0' : $produk->rating }}
                                / 5</span>
                            <span class="text-gray-400 font-bold text-xs uppercase tracking-widest ml-4">Verified
                                Product</span>
                        </div>

                        <h1 class="text-4xl lg:text-5xl font-black text-dark mb-6 leading-tight uppercase tracking-tight">
                            {{ $produk->nama }}
                        </h1>

                        <div class="mb-8">
                            <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Harga Satuan</p>
                            <h2 class="text-4xl font-black text-primary">Rp {{ number_format($produk->harga) }}</h2>
                        </div>

                        <div class="mb-10 p-6 bg-gray-50 rounded-3xl border border-gray-100">
                            <p class="text-gray-600 leading-relaxed font-medium">
                                {{ $produk->deskripsi }}
                            </p>
                        </div>

                        <div class="grid grid-cols-2 gap-8 mb-10">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-primary shadow-sm">
                                    <i data-lucide="package" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <p class="text-[10px] font-black text-gray-400 uppercase">Stok Tersedia</p>
                                    <p class="font-black text-dark">{{ $produk->stock }} Unit</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-primary shadow-sm">
                                    <i data-lucide="calendar" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <p class="text-[10px] font-black text-gray-400 uppercase">Exp. Date</p>
                                    <p class="font-black text-dark">
                                        {{ \Carbon\Carbon::parse($produk->tanggal)->format('d M Y') }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="pt-8 border-t border-gray-100">
                            <form action="/cart/{{ $produk->id }}" method="post" autocomplete="off" class="space-y-6">
                                @csrf
                                <input type="hidden" name="type" value="single">
                                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
                                    <div class="flex items-center bg-gray-100 rounded-2xl p-2 sm:w-40 h-16">
                                        <button type="button" onclick="this.parentNode.querySelector('input').stepDown()"
                                            class="w-12 h-full flex items-center justify-center text-gray-400 hover:text-dark transition-colors">
                                            <i data-lucide="minus" class="w-5 h-5"></i>
                                        </button>
                                        <input type="number" min="1" max="{{ $produk->stock }}" name="kuantitas"
                                            value="1"
                                            class="w-full bg-transparent text-center font-black text-xl text-dark outline-none">
                                        <button type="button" onclick="this.parentNode.querySelector('input').stepUp()"
                                            class="w-12 h-full flex items-center justify-center text-gray-400 hover:text-dark transition-colors">
                                            <i data-lucide="plus" class="w-5 h-5"></i>
                                        </button>
                                    </div>
                                    <button type="submit"
                                        class="btn-primary-modern flex-1 !h-16 flex items-center justify-center gap-3 text-lg group">
                                        Masukkan Keranjang <i data-lucide="shopping-cart"
                                            class="w-6 h-6 group-hover:scale-110 transition-transform"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
