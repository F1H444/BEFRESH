@extends('landingpage.layouts.main')

@section('style')
    <style>
        .star-rating {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
        }

        .star-rating input {
            display: none;
        }

        .star-rating label {
            cursor: pointer;
            width: 30px;
            height: 30px;
            margin-right: 5px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%23d1d5db'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.382-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: center;
            background-size: contain;
        }

        .star-rating input:checked~label,
        .star-rating label:hover,
        .star-rating label:hover~label {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='%23fbbf24' viewBox='0 0 24 24' stroke='%23fbbf24'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.382-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z'%3E%3C/path%3E%3C/svg%3E");
        }
    </style>
@endsection

@section('container')
    <!-- Header Section -->
    <section class="bg-gray-50 py-12">
        <div class="container mx-auto px-4">
            <div data-aos="fade-down" class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <h1 class="text-3xl font-black text-dark mb-2">Detail <span class="text-primary italic">Pesanan</span>
                    </h1>
                    <div class="flex items-center gap-2 text-sm font-bold text-gray-400">
                        <a href="/" class="hover:text-primary transition-colors">Beranda</a>
                        <i data-lucide="chevron-right" class="w-4 h-4 text-gray-300"></i>
                        <a href="/pesanan" class="hover:text-primary transition-colors">Pesanan Saya</a>
                        <i data-lucide="chevron-right" class="w-4 h-4 text-gray-300"></i>
                        <span class="text-primary">#{{ $checkout->id }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Detail Content Section -->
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

            <div class="flex flex-wrap -mx-4">
                <!-- Left Side: Order Info & Status -->
                <div class="w-full lg:w-1/2 px-4 mb-8 lg:mb-0">
                    <div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-sm overflow-hidden"
                        data-aos="fade-right">
                        <div class="p-8 border-b border-gray-50 bg-gray-50/50">
                            <h3
                                class="text-xl font-black text-dark flex items-center gap-3 italic uppercase tracking-tight">
                                <i data-lucide="map-pin" class="w-6 h-6 text-primary"></i> Alamat Pengiriman
                            </h3>
                        </div>
                        <div class="p-8 space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Penerima
                                    </p>
                                    <p class="font-bold text-dark text-lg">{{ $checkout->alamat->nama_penerima }}</p>
                                </div>
                                <div>
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Nomor HP
                                    </p>
                                    <p class="font-bold text-dark text-lg">{{ $checkout->alamat->no_hp }}</p>
                                </div>
                            </div>

                            <div>
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Alamat
                                    Lengkap</p>
                                <p class="font-semibold text-gray-600 leading-relaxed italic">
                                    {{ $checkout->alamat->alamat }}, {{ $checkout->alamat->kode_pos }}, Surabaya
                                </p>
                            </div>

                            <div class="p-4 bg-primary/5 rounded-2xl border border-primary/10">
                                <p class="text-[10px] font-black text-primary uppercase tracking-widest mb-1">Catatan</p>
                                <p class="text-sm font-medium text-primary/80 italic">
                                    "{{ $checkout->catatan ?: 'Tidak ada catatan' }}"</p>
                            </div>

                            <div class="flex items-center justify-between pt-6 border-t border-gray-50">
                                <div>
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Tanggal
                                        Pesan</p>
                                    <p class="font-bold text-dark">
                                        {{ \Carbon\Carbon::parse($checkout->created_at)->format('d F Y, H:i') }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Status
                                        Pesanan</p>
                                    @php
                                        $statusLabels = [
                                            '1' => [
                                                'label' => 'Menunggu Konfirmasi',
                                                'color' => 'bg-blue-100 text-blue-600',
                                            ],
                                            '2' => [
                                                'label' => 'Sedang Diproses',
                                                'color' => 'bg-purple-100 text-purple-600',
                                            ],
                                            '3' => [
                                                'label' => 'Sedang Dikirim',
                                                'color' => 'bg-green-100 text-green-600',
                                            ],
                                            '4' => ['label' => 'Selesai', 'color' => 'bg-green-100 text-green-600'],
                                            '5' => ['label' => 'Dibatalkan', 'color' => 'bg-red-100 text-red-600'],
                                        ];
                                        $currentStatus = $checkout->status;
                                        if ($checkout->payment_status == '1' && $checkout->status != '5') {
                                            $badgeText = 'Belum Dibayar';
                                            $badgeClass = 'bg-green-100 text-green-600';
                                        } else {
                                            $badgeText = $statusLabels[$currentStatus]['label'] ?? 'Unknown';
                                            $badgeClass =
                                                $statusLabels[$currentStatus]['color'] ?? 'bg-gray-100 text-gray-600';
                                        }
                                    @endphp
                                    <span
                                        class="px-4 py-2 rounded-full text-xs font-black uppercase tracking-wider {{ $badgeClass }}">
                                        {{ $badgeText }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Side: Order Items Summary -->
                <div class="w-full lg:w-1/2 px-4">
                    <div class="bg-dark rounded-[2.5rem] p-8 text-white shadow-2xl" data-aos="fade-left">
                        <h3 class="text-xl font-black mb-8 flex items-center gap-3">
                            <i data-lucide="shopping-bag" class="w-6 h-6 text-primary"></i> Ringkasan Belanja
                        </h3>

                        <div class="space-y-6 mb-8">
                            @foreach ($checkout->pesanans as $pesanan)
                                <div class="flex items-center gap-4 group">
                                    <div
                                        class="w-16 h-16 bg-white/10 rounded-2xl overflow-hidden shadow-sm shrink-0 border border-white/5">
                                        <img src="{{ asset('storage/' . $pesanan->produk->foto) }}"
                                            class="w-full h-full object-cover transition-transform group-hover:scale-110">
                                    </div>
                                    <div class="flex-1">
                                        <h6
                                            class="font-black text-gray-100 uppercase tracking-tight line-clamp-1 italic group-hover:text-primary transition-colors">
                                            {{ $pesanan->produk->nama }}</h6>
                                        <p class="text-xs text-gray-400 font-bold">Rp
                                            {{ number_format($pesanan->produk->harga) }} × {{ $pesanan->kuantitas }}</p>
                                    </div>
                                    <span class="font-black text-primary">Rp
                                        {{ number_format($pesanan->sub_total) }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="space-y-4 pt-8 border-t border-white/10">
                            <div class="flex justify-between items-center text-gray-400">
                                <span class="font-bold">Ongkos Kirim</span>
                                <span class="text-white font-black">Rp {{ number_format($checkout->ongkir) }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-lg font-bold">Total Transaksi</span>
                                <span class="text-3xl font-black text-primary">Rp
                                    {{ number_format($checkout->total) }}</span>
                            </div>
                        </div>

                        @if ($checkout->payment_status == '1' && $checkout->status != '5')
                            <div class="mt-10">
                                <button id="bayar"
                                    class="btn-primary-modern !w-full !flex items-center justify-center gap-3 py-5 text-xl">
                                    Bayar Sekarang <i data-lucide="credit-card" class="w-6 h-6"></i>
                                </button>
                                <p class="text-center mt-4 text-[10px] text-gray-500 font-bold uppercase tracking-widest">
                                    Aman • Terenkripsi • Terpercaya</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Review / Rating Section -->
            @if ($checkout->status == '4')
                <div class="mt-16" data-aos="fade-up">
                    <div class="bg-white rounded-[3rem] p-10 border border-gray-100 shadow-sm relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-64 h-64 bg-primary/5 rounded-full blur-3xl -mr-32 -mt-32">
                        </div>

                        <h4 class="text-3xl font-black text-dark mb-10 flex items-center gap-4">
                            <i data-lucide="star" class="w-8 h-8 text-yellow-500 fill-current"></i> Beri Kepuasan Anda
                        </h4>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                            @foreach ($checkout->pesanans as $pesanan)
                                <div
                                    class="bg-gray-50 rounded-[2rem] p-8 border border-gray-100 group hover:shadow-lg transition-all duration-500">
                                    <div class="flex items-center gap-6 mb-8">
                                        <div class="w-20 h-20 bg-white rounded-3xl overflow-hidden shadow-sm shrink-0">
                                            <img src="{{ asset('storage/' . $pesanan->produk->foto) }}"
                                                class="w-full h-full object-cover">
                                        </div>
                                        <h5 class="font-black text-dark text-lg uppercase tracking-tight italic">
                                            {{ $pesanan->produk->nama }}</h5>
                                    </div>

                                    <form method="POST" action="/rating" class="space-y-6">
                                        @csrf
                                        <input type="hidden" name="produk_id" value="{{ $pesanan->produk->id }}">
                                        <input type="hidden" name="pesanan_id" value="{{ $pesanan->id }}">

                                        <div
                                            class="flex items-center justify-between bg-white px-6 py-4 rounded-2xl shadow-sm border border-gray-100">
                                            <div class="star-rating">
                                                @php $savedRating = $pesanan->rating->rating ?? 0; @endphp
                                                @for ($i = 5; $i >= 1; $i--)
                                                    <input type="radio"
                                                        id="star{{ $i }}-{{ $pesanan->id }}" name="rating"
                                                        value="{{ $i }}"
                                                        {{ $savedRating == $i ? 'checked' : '' }}
                                                        {{ isset($pesanan->rating) ? 'disabled' : '' }} />
                                                    <label for="star{{ $i }}-{{ $pesanan->id }}"
                                                        title="{{ $i }} stars"></label>
                                                @endfor
                                            </div>
                                            <span
                                                class="text-2xl font-black text-primary rating-val">{{ $savedRating ?: '0' }}</span>
                                        </div>

                                        @if (!isset($pesanan->rating))
                                            <button type="submit"
                                                class="w-full py-4 bg-primary hover:bg-primary-dark text-white rounded-2xl font-black uppercase tracking-widest text-xs transition-all transform hover:scale-[1.02] active:scale-[0.98]">
                                                Simpan Rating
                                            </button>
                                        @else
                                            <div
                                                class="w-full py-4 bg-gray-100 text-gray-400 rounded-2xl font-black uppercase tracking-widest text-xs text-center border border-gray-100 italic">
                                                Terima Kasih Atas Ulasannya!
                                            </div>
                                        @endif
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection

@section('script')
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}">
    </script>
    <script>
        $(document).ready(function() {
            // Updated rating logic for modern UI
            $("input[name='rating']").on('change', function() {
                const val = $(this).val();
                $(this).closest('div').find('.rating-val').text(val);
                if (val < 3) {
                    $(this).closest('div').find('.rating-val').removeClass('text-primary').addClass(
                        'text-red-500');
                } else {
                    $(this).closest('div').find('.rating-val').removeClass('text-red-500').addClass(
                        'text-primary');
                }
            });
        });

        @if ($checkout->payment_status == '1')
            $('#bayar').on('click', function(e) {
                e.preventDefault();
                snap.pay('{{ $checkout->snap_token }}', {
                    onSuccess: function(result) {
                        window.location.href = '/pesanan'
                    }
                });
            })
        @endif
    </script>
@endsection
