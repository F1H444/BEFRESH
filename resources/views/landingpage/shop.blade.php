@extends('landingpage.layouts.main')
@section('container')
    <!-- Header Section -->
    <section class="bg-secondary/50 py-20 relative z-[100]">
        <div
            class="absolute top-0 right-0 w-64 h-64 bg-primary/5 rounded-full blur-[80px] overflow-hidden pointer-events-none">
        </div>
        <div class="container mx-auto px-4 relative z-10">
            <div data-aos="fade-down" class="flex flex-col md:flex-row md:items-center justify-between gap-10">
                <div>
                    <span class="text-primary font-black uppercase tracking-[5px] text-[10px] mb-4 block">Katalog
                        Eksklusif</span>
                    <h1 class="text-4xl lg:text-5xl font-black text-dark mb-4 uppercase tracking-tighter">
                        Temukan Koleksi <span class="text-primary italic">Produk Segar</span>
                    </h1>
                    <div class="flex items-center gap-3 text-[10px] font-black uppercase tracking-[2px] text-gray-400">
                        <a href="/" class="hover:text-primary transition-colors">Beranda</a>
                        <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                        <span class="text-primary">{{ $title }}</span>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-6">
                    <!-- Category Dropdown -->
                    <div class="relative" id="category-menu">
                        <button type="button" onclick="toggleDropdown(event)" id="category-btn"
                            class="flex items-center gap-3 px-8 py-4 bg-white border border-gray-100 rounded-2xl shadow-sm font-black uppercase tracking-[2px] text-[10px] text-dark hover:shadow-xl hover:border-primary/20 transition-all duration-500 outline-none">
                            <i data-lucide="filter" class="w-4 h-4 text-primary"></i>
                            <span id="category-btn-text">{{ $title == 'Semua Produk' ? 'Pilih Kategori' : $title }}</span>
                            <i data-lucide="chevron-down" id="chevron-icon"
                                class="w-4 h-4 transition-transform duration-500"></i>
                        </button>
                        <div id="dropdown-content"
                            class="absolute right-0 mt-4 w-64 glass rounded-3xl shadow-[0_30px_60px_-15px_rgba(0,0,0,0.15)] py-4 opacity-0 invisible transition-all duration-500 transform translate-y-4 z-50 border border-white/40">
                            <button type="button" onclick="filterCategory(null, 'Semua Koleksi')"
                                class="w-full text-left px-6 py-3 text-[10px] font-black uppercase tracking-[2px] text-gray-700 hover:bg-primary hover:text-white flex items-center justify-between transition-all">
                                Semua Koleksi <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            </button>
                            <div class="border-t border-gray-100/50 my-2 mx-4"></div>
                            @foreach ($kategoris as $kategori)
                                <button type="button"
                                    onclick="filterCategory({{ $kategori->id }}, '{{ $kategori->nama }}')"
                                    class="w-full text-left px-6 py-3 text-[10px] font-black uppercase tracking-[2px] text-gray-500 hover:bg-primary hover:text-white flex items-center gap-3 transition-all">
                                    <span class="w-2 h-2 bg-primary/20 rounded-full group-hover:bg-white"></span>
                                    {{ $kategori->nama }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <!-- Search Input -->
                    <div class="relative w-full md:w-80">
                        <i data-lucide="search" class="absolute left-6 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
                        <input type="text" id="cari" placeholder="Cari kesegaran anda..."
                            class="w-full pl-16 pr-6 py-4 bg-white border border-gray-100 rounded-2xl shadow-sm focus:ring-4 focus:ring-primary/10 focus:border-primary outline-none font-bold text-dark transition-all placeholder:text-gray-300 placeholder:font-medium">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Shop Section -->
    <section class="py-16">
        <div class="container mx-auto px-4">
            <!-- Notifications -->
            @if (session('success'))
                <div class="mb-8 p-4 bg-green-50 border border-green-100 rounded-2xl flex items-center gap-3 text-green-600 animate-fade-in"
                    data-aos="fade-up">
                    <i data-lucide="check-circle" class="w-5 h-5"></i>
                    <span class="text-sm font-bold">{{ session('success') }}</span>
                </div>
            @endif
            @if (session('error'))
                <div class="mb-8 p-4 bg-red-50 border border-red-100 rounded-2xl flex items-center gap-3 text-red-600 animate-bounce"
                    data-aos="fade-up">
                    <i data-lucide="alert-circle" class="w-5 h-5"></i>
                    <span class="text-sm font-bold">{{ session('error') }}</span>
                </div>
            @endif

            <!-- Product Grid -->
            <!-- Product Grid -->
            @php
                $displayProduks = collect($produks->all());
                if ($displayProduks->count() < 6) {
                    $needed = 6 - $displayProduks->count();
                    $dummyProducts = [
                        [
                            'nama' => 'Bayam Segar Organik',
                            'harga' => 15000,
                            'foto' => 'dummy/veg.png',
                            'kategori' => 'Sayuran',
                        ],
                        [
                            'nama' => 'Apel Fuji Premium',
                            'harga' => 45000,
                            'foto' => 'carouselImg/slide2.png',
                            'kategori' => 'Buah-buahan',
                        ],
                        [
                            'nama' => 'Beras Putih Premium 5kg',
                            'harga' => 75000,
                            'foto' => 'dummy/rice.png',
                            'kategori' => 'Sembako',
                        ],
                        [
                            'nama' => 'Tomat Segar Merah',
                            'harga' => 20000,
                            'foto' => 'dummy/veg.png',
                            'kategori' => 'Sayuran',
                        ],
                        [
                            'nama' => 'Jeruk Manis Sunkist',
                            'harga' => 38000,
                            'foto' => 'carouselImg/slide2.png',
                            'kategori' => 'Buah-buahan',
                        ],
                        [
                            'nama' => 'Minyak Goreng 2L',
                            'harga' => 32000,
                            'foto' => 'dummy/oil.png',
                            'kategori' => 'Sembako',
                        ],
                    ];

                    $dummies = [];
                    for ($i = 0; $i < $needed; $i++) {
                        $pData = $dummyProducts[$i % count($dummyProducts)];
                        $d = new \stdClass();
                        $d->id = '#';
                        $d->nama = $pData['nama'];
                        $d->harga = $pData['harga'];
                        $d->foto = $pData['foto'];
                        $d->kategori = new \stdClass();
                        $d->kategori->nama = $pData['kategori'];
                        $d->rating = 5;
                        $dummies[] = $d;
                    }
                    $displayProduks = $displayProduks->merge($dummies);
                }
            @endphp
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-12" id="products">
                @foreach ($displayProduks as $produk)
                    <div class="group" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                        <div class="card-modern h-full flex flex-col">
                            <div class="relative aspect-[4/5] overflow-hidden bg-gray-50">
                                <img src="{{ asset('storage/' . $produk->foto) }}"
                                    class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110"
                                    alt="{{ $produk->nama }}">
                                <div class="absolute top-6 left-6 z-20">
                                    <span
                                        class="glass px-4 py-1.5 rounded-full text-[9px] font-black text-primary uppercase tracking-[2px] shadow-sm">
                                        {{ $produk->kategori->nama }}
                                    </span>
                                </div>
                                <div
                                    class="absolute inset-0 bg-dark/20 opacity-0 group-hover:opacity-100 transition-all duration-700 flex items-center justify-center gap-4">
                                    <a href="/produk/{{ $produk->id }}"
                                        class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-primary hover:bg-primary hover:text-white transition-all transform translate-y-10 group-hover:translate-y-0 duration-700">
                                        <i data-lucide="eye" class="w-5 h-5"></i>
                                    </a>
                                    <form action="/cart/{{ $produk->id }}" method="post" class="m-0">
                                        @csrf
                                        <input type="hidden" name="type" value="many">
                                        <button type="submit"
                                            class="w-12 h-12 bg-primary rounded-2xl flex items-center justify-center text-white hover:bg-primary-dark transition-all transform translate-y-10 group-hover:translate-y-0 duration-700 delay-100">
                                            <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <div class="p-8 flex flex-col flex-1">
                                <div class="flex items-center gap-1.5 text-yellow-500 mb-3">
                                    @for ($i = 0; $i < 5; $i++)
                                        <i data-lucide="star"
                                            class="w-3.5 h-3.5 {{ $i < ($produk->rating ?: 4) ? 'fill-current' : 'text-gray-200' }}"></i>
                                    @endfor
                                    <span
                                        class="text-[10px] text-gray-400 ml-2 font-black">({{ $produk->rating ?: '4.9' }})</span>
                                </div>
                                <h3
                                    class="font-black text-lg mb-4 text-dark line-clamp-1 group-hover:text-primary transition-colors uppercase tracking-tight italic">
                                    <a href="/produk/{{ $produk->id }}">{{ $produk->nama }}</a>
                                </h3>
                                <div class="mt-auto pt-4 border-t border-gray-50 flex items-center justify-between">
                                    <div class="flex flex-col">
                                        <span
                                            class="text-[9px] font-black text-gray-400 uppercase tracking-[2px] mb-1">Mulai
                                            Dari</span>
                                        <span class="text-primary font-black text-lg leading-none">Rp
                                            {{ number_format($produk->harga) }}</span>
                                    </div>
                                    <a href="/produk/{{ $produk->id }}"
                                        class="w-10 h-10 bg-primary text-white rounded-xl flex items-center justify-center hover:bg-primary-dark transition-all duration-500 shadow-lg shadow-primary/20">
                                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Empty State -->
            <div id="empty-state" class="hidden text-center py-20">
                <i data-lucide="search-x" class="w-16 h-16 text-gray-300 mx-auto mb-4"></i>
                <h3 class="text-xl font-black text-dark">Ups! Produk tidak ditemukan</h3>
                <p class="text-gray-500">Coba gunakan kata kunci lain atau cari kategori lain.</p>
            </div>
        </div>
    </section>
@endsection

@section('script')
    <script>
        let currentKategori = @json($kategori->id ?? null);

        function debounce(func, timeout = 300) {
            let timer;
            return (...args) => {
                clearTimeout(timer);
                timer = setTimeout(() => {
                    func.apply(this, args);
                }, timeout);
            };
        }

        const cari = document.querySelector('#cari');
        const products = document.querySelector('#products');
        const emptyState = document.querySelector('#empty-state');

        function fetchProducts() {
            const keyword = cari.value;
            const url = `/cari`;

            // Add loading state
            products.style.opacity = '0.5';

            $.ajax({
                url: url,
                method: 'post',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                data: {
                    keyword: keyword,
                    kategori_id: currentKategori
                },
                success: function(response) {
                    products.style.opacity = '1';
                    if (response.length === 0) {
                        products.classList.add('hidden');
                        emptyState.classList.remove('hidden');
                    } else {
                        products.classList.remove('hidden');
                        emptyState.classList.add('hidden');

                        products.innerHTML = response.map((el, index) => {
                            const rating = el.rating || 4.9;
                            const stars = Array(5).fill(0).map((_, i) => `
                                <i data-lucide="star" class="w-3.5 h-3.5 ${i < Math.floor(rating) ? 'fill-current' : 'text-gray-200'}"></i>
                            `).join('');

                            return `
                            <div class="group" data-aos="fade-up" data-aos-delay="${index * 50}">
                                <div class="card-modern h-full flex flex-col">
                                    <div class="relative aspect-[4/5] overflow-hidden bg-gray-50">
                                        <img src="/storage/${el.foto}" class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110" alt="${el.nama}">
                                        <div class="absolute top-6 left-6 z-20">
                                            <span class="glass px-4 py-1.5 rounded-full text-[9px] font-black text-primary uppercase tracking-[2px] shadow-sm">
                                                ${el.kategori ? el.kategori.nama : 'Produk'}
                                            </span>
                                        </div>
                                        <div class="absolute inset-0 bg-dark/20 opacity-0 group-hover:opacity-100 transition-all duration-700 flex items-center justify-center gap-4">
                                            <a href="/produk/${el.id}" class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-primary hover:bg-primary hover:text-white transition-all transform translate-y-10 group-hover:translate-y-0 duration-700 shadow-2xl">
                                                <i data-lucide="eye" class="w-5 h-5"></i>
                                            </a>
                                            <form action="/cart/${el.id}" method="post" class="m-0">
                                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                                <input type="hidden" name="type" value="many">
                                                <button type="submit" class="w-12 h-12 bg-primary rounded-2xl flex items-center justify-center text-white hover:bg-dark transition-all transform translate-y-10 group-hover:translate-y-0 duration-700 delay-100 shadow-2xl">
                                                    <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="p-8 flex flex-col flex-1">
                                        <div class="flex items-center gap-1.5 text-yellow-500 mb-3">
                                            ${stars}
                                            <span class="text-[10px] text-gray-400 ml-2 font-black">(${rating})</span>
                                        </div>
                                        <h3 class="font-black text-lg mb-4 text-dark line-clamp-1 group-hover:text-primary transition-colors uppercase tracking-tight italic">
                                            <a href="/produk/${el.id}">${el.nama}</a>
                                        </h3>
                                        <div class="mt-auto pt-4 border-t border-gray-50 flex items-center justify-between">
                                            <div class="flex flex-col">
                                                <span class="text-[9px] font-black text-gray-400 uppercase tracking-[2px] mb-1">Mulai Dari</span>
                                                <span class="text-primary font-black text-lg leading-none">Rp ${new Intl.NumberFormat('id-ID').format(el.harga)}</span>
                                            </div>
                                            <a href="/produk/${el.id}" class="w-10 h-10 bg-primary text-white rounded-xl flex items-center justify-center hover:bg-primary-dark transition-all duration-500 shadow-lg shadow-primary/20">
                                                <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `
                        }).join('');

                        lucide.createIcons();
                        if (typeof AOS !== 'undefined') AOS.refresh();
                    }
                }
            });
        }

        function filterCategory(id, name) {
            currentKategori = id;
            const btnText = id ? name : 'Pilih Kategori';
            document.getElementById('category-btn-text').innerText = btnText;

            // Close dropdown
            const dropdown = document.getElementById('dropdown-content');
            const chevron = document.getElementById('chevron-icon');
            dropdown.classList.add('opacity-0', 'invisible', 'translate-y-4');
            dropdown.classList.remove('opacity-100', 'visible', 'translate-y-0');
            chevron.classList.remove('rotate-180');

            fetchProducts();
        }

        function toggleDropdown(e) {
            e.stopPropagation();
            const dropdown = document.getElementById('dropdown-content');
            const chevron = document.getElementById('chevron-icon');

            const isHidden = dropdown.classList.contains('invisible');

            if (isHidden) {
                dropdown.classList.remove('opacity-0', 'invisible', 'translate-y-4');
                dropdown.classList.add('opacity-100', 'visible', 'translate-y-0');
                chevron.classList.add('rotate-180');
            } else {
                dropdown.classList.add('opacity-0', 'invisible', 'translate-y-4');
                dropdown.classList.remove('opacity-100', 'visible', 'translate-y-0');
                chevron.classList.remove('rotate-180');
            }
        }

        document.addEventListener('click', function(e) {
            const dropdown = document.getElementById('dropdown-content');
            const chevron = document.getElementById('chevron-icon');
            const menu = document.getElementById('category-menu');

            if (dropdown && !menu.contains(e.target)) {
                dropdown.classList.add('opacity-0', 'invisible', 'translate-y-4');
                dropdown.classList.remove('opacity-100', 'visible', 'translate-y-0');
                chevron.classList.remove('rotate-180');
            }
        });

        cari.addEventListener('keyup', debounce(fetchProducts, 300));
    </script>
@endsection
