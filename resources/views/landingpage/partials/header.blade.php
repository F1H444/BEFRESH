<header class="fixed top-0 left-0 right-0 z-[9999] transition-all duration-300" id="main-header">
    <div class="glass border-b border-white/20">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between h-20">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="/" class="flex items-center gap-2 group">
                        <img src="{{ asset('assets/img/gambargrocery.png') }}"
                            class="h-12 w-auto transition-transform duration-300 group-hover:scale-110" alt="Logo">
                        <span
                            class="text-2xl font-black tracking-tight text-primary-modern group-hover:text-primary transition-colors">BEFRESH</span>
                    </a>
                </div>

                <!-- Desktop Menu -->
                <nav class="hidden md:flex items-center space-x-8">
                    <a href="/"
                        class="text-sm font-semibold {{ Request::is('/') ? 'text-primary' : 'text-gray-600' }} hover:text-primary transition-colors duration-200">Beranda</a>
                    <a href="/about"
                        class="text-sm font-semibold {{ Request::is('about') ? 'text-primary' : 'text-gray-600' }} hover:text-primary transition-colors duration-200">Tentang
                        Kami</a>
                    <a href="/shop"
                        class="text-sm font-semibold {{ Request::is('shop') ? 'text-primary' : 'text-gray-600' }} hover:text-primary transition-colors duration-200">Belanja</a>
                </nav>

                <!-- Actions -->
                <div class="flex items-center space-x-5">
                    @auth
                        <div class="relative group">
                            <a href="/cart" class="p-2 text-gray-600 hover:text-primary transition-all relative">
                                <i data-lucide="shopping-cart" class="w-6 h-6"></i>
                                @php
                                    $cartCount = App\Models\Keranjang::where('user_id', auth()->user()->id)->count();
                                @endphp
                                @if ($cartCount > 0)
                                    <span
                                        class="absolute top-[14px] right-[10px] bg-primary text-white text-[9px] font-black w-5 h-5 flex items-center justify-center rounded-full ring-2 ring-white shadow-lg transform group-hover:scale-110 transition-transform cart-badge">
                                        {{ $cartCount }}
                                    </span>
                                @endif
                            </a>
                        </div>
                        <a href="/pesanan" class="p-2 text-gray-600 hover:text-primary transition-colors">
                            <i data-lucide="clipboard-list" class="w-6 h-6"></i>
                        </a>

                        <div class="dropdown ml-2">
                            <button class="flex items-center space-x-2 focus:outline-none" type="button" id="userDropdown"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <div
                                    class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center border-2 border-primary/20 overflow-hidden hover:border-primary transition-all">
                                    @if (auth()->user()->foto)
                                        <img src="{{ asset('storage/' . auth()->user()->foto) }}"
                                            class="w-full h-full object-cover">
                                    @else
                                        <i data-lucide="user" class="w-5 h-5 text-primary"></i>
                                    @endif
                                </div>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end p-2 border-none shadow-2xl glass mt-2 rounded-2xl animate-fade-in"
                                aria-labelledby="userDropdown" style="min-width: 200px;">
                                <div class="px-4 py-3 border-b border-gray-100 mb-2">
                                    <p class="text-sm font-black text-dark leading-none truncate mb-1">
                                        {{ auth()->user()->name }}</p>
                                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest truncate">
                                        {{ auth()->user()->email }}</p>
                                </div>
                                <a href="/profile-user"
                                    class="dropdown-item px-4 py-2 text-sm text-gray-700 rounded-xl flex items-center gap-2 transition-all">
                                    <i data-lucide="user-cog" class="w-4 h-4"></i> Profil Saya
                                </a>
                                <div class="my-1 border-t border-gray-50"></div>
                                <form action="/logout" method="post" class="m-0">
                                    @csrf
                                    <button type="submit"
                                        class="dropdown-item w-full text-left px-4 py-2 text-sm text-red-600 rounded-xl flex items-center gap-2 transition-all">
                                        <i data-lucide="log-out" class="w-4 h-4"></i> Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="/login" class="btn-primary-modern flex items-center gap-2">
                            <i data-lucide="log-in" class="w-4 h-4"></i> Login
                        </a>
                    @endauth

                    <!-- Mobile Toggle -->
                    <button class="md:hidden p-2 text-gray-600 hover:text-primary transition-colors" id="mobile-toggle">
                        <i data-lucide="menu" class="w-6 h-6"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="h-20"></div>

<script>
    window.addEventListener('scroll', function() {
        const header = document.getElementById('main-header');
        const glass = header.querySelector('.glass');
        if (window.scrollY > 50) {
            header.classList.add('shadow-2xl');
            glass.style.backgroundColor = 'rgba(255, 255, 255, 0.75)';
            glass.style.backdropFilter = 'blur(20px)';
            glass.style.borderBottomColor = 'rgba(0, 168, 104, 0.1)';
        } else {
            header.classList.remove('shadow-2xl');
            glass.style.backgroundColor = 'rgba(255, 255, 255, 0.4)';
            glass.style.backdropFilter = 'blur(10px)';
            glass.style.borderBottomColor = 'rgba(255, 255, 255, 0.2)';
        }
    });

    // Mobile Menu Toggle Fix
    document.getElementById('mobile-toggle').addEventListener('click', function() {
        document.querySelector('.offcanvas-menu-wrapper').classList.toggle('active');
        document.querySelector('.offcanvas-menu-overlay').classList.toggle('active');
    });
</script>
