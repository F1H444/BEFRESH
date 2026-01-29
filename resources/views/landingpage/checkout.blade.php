@extends('landingpage.layouts.main')
@section('container')
    <!-- Header Section -->
    <section class="bg-gray-50 py-12">
        <div class="container mx-auto px-4">
            <div data-aos="fade-down" class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <h1 class="text-3xl font-black text-dark mb-2">Satu Langkah Lagi <span class="text-primary italic">Menuju
                            Kesegaran</span></h1>
                    <div class="flex items-center gap-2 text-sm font-bold text-gray-400">
                        <a href="/" class="hover:text-primary transition-colors">Beranda</a>
                        <i data-lucide="chevron-right" class="w-4 h-4 text-gray-300"></i>
                        <a href="/cart" class="hover:text-primary transition-colors">Keranjang</a>
                        <i data-lucide="chevron-right" class="w-4 h-4 text-gray-300"></i>
                        <span class="text-primary">Checkout</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Checkout Section -->
    <section class="py-16">
        <div class="container mx-auto px-4">
            <!-- Warnings & Alerts -->
            <div class="mb-10 p-6 bg-green-50 border border-green-100 rounded-[2rem] flex flex-col md:flex-row items-center gap-6"
                data-aos="fade-up">
                <div
                    class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center text-green-600 shadow-sm shrink-0">
                    <i data-lucide="map-pin" class="w-8 h-8"></i>
                </div>
                <div>
                    <h4 class="font-black text-dark mb-1 uppercase tracking-tight">Hanya Untuk Surabaya Terkasih</h4>
                    <p class="text-gray-600 leading-relaxed font-medium">Saat ini kami berfokus memberikan layanan terbaik
                        khusus untuk wilayah <strong class="text-primary">Surabaya</strong>. Pastikan alamat pengirimanmu
                        sudah sesuai ya!</p>
                </div>
            </div>

            @if (session('berhasil'))
                <div class="mb-8 p-4 bg-green-50 border border-green-100 rounded-2xl flex items-center gap-3 text-green-600"
                    data-aos="fade-up">
                    <i data-lucide="check-circle" class="w-5 h-5"></i>
                    <span class="text-sm font-bold">{{ session('berhasil') }}</span>
                </div>
            @endif

            <form action="/pembayaran" method="POST">
                @csrf
                <div class="flex flex-wrap -mx-4">
                    <!-- Billing Details -->
                    <div class="w-full lg:w-2/3 px-4 mb-8 lg:mb-0">
                        <div class="bg-white rounded-[2rem] border border-gray-100 p-8 shadow-sm" data-aos="fade-right">
                            <div class="flex items-center justify-between mb-8 pb-6 border-b border-gray-50">
                                <h3 class="text-xl font-black text-dark flex items-center gap-3">
                                    <i data-lucide="user" class="w-6 h-6 text-primary"></i> Detail Pengiriman
                                </h3>
                                <button type="button"
                                    class="flex items-center gap-2 text-sm font-black text-primary hover:bg-primary/10 px-4 py-2 rounded-xl transition-all"
                                    data-bs-toggle="modal" data-bs-target="#daftarAlamat">
                                    <i data-lucide="plus-circle" class="w-4 h-4"></i> Tambah Alamat
                                </button>
                            </div>

                            @if ($daftar_alamats->count() > 0)
                                <div class="mb-8 p-6 bg-gray-50 rounded-2xl border border-gray-100">
                                    <label
                                        class="block text-[10px] font-black text-gray-400 uppercase tracking-[2px] mb-4">Pilih
                                        Alamat Tujuan</label>
                                    <select
                                        class="w-full p-4 bg-white border border-gray-200 rounded-2xl font-bold text-dark focus:ring-4 focus:ring-primary/10 focus:border-primary transition-all appearance-none cursor-pointer"
                                        name="daftar_alamat_id" required id="daftar_alamat_id">
                                        <option value="">-- Klik untuk memilih alamat --</option>
                                        @foreach ($daftar_alamats as $daftar_alamat)
                                            <option value="{{ $daftar_alamat->id }}">
                                                {{ $daftar_alamat->nama_penerima }} | {{ $daftar_alamat->alamat }},
                                                {{ $daftar_alamat->kecamatan->nama_kecamatan }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            @else
                                <div
                                    class="mb-8 p-12 text-center bg-gray-50 rounded-3xl border-2 border-dashed border-gray-200">
                                    <i data-lucide="home" class="w-12 h-12 text-gray-300 mx-auto mb-4"></i>
                                    <p class="text-gray-500 font-bold">Belum ada daftar alamat. Silakan tambah alamat
                                        terlebih dahulu.</p>
                                </div>
                            @endif

                            <div>
                                <label
                                    class="block text-[10px] font-black text-gray-400 uppercase tracking-[2px] mb-4">Catatan
                                    Pesanan (Opsional)</label>
                                <textarea name="catatan" rows="4"
                                    class="w-full p-6 bg-gray-50 border border-gray-100 rounded-3xl focus:ring-4 focus:ring-primary/10 focus:border-primary transition-all font-semibold outline-none resize-none"
                                    placeholder="Contoh: Titipkan di satpam, pager warna biru..."></textarea>
                            </div>

                            <input type="hidden" name="courier" value="manvey_bakery" />
                            <input type="hidden" name="ongkir" value="7000" />
                            <input type="hidden" name="estimasi" value="1" />
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="w-full lg:w-1/3 px-4">
                        <div class="bg-dark rounded-[2.5rem] p-8 text-white shadow-2xl sticky top-10" data-aos="fade-left">
                            <h5 class="text-xl font-black mb-8 flex items-center gap-3">
                                <i data-lucide="shopping-bag" class="w-6 h-6 text-primary"></i> Pesananmu
                            </h5>

                            <div class="max-h-60 overflow-y-auto mb-8 pr-2 custom-scrollbar">
                                <ul class="space-y-4">
                                    @foreach ($keranjangs as $keranjang)
                                        <li class="flex justify-between items-start gap-4 group">
                                            <div class="flex-1">
                                                <h6
                                                    class="text-sm font-black text-gray-100 group-hover:text-primary transition-colors line-clamp-1 italic uppercase tracking-tight">
                                                    {{ $keranjang->produk->nama }} <span
                                                        class="text-primary font-normal">x{{ $keranjang->kuantitas }}</span>
                                                </h6>
                                            </div>
                                            <span class="text-sm font-bold text-gray-400 shrink-0">Rp
                                                {{ number_format($keranjang->subtotal) }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="space-y-4 mb-10 pt-8 border-t border-white/10">
                                <div class="flex justify-between items-center text-gray-400">
                                    <span class="font-bold">Ongkos Kirim</span>
                                    <span class="text-white font-black" id="ongkir-display">Rp 7,000</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-lg font-bold">Total Pembayaran</span>
                                    <span class="text-3xl font-black text-primary" id="total-display">Rp
                                        {{ number_format($total + 7000) }}</span>
                                </div>
                            </div>

                            @if ($daftar_alamats->count() > 0)
                                <button type="submit"
                                    class="btn-primary-modern !w-full !flex items-center justify-center gap-3 py-5 text-xl group">
                                    Selesaikan Pembayaran <i data-lucide="credit-card"
                                        class="w-6 h-6 group-hover:scale-110 transition-transform"></i>
                                </button>
                            @else
                                <div class="p-4 bg-white/5 rounded-2xl border border-white/5 text-center">
                                    <p class="text-xs font-bold text-gray-400">Silakan tambahkan alamat untuk melanjutkan
                                    </p>
                                </div>
                            @endif

                            <div class="mt-8 flex items-center justify-center gap-6 opacity-30 grayscale">
                                <i data-lucide="shield-check" class="w-8 h-8"></i>
                                <i data-lucide="clock" class="w-8 h-8"></i>
                                <i data-lucide="truck" class="w-8 h-8"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>

    @include('landingpage.partials.modals.daftarAlamat')

@endsection

@section('script')
    <script>
        // Use a consistent ID for calculations
        const baseTotal = {{ $total }};

        $('#daftar_alamat_id').on('change', function(e) {
            const ongkirInput = document.querySelector('[name="ongkir"]');
            const estimasiInput = document.querySelector('[name="estimasi"]');
            const ongkirDisplay = document.querySelector('#ongkir-display');
            const totalDisplay = document.querySelector('#total-display');

            // For now, it's a fixed logic in the controller as well, 
            // but we can keep the AJAX if needed for dynamic couriers.
            // Simplified for this UI revamp.
        });

        // Function to format currency
        function formatIDR(amount) {
            return 'Rp ' + amount.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        }
    </script>
@endsection
