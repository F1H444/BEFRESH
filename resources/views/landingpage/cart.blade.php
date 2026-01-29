@extends('landingpage.layouts.main')
@section('container')
    <!-- Header Section -->
    <section class="bg-gray-50 py-12">
        <div class="container mx-auto px-4">
            <div data-aos="fade-down">
                <h1 class="text-3xl font-black text-dark mb-2">Keranjang <span class="text-primary italic">Belanja</span></h1>
                <div class="flex items-center gap-2 text-sm font-bold text-gray-400">
                    <a href="/" class="hover:text-primary transition-colors">Beranda</a>
                    <i data-lucide="chevron-right" class="w-4 h-4 text-gray-300"></i>
                    <span class="text-primary">Keranjang</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Shopping Cart Section -->
    <section class="py-16">
        <div class="container mx-auto px-4">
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

            @if (count($keranjangs) > 0)
                <div class="flex flex-wrap -mx-4">
                    <!-- Cart Items Table -->
                    <div class="w-full lg:w-2/3 px-4 mb-8 lg:mb-0">
                        <div class="bg-white rounded-[2rem] border border-gray-100 shadow-sm overflow-hidden"
                            data-aos="fade-right">
                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse">
                                    <thead>
                                        <tr class="bg-gray-50/50 border-b border-gray-100">
                                            <th
                                                class="px-8 py-6 text-[10px] font-black text-gray-400 uppercase tracking-widest">
                                                Produk</th>
                                            <th
                                                class="px-8 py-6 text-[10px] font-black text-gray-400 uppercase tracking-widest text-center">
                                                Kuantitas</th>
                                            <th
                                                class="px-8 py-6 text-[10px] font-black text-gray-400 uppercase tracking-widest text-right">
                                                Subtotal</th>
                                            <th class="px-8 py-6"></th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-50">
                                        @foreach ($keranjangs as $keranjang)
                                            <tr class="group hover:bg-gray-50/30 transition-colors">
                                                <td class="px-8 py-6">
                                                    <div class="flex items-center gap-6">
                                                        <div
                                                            class="w-20 h-20 bg-gray-100 rounded-2xl overflow-hidden shadow-sm shrink-0">
                                                            <img src="{{ asset('storage/' . $keranjang->produk->foto) }}"
                                                                class="w-full h-full object-cover">
                                                        </div>
                                                        <div>
                                                            <h6
                                                                class="font-black text-dark text-lg uppercase tracking-tight">
                                                                {{ $keranjang->produk->nama }}</h6>
                                                            <p class="text-primary font-bold">Rp
                                                                {{ number_format($keranjang->produk->harga) }}</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="px-8 py-6">
                                                    <div class="flex flex-col items-center gap-2">
                                                        <div class="flex items-center bg-gray-100 rounded-xl p-1">
                                                            <input type="number" min="1"
                                                                max="{{ $keranjang->produk->stock }}" name="kuantitas"
                                                                class="kuantitas w-16 bg-transparent text-center font-black text-dark focus:outline-none"
                                                                data-id="{{ $keranjang->id }}"
                                                                value="{{ $keranjang->kuantitas }}">
                                                        </div>
                                                        <span class="text-[10px] font-bold text-gray-400 uppercase">Stok:
                                                            {{ $keranjang->produk->stock }}</span>
                                                    </div>
                                                </td>
                                                <td class="px-8 py-6 text-right">
                                                    <span class="font-black text-dark text-lg">Rp
                                                        {{ number_format($keranjang->subtotal) }}</span>
                                                </td>
                                                <td class="px-8 py-6 text-right">
                                                    <form action="/cart/hapus/{{ $keranjang->id }}" method="post"
                                                        class="m-0">
                                                        @csrf
                                                        @method('delete')
                                                        <button type="submit"
                                                            class="p-2 text-gray-300 hover:text-red-500 hover:bg-red-50 rounded-xl transition-all">
                                                            <i data-lucide="trash-2" class="w-5 h-5"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Cart Summary -->
                    <div class="w-full lg:w-1/3 px-4">
                        <div class="bg-dark rounded-[2rem] p-8 text-white shadow-2xl sticky top-24" data-aos="fade-left">
                            <h5 class="text-xl font-black mb-8 flex items-center gap-3">
                                <i data-lucide="receipt" class="w-6 h-6 text-primary"></i> Ringkasan Belanja
                            </h5>
                            <div class="space-y-4 mb-8">
                                <div class="flex justify-between items-center text-gray-400">
                                    <span class="font-bold">Total Item</span>
                                    <span class="text-white font-black">{{ count($keranjangs) }} Produk</span>
                                </div>
                                <div class="h-px bg-white/10"></div>
                                <div class="flex justify-between items-center">
                                    <span class="text-lg font-bold">Total Harga</span>
                                    <span class="text-2xl font-black text-primary">Rp {{ number_format($total) }}</span>
                                </div>
                            </div>

                            <a href="/checkout"
                                class="btn-primary-modern !w-full !flex items-center justify-center gap-2 py-4">
                                Lanjut ke Checkout <i data-lucide="arrow-right" class="w-5 h-5"></i>
                            </a>

                            <div class="mt-8 pt-8 border-t border-white/10">
                                <div class="flex items-center gap-4 grayscale opacity-50">
                                    <i data-lucide="shield-check" class="w-6 h-6"></i>
                                    <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400">Pembayaran Aman
                                        & Terenkripsi</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-20 bg-white rounded-[3rem] border-2 border-dashed border-gray-100"
                    data-aos="zoom-in">
                    <div
                        class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6 text-gray-300">
                        <i data-lucide="shopping-bag" class="w-12 h-12"></i>
                    </div>
                    <h3 class="text-2xl font-black text-dark mb-4">Wah, Keranjangmu Masih Kosong</h3>
                    <p class="text-gray-500 mb-8 max-w-sm mx-auto font-medium leading-relaxed">Sepertinya kamu belum memilih
                        produk apapun. Yuk, mulai isi keranjangmu dengan kesegaran hari ini!</p>
                    <a href="/shop" class="btn-primary-modern inline-flex items-center gap-2">
                        Belanja Sekarang <i data-lucide="arrow-right" class="w-5 h-5"></i>
                    </a>
                </div>
            @endif
        </div>
    </section>

    <script>
        function debounce(func, timeout = 500) {
            let timer;
            return (...args) => {
                clearTimeout(timer);
                timer = setTimeout(() => {
                    func.apply(this, args);
                }, timeout);
            };
        }
        document.querySelectorAll('.kuantitas').forEach(item => {
            item.addEventListener('input', debounce(function() {
                const id = item.dataset.id;
                const kuantitas = item.value;
                const url = `/cart/${id}/update`;
                $.ajax({
                    url: url,
                    method: 'post',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    data: {
                        kuantitas: kuantitas,
                    },
                    success: function(response) {
                        window.location.reload();
                    }
                });
            }, 500));
        });
    </script>
@endsection
