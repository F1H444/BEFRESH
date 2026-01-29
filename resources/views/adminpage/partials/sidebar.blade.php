<aside id="sidebar" class="sidebar">
    <ul class="sidebar-nav" id="sidebar-nav" style="padding: 10px;">
        <li class="nav-item" style="margin-bottom: 5px;">
            <a class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl transition-all" href="/dashboard-admin"
                style="{{ Request::is('dashboard-admin') ? 'background-color: #00a868 !important; color: #ffffff !important; box-shadow: 0 4px 12px rgba(0, 168, 104, 0.2);' : 'background-color: transparent; color: #4b5563;' }}">
                <i class="bi bi-grid text-lg"></i>
                <span class="font-semibold">Dashboard</span>
            </a>
        </li>

        <li class="pt-6 pb-2 px-4">
            <span class="text-[10px] font-black text-gray-400 uppercase tracking-[3px]">Manajemen</span>
        </li>

        <li class="nav-item" style="margin-bottom: 5px;">
            <a class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl transition-all group hover:bg-green-50 custom-toggle {{ Request::is('data-kategori', 'data-produk') ? '' : 'collapsed' }}"
                href="javascript:void(0)" data-target="data-nav"
                style="{{ Request::is('data-kategori', 'data-produk') ? 'background-color: #f0fdf4; color: #00a868 !important;' : 'color: #4b5563; background-color: transparent;' }}">
                <i
                    class="bi bi-database text-lg {{ Request::is('data-kategori', 'data-produk') ? 'text-[#00a868]' : 'text-gray-500' }} group-hover:text-[#00a868]"></i>
                <span class="font-semibold group-hover:text-[#00a868]">Katalog</span>
                <i
                    class="bi bi-chevron-down ms-auto text-xs transition-transform duration-300 chevron-icon {{ Request::is('data-kategori', 'data-produk') ? 'rotate-180' : '' }} group-hover:text-[#00a868]"></i>
            </a>
            <ul id="data-nav"
                class="nav-content {{ Request::is('data-kategori', 'data-produk') ? '' : 'hidden' }} space-y-1 mt-2 px-2 transition-all duration-300">
                <li>
                    <a href="/data-kategori"
                        class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm transition-all"
                        style="{{ Request::is('data-kategori') ? 'background-color: #00a868 !important; color: #ffffff !important;' : 'color: #6b7280; background-color: transparent;' }}">
                        <i class="bi bi-circle text-[8px]"></i>
                        <span class="font-medium">Kategori</span>
                    </a>
                </li>
                <li>
                    <a href="/data-produk" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm transition-all"
                        style="{{ Request::is('data-produk') ? 'background-color: #00a868 !important; color: #ffffff !important;' : 'color: #6b7280; background-color: transparent;' }}">
                        <i class="bi bi-circle text-[8px]"></i>
                        <span class="font-medium">Produk</span>
                    </a>
                </li>
            </ul>
        </li>

        <li class="nav-item" style="margin-bottom: 5px;">
            <a class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl transition-all group hover:bg-green-50 custom-toggle {{ Request::is('pesanan-admin*') ? '' : 'collapsed' }}"
                href="javascript:void(0)" data-target="pesanan-nav"
                style="{{ Request::is('pesanan-admin*') ? 'background-color: #f0fdf4; color: #00a868 !important;' : 'color: #4b5563; background-color: transparent;' }}">
                <i
                    class="bi bi-cart text-lg {{ Request::is('pesanan-admin*') ? 'text-[#00a868]' : 'text-gray-500' }} group-hover:text-[#00a868]"></i>
                <span class="font-semibold group-hover:text-[#00a868]">Pesanan</span>
                <i
                    class="bi bi-chevron-down ms-auto text-xs transition-transform duration-300 chevron-icon {{ Request::is('pesanan-admin*') ? 'rotate-180' : '' }} group-hover:text-[#00a868]"></i>
            </a>
            <ul id="pesanan-nav"
                class="nav-content {{ Request::is('pesanan-admin*') ? '' : 'hidden' }} space-y-1 mt-2 px-2 transition-all duration-300">
                @php
                    $statusItems = [
                        [
                            'url' => 'belum-dibayar',
                            'label' => 'Belum Dibayar',
                            'color' => 'gray',
                            'val' => 'payment_status',
                            'code' => '1',
                        ],
                        [
                            'url' => 'menunggu-konfirmasi',
                            'label' => 'Konfirmasi',
                            'color' => 'blue',
                            'val' => 'status',
                            'code' => '1',
                        ],
                        [
                            'url' => 'diproses',
                            'label' => 'Diproses',
                            'color' => 'purple',
                            'val' => 'status',
                            'code' => '2',
                        ],
                        [
                            'url' => 'dikirim',
                            'label' => 'Dikirim',
                            'color' => 'yellow',
                            'val' => 'status',
                            'code' => '3',
                        ],
                        [
                            'url' => 'selesai',
                            'label' => 'Selesai',
                            'color' => 'green',
                            'val' => 'status',
                            'code' => '4',
                        ],
                    ];
                @endphp
                @foreach ($statusItems as $item)
                    <li>
                        <a href="/pesanan-admin/{{ $item['url'] }}"
                            class="flex items-center justify-between px-4 py-2.5 rounded-lg text-sm transition-all"
                            style="{{ Request::is('pesanan-admin/' . $item['url']) ? 'background-color: #00a868 !important; color: #ffffff !important;' : 'color: #6b7280; background-color: transparent;' }}">
                            <div class="flex items-center gap-3"><i
                                    class="bi bi-circle text-[8px]"></i><span>{{ $item['label'] }}</span></div>
                            <span
                                class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ Request::is('pesanan-admin/' . $item['url']) ? 'bg-white/20 text-white' : 'bg-' . $item['color'] . '-100 text-' . $item['color'] . '-600' }}">
                                {{ App\Models\Checkout::where($item['val'], $item['code'])->count() }}
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </li>

        <li class="pt-6 pb-2 px-4">
            <span class="text-[10px] font-black text-gray-400 uppercase tracking-[3px]">Interaksi</span>
        </li>

        <li class="nav-item" style="margin-bottom: 5px;">
            <a class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl transition-all group hover:bg-green-50"
                href="/komentar-admin"
                style="{{ Request::is('komentar-admin') ? 'background-color: #00a868 !important; color: #ffffff !important; box-shadow: 0 4px 12px rgba(0, 168, 104, 0.2);' : 'color: #4b5563; background-color: transparent;' }}">
                <i class="bi bi-chat text-lg {{ Request::is('komentar-admin') ? 'text-white' : '' }}"></i>
                <span class="font-semibold">Komentar</span>
            </a>
        </li>

        <li class="nav-item" style="margin-bottom: 5px;">
            <a class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl transition-all group hover:bg-green-50"
                href="/rating-produk"
                style="{{ Request::is('rating-produk') ? 'background-color: #00a868 !important; color: #ffffff !important; box-shadow: 0 4px 12px rgba(0, 168, 104, 0.2);' : 'color: #4b5563; background-color: transparent;' }}">
                <i class="bi bi-star text-lg {{ Request::is('rating-produk') ? 'text-white' : '' }}"></i>
                <span class="font-semibold">Rating</span>
            </a>
        </li>

        <li class="nav-item" style="margin-bottom: 5px;">
            <a class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl transition-all group hover:bg-green-50"
                href="/seluruh-user"
                style="{{ Request::is('seluruh-user') ? 'background-color: #00a868 !important; color: #ffffff !important; box-shadow: 0 4px 12px rgba(0, 168, 104, 0.2);' : 'color: #4b5563; background-color: transparent;' }}">
                <i class="bi bi-people text-lg {{ Request::is('seluruh-user') ? 'text-white' : '' }}"></i>
                <span class="font-semibold">User</span>
            </a>
        </li>

        <li class="pt-6 pb-2 px-4">
            <span class="text-[10px] font-black text-gray-400 uppercase tracking-[3px]">Sistem</span>
        </li>

        <li class="nav-item" style="margin-bottom: 5px;">
            <a class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl transition-all group hover:bg-green-50"
                href="/setting"
                style="{{ Request::is('setting*') ? 'background-color: #00a868 !important; color: #ffffff !important; box-shadow: 0 4px 12px rgba(0, 168, 104, 0.2);' : 'color: #4b5563; background-color: transparent;' }}">
                <i class="bi bi-gear text-lg {{ Request::is('setting*') ? 'text-white' : '' }}"></i>
                <span class="font-semibold">Pengaturan</span>
            </a>
        </li>
    </ul>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggles = document.querySelectorAll('.custom-toggle');
            toggles.forEach(toggle => {
                toggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    const targetId = this.getAttribute('data-target');
                    const targetMenu = document.getElementById(targetId);
                    const chevron = this.querySelector('.chevron-icon');

                    if (targetMenu.classList.contains('hidden')) {
                        document.querySelectorAll('.nav-content').forEach(m => m.classList.add(
                            'hidden'));
                        document.querySelectorAll('.chevron-icon').forEach(i => i.style.transform =
                            'rotate(0deg)');
                        targetMenu.classList.remove('hidden');
                        if (chevron) chevron.style.transform = 'rotate(180deg)';
                    } else {
                        targetMenu.classList.add('hidden');
                        if (chevron) chevron.style.transform = 'rotate(0deg)';
                    }
                });
            });
        });
    </script>
</aside>
