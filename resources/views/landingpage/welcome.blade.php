@extends('landingpage.layouts.main')
@section('container')
    <!-- Hero Section -->
    <section class="relative min-h-[90vh] flex items-center overflow-hidden pt-12 pb-24 bg-white page-reveal">
        <!-- Modern Background Elements -->
        <div class="absolute top-0 right-0 w-1/2 h-full bg-secondary/50 -skew-x-12 translate-x-1/4 z-0"></div>
        <div class="absolute top-20 left-10 w-72 h-72 bg-primary/10 rounded-full blur-[100px] animate-pulse"></div>
        <div class="absolute bottom-10 right-10 w-96 h-96 bg-accent/5 rounded-full blur-[120px] animate-float"></div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="flex flex-wrap items-center -mx-4">
                <div class="w-full lg:w-3/5 px-4 mb-16 lg:mb-0" data-aos="fade-right">
                    <div
                        class="inline-flex items-center gap-3 py-2 px-6 mb-8 text-xs font-black bg-dark text-white rounded-full uppercase tracking-[3px] shadow-2xl">
                        <span class="flex h-2 w-2 relative">
                            <span
                                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-primary"></span>
                        </span>
                        <span>Kesegaran Terjamin 100%</span>
                    </div>
                    <h1 class="section-title-modern lg:text-8xl mb-10">
                        Belanja <span class="text-primary italic font-serif">Sembako</span> <br>
                        Jadi Lebih <br>
                        Mudah & Seru
                    </h1>
                    <p class="text-lg text-gray-500 mb-12 max-w-xl leading-relaxed font-medium">
                        Capek antre di pasar? Tenang, BEFRESH siap antar semua kebutuhan dapurmu. Mulai dari beras, minyak
                        goreng, telur, sampai sayur mayur segar, semuanya ada di sini dengan kualitas juara.
                    </p>
                    <div class="flex flex-wrap gap-8 items-center">
                        <a href="/shop" class="btn-primary-modern scale-110">
                            Mulai Belanja <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                        </a>
                        <a href="/about"
                            class="group flex items-center gap-4 text-dark font-black uppercase tracking-[2px] text-xs hover:text-primary transition-all">
                            <span
                                class="w-12 h-[2px] bg-dark group-hover:w-16 group-hover:bg-primary transition-all"></span>
                            Tentang Kami
                        </a>
                    </div>

                    <div class="mt-24 grid grid-cols-3 gap-12 border-t border-gray-100 pt-12">
                        <div class="flex flex-col gap-3 group">
                            <div
                                class="w-12 h-12 rounded-2xl bg-gray-50 flex items-center justify-center group-hover:bg-primary group-hover:text-white transition-all duration-500">
                                <i data-lucide="shield-check" class="w-6 h-6"></i>
                            </div>
                            <span class="text-[10px] font-black uppercase tracking-widest text-gray-400">Terpercaya</span>
                        </div>
                        <div class="flex flex-col gap-3 group">
                            <div
                                class="w-12 h-12 rounded-2xl bg-gray-50 flex items-center justify-center group-hover:bg-primary group-hover:text-white transition-all duration-500">
                                <i data-lucide="truck" class="w-6 h-6"></i>
                            </div>
                            <span class="text-[10px] font-black uppercase tracking-widest text-gray-400">Pengiriman
                                Cepat</span>
                        </div>
                        <div class="flex flex-col gap-3 group">
                            <div
                                class="w-12 h-12 rounded-2xl bg-gray-50 flex items-center justify-center group-hover:bg-primary group-hover:text-white transition-all duration-500">
                                <i data-lucide="leaf" class="w-6 h-6"></i>
                            </div>
                            <span class="text-[10px] font-black uppercase tracking-widest text-gray-400">Organik</span>
                        </div>
                    </div>
                </div>

                <div class="w-full lg:w-2/5 px-4" data-aos="fade-left">
                    <div class="relative">
                        <!-- Decorative Frame -->
                        <div
                            class="absolute -inset-6 border-2 border-primary/20 rounded-[4rem] -rotate-3 z-0 animate-pulse">
                        </div>
                        <div class="absolute -inset-6 border-2 border-dark/5 rounded-[4rem] rotate-3 z-0"></div>

                        <div
                            class="relative hero__slider owl-carousel rounded-[3.5rem] overflow-hidden shadow-[0_50px_100px_-20px_rgba(0,0,0,0.3)] z-10">
                            @php
                                $heroImages = [
                                    'storage/carouselImg/slide1.png',
                                    'storage/carouselImg/slide2.png',
                                    'storage/carouselImg/slide3.png',
                                ];
                            @endphp
                            @foreach ($heroImages as $img)
                                <div class="h-[650px] bg-cover bg-center group relative cursor-pointer"
                                    style="background-image: url('{{ asset($img) }}')">
                                    <div
                                        class="absolute inset-0 bg-gradient-to-t from-dark/60 via-transparent to-transparent">
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Floating Premium Badge -->
                        <div
                            class="absolute -bottom-10 -right-10 glass-dark p-10 rounded-[3rem] shadow-2xl z-20 animate-float border border-white/10">
                            <div class="flex flex-col items-center">
                                <i data-lucide="star" class="w-8 h-8 text-primary mb-2 fill-primary"></i>
                                <p class="text-4xl font-black text-white">4.9</p>
                                <p
                                    class="text-[9px] font-bold text-primary uppercase tracking-[3px] mt-1 whitespace-nowrap">
                                    Premium Quality</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Brand Story / Explanation Section -->
    <section class="py-32 bg-gray-50 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-96 h-96 bg-primary/5 rounded-full blur-[100px] -ml-48 -mt-48"></div>
        <div class="container mx-auto px-4">
            <div class="flex flex-wrap items-center -mx-4">
                <div class="w-full lg:w-1/2 px-4 mb-20 lg:mb-0" data-aos="fade-right">
                    <div class="relative rounded-[4rem] overflow-hidden shadow-2xl h-[600px] group">
                        <img src="{{ asset('assets/img/breakfast.jpg') }}"
                            class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-dark/80 via-transparent to-transparent"></div>
                        <div class="absolute bottom-12 left-12 right-12 text-white">
                            <span class="text-primary font-black uppercase tracking-[4px] text-xs mb-4 block">Sejarah
                                Kami</span>
                            <h3 class="text-3xl font-black italic uppercase tracking-tighter">Dedikasi <br> <span
                                    class="text-white/60 not-italic">Tanpa Batas</span></h3>
                        </div>
                    </div>
                </div>
                <div class="w-full lg:w-1/2 px-4 lg:pl-16" data-aos="fade-left">
                    <span class="text-primary font-black uppercase tracking-[6px] text-xs mb-6 block">Mengapa
                        BEFRESH?</span>
                    <h2 class="section-title-modern text-left mb-10 leading-tight">
                        Kesegaran <span class="text-primary italic">Murni</span> Untuk <br> Gaya Hidup <span
                            class="text-primary italic">Eksklusif</span>
                    </h2>
                    <p class="text-lg text-gray-500 font-medium leading-relaxed italic mb-12">
                        Di BEFRESH, kami paham banget kalau waktu Anda itu berharga. Kami hadir sebagai solusi belanja
                        sembako digital yang amanah, memastikan stok beras, minyak, dan bumbu dapur Anda nggak pernah kosong
                        dengan kualitas yang selalu terjaga.
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="flex flex-col gap-4">
                            <div
                                class="w-14 h-14 bg-dark rounded-2xl flex items-center justify-center text-primary shadow-xl shadow-primary/10">
                                <i data-lucide="shield-check" class="w-8 h-8"></i>
                            </div>
                            <h4 class="text-xl font-black italic uppercase text-dark">Kualitas Terjamin</h4>
                            <p class="text-[10px] text-gray-400 font-bold leading-relaxed">Sistem kontrol kualitas 3 lapis
                                untuk setiap produk yang kami kelola.</p>
                        </div>
                        <div class="flex flex-col gap-4">
                            <div
                                class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center text-primary border border-gray-100 shadow-xl shadow-gray-200/50">
                                <i data-lucide="leaf" class="w-8 h-8"></i>
                            </div>
                            <h4 class="text-xl font-black italic uppercase text-dark">100% Organik</h4>
                            <p class="text-[10px] text-gray-400 font-bold leading-relaxed">Langsung dari petani lokal yang
                                menggunakan metode bebas pestisida.</p>
                        </div>
                    </div>

                    <div class="mt-16">
                        <a href="/about" class="btn-primary-modern inline-flex items-center gap-3">
                            Pelajari Selengkapnya <i data-lucide="arrow-right" class="w-5 h-5"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Product Favorites Section -->
    <section class="py-32 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-24" data-aos="fade-up">
                <span class="text-primary font-black uppercase tracking-[6px] text-xs mb-5 block">Paling Dicari</span>
                <h2 class="section-title-modern">Produk <span class="text-primary italic">Favorit</span></h2>
                <div class="w-20 h-1.5 bg-primary mx-auto rounded-full mt-8"></div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-12">
                @php
                    $displayProduks = $produks->take(4);
                    if ($displayProduks->isEmpty()) {
                        $dummyData = [
                            [
                                'nama' => 'Beras Premium 5kg',
                                'harga' => 85000,
                                'foto' => 'dummy/rice.png',
                                'kategori' => 'Bahan Pokok',
                            ],
                            [
                                'nama' => 'Telur Ayam Negeri 1kg',
                                'harga' => 32000,
                                'foto' => 'dummy/eggs.png',
                                'kategori' => 'Bahan Pokok',
                            ],
                            [
                                'nama' => 'Minyak Goreng 2L',
                                'harga' => 35000,
                                'foto' => 'dummy/oil.png',
                                'kategori' => 'Bahan Pokok',
                            ],
                            [
                                'nama' => 'Gula Pasir 1kg',
                                'harga' => 18000,
                                'foto' => 'dummy/sugar.png',
                                'kategori' => 'Bahan Pokok',
                            ],
                        ];

                        $realProduks = \App\Models\Produk::take(4)->get();
                        $dummies = [];
                        foreach ($dummyData as $index => $data) {
                            $dummy = new \stdClass();
                            $dummy->id = isset($realProduks[$index]) ? $realProduks[$index]->id : '#';
                            $dummy->nama = $data['nama'];
                            $dummy->harga = $data['harga'];
                            $dummy->foto = isset($realProduks[$index]) ? $realProduks[$index]->foto : $data['foto'];
                            $dummy->kategori = new \stdClass();
                            $dummy->kategori->nama = $data['kategori'];
                            $dummy->rating = 5;
                            $dummies[] = $dummy;
                        }
                        $displayProduks = collect($dummies);
                    }
                @endphp
                @foreach ($displayProduks as $produk)
                    <div class="group" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                        <div class="card-modern">
                            <div class="relative aspect-[4/5] overflow-hidden bg-gray-50">
                                <img src="{{ asset('storage/' . $produk->foto) }}"
                                    class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110"
                                    alt="{{ $produk->nama }}">

                                <!-- Category Badge -->
                                <div class="absolute top-8 left-8 z-20">
                                    <span
                                        class="glass px-5 py-2 rounded-full text-[9px] font-black text-dark uppercase tracking-[3px] shadow-sm">
                                        {{ $produk->kategori->nama }}
                                    </span>
                                </div>

                                <!-- Hover Actions -->
                                <div
                                    class="absolute inset-0 bg-dark/40 opacity-0 group-hover:opacity-100 transition-all duration-700 flex items-center justify-center gap-5">
                                    <a href="{{ $produk->id != '#' ? '/produk/' . $produk->id : '/shop' }}"
                                        class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center text-dark hover:bg-primary hover:text-white transition-all transform translate-y-20 group-hover:translate-y-0 duration-700 shadow-2xl">
                                        <i data-lucide="eye" class="w-6 h-6"></i>
                                    </a>
                                    @if ($produk->id != '#')
                                        <form action="/cart/{{ $produk->id }}" method="post" class="m-0">
                                            @csrf
                                            <input type="hidden" name="type" value="single">
                                            <input type="hidden" name="kuantitas" value="1">
                                            <button type="submit"
                                                class="w-14 h-14 bg-primary rounded-2xl flex items-center justify-center text-white hover:bg-dark transition-all transform translate-y-20 group-hover:translate-y-0 duration-700 delay-100 shadow-2xl">
                                                <i data-lucide="shopping-cart" class="w-6 h-6"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>

                            <div class="p-10 flex flex-col flex-1">
                                <div class="flex items-center justify-center gap-1.5 text-yellow-500 mb-4">
                                    @for ($i = 0; $i < 5; $i++)
                                        <i data-lucide="star"
                                            class="w-4 h-4 {{ $i < 5 ? 'fill-current' : 'text-gray-200' }}"></i>
                                    @endfor
                                </div>
                                <h3
                                    class="font-black text-xl mb-6 text-dark uppercase tracking-tight line-clamp-1 italic group-hover:text-primary transition-colors">
                                    <a href="/produk/{{ $produk->id }}">{{ $produk->nama }}</a>
                                </h3>
                                <div class="mt-auto pt-6 border-t border-gray-50 flex items-center justify-between">
                                    <div class="flex flex-col text-left">
                                        <span
                                            class="text-[9px] font-black text-gray-400 uppercase tracking-[2px] mb-1">Mulai
                                            Dari</span>
                                        <span class="text-primary font-black text-2xl leading-none">Rp
                                            {{ number_format($produk->harga) }}</span>
                                    </div>
                                    <a href="{{ $produk->id != '#' ? '/produk/' . $produk->id : '/shop' }}"
                                        class="w-12 h-12 bg-primary text-white rounded-2xl flex items-center justify-center hover:bg-primary-dark transition-all duration-500 shadow-xl shadow-primary/30">
                                        <i data-lucide="arrow-right" class="w-6 h-6"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-20" data-aos="fade-up">
                <a href="/shop" class="btn-primary-modern !px-8 !py-3.5">
                    Lihat Produk Lain <i data-lucide="layout-grid" class="w-4 h-4"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Testimonial Section -->
    <section class="py-40 bg-white relative overflow-hidden">
        <!-- Abstract Decorative Circles -->
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-primary/5 rounded-full blur-[100px]"></div>
        <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-accent/5 rounded-full blur-[100px]"></div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="text-center mb-24" data-aos="fade-up">
                <span class="text-primary font-black uppercase tracking-[6px] text-xs mb-5 block">Suara Pelanggan</span>
                <h2 class="section-title-modern">Testimoni <span class="text-primary italic">Eksklusif</span></h2>
                <div class="w-20 h-1.5 bg-primary mx-auto rounded-full mt-8"></div>
            </div>

            <div class="testimonial__slider owl-carousel px-4">
                @foreach ($komentars as $komentar)
                    <div class="px-2">
                        <div
                            class="bg-white p-6 rounded-[2.5rem] shadow-sm hover:shadow-xl transition-all duration-700 border border-transparent hover:border-primary/10 group h-full">
                            <div class="flex items-center gap-4 mb-5">
                                <div
                                    class="w-12 h-12 rounded-2xl overflow-hidden shadow-lg group-hover:rotate-6 transition-transform">
                                    @if ($komentar->user->foto != null)
                                        <img src="{{ asset('storage/' . $komentar->user->foto) }}"
                                            class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full bg-gray-100 flex items-center justify-center">
                                            <i data-lucide="user" class="w-5 h-5 text-gray-400"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-black text-dark text-sm uppercase italic leading-none mb-1">
                                        {{ $komentar->user->name }}</h4>
                                    <div class="flex text-yellow-500 gap-0.5">
                                        @for ($i = 0; $i < 5; $i++)
                                            <i data-lucide="star" class="w-2.5 h-2.5 fill-current"></i>
                                        @endfor
                                    </div>
                                </div>
                                <i data-lucide="quote"
                                    class="w-8 h-8 text-primary/10 group-hover:text-primary/20 transition-colors"></i>
                            </div>

                            <p class="text-sm text-gray-500 font-medium italic leading-relaxed mb-6">
                                "{{ $komentar->komentar }}"
                            </p>

                            <div class="flex items-center gap-2 pt-4 border-t border-gray-50">
                                <div class="w-1.5 h-1.5 bg-primary rounded-full"></div>
                                <span
                                    class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Terverifikasi</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-20" data-aos="fade-up">
                <button type="button" class="btn-primary-modern scale-110" data-bs-toggle="modal"
                    data-bs-target="#komentarModal">
                    <i data-lucide="plus-circle" class="w-5 h-5 group-hover:rotate-90 transition-transform"></i>
                    Bagikan Pengalaman Anda
                </button>
            </div>
        </div>
    </section>

    @include('landingpage.partials.modals.komentar')
@endsection
