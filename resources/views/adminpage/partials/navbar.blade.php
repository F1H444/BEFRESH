<header id="header" class="header fixed-top flex ml-auto items-center glass border-b border-gray-200 h-20 px-4">

    <div class="flex items-center justify-between gap-4">
        <a href="/dashboard-admin" class="flex items-center gap-2 group">
            <img src="{{ asset('assets/img/gambargrocery.png') }}"
                class="h-10 w-auto transition-transform group-hover:scale-110" alt="Logo">
            <span class="text-xl font-black tracking-tight text-primary hidden md:block">ADMIN PANEL</span>
        </a>
        <button class="p-2 hover:bg-gray-100 rounded-lg transition-colors toggle-sidebar-btn">
            <i class="bi bi-list text-2xl"></i>
        </button>
    </div>

    <nav class="header-nav ms-auto font-sans">
        <ul class="flex items-center gap-4">
            <li class="nav-item dropdown pe-3">
                <a class="flex items-center gap-3 p-1 rounded-full hover:bg-gray-100 transition-all dropdown-toggle"
                    href="#" data-bs-toggle="dropdown">
                    <div class="w-10 h-10 rounded-full overflow-hidden border-2 border-primary/20">
                        @if (auth()->user()->foto)
                            <img src="{{ asset('storage/' . auth()->user()->foto) }}"
                                class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-primary/10 flex items-center justify-center text-primary">
                                <i class="bi bi-person"></i>
                            </div>
                        @endif
                    </div>
                    <div class="hidden md:block text-left">
                        <p class="text-xs font-black text-dark leading-none">{{ auth()->user()->name }}</p>
                        <p class="text-[10px] text-gray-500 font-bold uppercase tracking-wider">Administrator</p>
                    </div>
                </a>

                <ul
                    class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile shadow-xl border-none rounded-2xl p-2 mt-2 glass">
                    <li class="dropdown-header p-4 text-center border-b border-gray-100 mb-2">
                        <h6 class="font-black text-dark mb-1">{{ auth()->user()->name }}</h6>
                        <span class="text-xs text-gray-500 font-semibold">{{ auth()->user()->email }}</span>
                    </li>

                    <li>
                        <a class="dropdown-item flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-primary/10 hover:text-primary transition-all font-semibold text-sm"
                            href="/profile-admin">
                            <i class="bi bi-person text-lg"></i>
                            <span>Profil Saya</span>
                        </a>
                    </li>

                    <li>
                        <hr class="dropdown-divider my-2 opacity-10">
                    </li>

                    <li>
                        <form action="/logout" method="post" class="m-0">
                            @csrf
                            <button type="submit"
                                class="w-full text-left dropdown-item flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-red-50 text-red-600 transition-all font-semibold text-sm">
                                <i class="bi bi-box-arrow-right text-lg"></i>
                                <span>Keluar</span>
                            </button>
                        </form>
                    </li>

                </ul>
            </li>
        </ul>
    </nav>

</header>
