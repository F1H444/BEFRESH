@extends('landingpage.layouts.main')
@section('container')
    <!-- Header Section -->
    <section class="bg-gray-50 py-12">
        <div class="container mx-auto px-4">
            <div data-aos="fade-down" class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <h1 class="text-3xl font-black text-dark mb-2">Konfirmasi <span
                            class="text-primary italic">Pembayaran</span></h1>
                    <div class="flex items-center gap-2 text-sm font-bold text-gray-400">
                        <a href="/" class="hover:text-primary transition-colors">Beranda</a>
                        <i data-lucide="chevron-right" class="w-4 h-4 text-gray-300"></i>
                        <span class="text-primary">Pembayaran</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Payment Content Section -->
    <section class="py-16">
        <div class="container mx-auto px-4">
            <div class="flex flex-wrap -mx-4">
                <!-- Left Side: Shipping Info -->
                <div class="w-full lg:w-1/2 px-4 mb-8 lg:mb-0">
                    <div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-sm overflow-hidden h-full"
                        data-aos="fade-right">
                        <div class="p-8 border-b border-gray-50 bg-gray-50/50">
                            <h3
                                class="text-xl font-black text-dark flex items-center gap-3 italic uppercase tracking-tight">
                                <i data-lucide="map-pin" class="w-6 h-6 text-primary"></i> Tujuan Pengiriman
                            </h3>
                        </div>
                        <div class="p-8 space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Penerima
                                    </p>
                                    <p class="font-bold text-dark text-lg">{{ $daftar_alamats->nama_penerima }}</p>
                                </div>
                                <div>
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Nomor HP
                                    </p>
                                    <p class="font-bold text-dark text-lg">{{ $daftar_alamats->no_hp }}</p>
                                </div>
                            </div>

                            <div>
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Alamat
                                    Lengkap</p>
                                <p class="font-semibold text-gray-600 leading-relaxed italic">
                                    {{ $daftar_alamats->alamat }}, {{ $daftar_alamats->kecamatan->nama_kecamatan }},
                                    {{ $daftar_alamats->kode_pos }}, Surabaya
                                </p>
                            </div>

                            <div class="p-4 bg-primary/5 rounded-2xl border border-primary/10">
                                <p class="text-[10px] font-black text-primary uppercase tracking-widest mb-1">Catatan</p>
                                <p class="text-sm font-medium text-primary/80 italic">
                                    "{{ $catatan ?: 'Tidak ada catatan' }}"</p>
                            </div>

                            <div class="pt-6 border-t border-gray-50">
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Tanggal
                                    Transaksi</p>
                                <p class="font-bold text-dark">{{ Carbon\Carbon::now()->format('d F Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Side: Order Summary -->
                <div class="w-full lg:w-1/2 px-4">
                    <div class="bg-dark rounded-[2.5rem] p-8 text-white shadow-2xl h-full flex flex-col"
                        data-aos="fade-left">
                        <h3 class="text-xl font-black mb-8 flex items-center gap-3">
                            <i data-lucide="shopping-bag" class="w-6 h-6 text-primary"></i> Ringkasan Belanja
                        </h3>

                        <div class="space-y-6 mb-8 flex-1">
                            @foreach ($keranjangs as $keranjang)
                                <div class="flex items-center gap-4 group">
                                    <div
                                        class="w-14 h-14 bg-white/10 rounded-2xl overflow-hidden shadow-sm shrink-0 border border-white/5">
                                        <img src="{{ asset('storage/' . $keranjang->produk->foto) }}"
                                            class="w-full h-full object-cover transition-transform group-hover:scale-110">
                                    </div>
                                    <div class="flex-1">
                                        <h6
                                            class="font-black text-gray-100 uppercase tracking-tight line-clamp-1 italic group-hover:text-primary transition-colors">
                                            {{ $keranjang->produk->nama }}</h6>
                                        <p class="text-xs text-gray-400 font-bold">Rp
                                            {{ number_format($keranjang->produk->harga) }} × {{ $keranjang->kuantitas }}
                                        </p>
                                    </div>
                                    <span class="font-black text-primary">Rp
                                        {{ number_format($keranjang->subtotal) }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="space-y-4 pt-8 border-t border-white/10">
                            <div class="flex justify-between items-center text-gray-400">
                                <span class="font-bold">Ongkos Kirim</span>
                                <span class="text-white font-black">Rp 7,000</span>
                            </div>
                            <div class="flex justify-between items-center mb-10">
                                <span class="text-lg font-bold">Total Pembayaran</span>
                                <span class="text-3xl font-black text-primary">Rp {{ number_format($total + 7000) }}</span>
                            </div>

                            <button id="bayar"
                                class="btn-primary-modern !w-full !flex items-center justify-center gap-3 py-5 text-xl group">
                                Bayar Sekarang <i data-lucide="credit-card"
                                    class="w-6 h-6 group-hover:scale-110 transition-transform"></i>
                            </button>
                            <p class="text-center mt-4 text-[10px] text-gray-500 font-bold uppercase tracking-widest">Aman •
                                Terenkripsi • Terpercaya</p>
                        </div>
                    </div>
                </div>
            </div>

            <div id="loading-overlay"
                class="hidden fixed inset-0 bg-dark/80 backdrop-blur-sm z-[9999] flex items-center justify-center">
                <div class="text-center">
                    <div class="relative w-20 h-20 mx-auto mb-6">
                        <div class="absolute inset-0 border-4 border-primary/20 rounded-full"></div>
                        <div
                            class="absolute inset-0 border-4 border-primary border-t-transparent rounded-full animate-spin">
                        </div>
                    </div>
                    <p class="text-white font-black uppercase tracking-[3px] text-sm animate-pulse">Menyiapkan Pembayaran...
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('script')
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}">
    </script>
    <script>
        @if ($keranjangs->count() == 0)
            window.location = "/pesanan";
        @else
            $('#bayar').on('click', function(e) {
                e.preventDefault();
                const $btn = $(this);
                const $overlay = $('#loading-overlay');

                $overlay.removeClass('hidden');
                $btn.prop('disabled', true).addClass('opacity-50 cursor-not-allowed');

                $.ajax({
                    url: "{{ route('checkout.charger') }}",
                    method: "POST",
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    },
                    data: {
                        daftar_alamat_id: "{{ request()->daftar_alamat_id }}",
                        courier: "{{ request()->courier }}",
                        layanan: "{{ request()->layanan }}",
                        catatan: "{{ request()->catatan }}",
                        ongkir: "{{ request()->ongkir }}",
                        estimasi: "{{ request()->estimasi }}"
                    },
                    success: function(response) {
                        $overlay.addClass('hidden');
                        snap.pay(response.snap_token, {
                            onSuccess: function(result) {
                                window.location.href = '/pesanan'
                            },
                            onPending: function(result) {
                                window.location.href = '/pesanan'
                            },
                            onClose: function() {
                                $btn.prop('disabled', false).removeClass(
                                    'opacity-50 cursor-not-allowed');
                            }
                        });
                    },
                    error: function() {
                        $overlay.addClass('hidden');
                        $btn.prop('disabled', false).removeClass('opacity-50 cursor-not-allowed');
                        alert('Terjadi kesalahan. Silakan coba lagi.');
                    }
                })
            })
        @endif
    </script>
@endsection
