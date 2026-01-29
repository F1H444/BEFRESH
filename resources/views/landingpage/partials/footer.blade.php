<footer class="bg-dark pt-20 pb-10 relative overflow-hidden">
    <div
        class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-primary to-transparent opacity-20">
    </div>

    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
            <!-- Brand Info -->
            <div class="lg:col-span-1" data-aos="fade-up">
                <a href="/" class="flex items-center gap-2 mb-6 group">
                    <img src="{{ asset('assets/img/gambargrocery.png') }}"
                        class="h-12 w-auto transition-transform group-hover:scale-110" alt="Logo">
                    <span class="text-2xl font-black text-white tracking-tight">BEFRESH</span>
                </a>
                <p class="text-gray-400 mb-6 leading-relaxed">
                    Membawa kebaikan alam langsung dari genggaman Anda ke meja makan keluarga. Karena Anda berhak
                    mendapatkan kualitas terbaik setiap harinya.
                </p>
                <div class="flex items-center gap-4">
                    <a href="#"
                        class="w-10 h-10 rounded-xl bg-white/5 flex items-center justify-center text-gray-400 hover:bg-primary-dark hover:text-white transition-all">
                        <i data-lucide="instagram" class="w-5 h-5"></i>
                    </a>
                    <a href="#"
                        class="w-10 h-10 rounded-xl bg-white/5 flex items-center justify-center text-gray-400 hover:bg-primary-dark hover:text-white transition-all">
                        <i data-lucide="facebook" class="w-5 h-5"></i>
                    </a>
                    <a href="#"
                        class="w-10 h-10 rounded-xl bg-white/5 flex items-center justify-center text-gray-400 hover:bg-primary-dark hover:text-white transition-all">
                        <i data-lucide="twitter" class="w-5 h-5"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div data-aos="fade-up" data-aos-delay="100">
                <h6 class="text-white font-bold mb-6 flex items-center gap-2">
                    <span class="w-1.5 h-1.5 bg-primary rounded-full"></span> Navigasi
                </h6>
                <ul class="space-y-4">
                    <li><a href="/"
                            class="text-gray-400 hover:text-primary transition-colors flex items-center gap-2 group">
                            <i data-lucide="chevron-right"
                                class="w-4 h-4 opacity-0 group-hover:opacity-100 transition-all -translate-x-2 group-hover:translate-x-0"></i>
                            Beranda
                        </a></li>
                    <li><a href="/shop"
                            class="text-gray-400 hover:text-primary transition-colors flex items-center gap-2 group">
                            <i data-lucide="chevron-right"
                                class="w-4 h-4 opacity-0 group-hover:opacity-100 transition-all -translate-x-2 group-hover:translate-x-0"></i>
                            Belanja
                        </a></li>
                    <li><a href="/about"
                            class="text-gray-400 hover:text-primary transition-colors flex items-center gap-2 group">
                            <i data-lucide="chevron-right"
                                class="w-4 h-4 opacity-0 group-hover:opacity-100 transition-all -translate-x-2 group-hover:translate-x-0"></i>
                            Tentang Kami
                        </a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div data-aos="fade-up" data-aos-delay="200">
                <h6 class="text-white font-bold mb-6 flex items-center gap-2">
                    <span class="w-1.5 h-1.5 bg-primary rounded-full"></span> Hubungi Kami
                </h6>
                <ul class="space-y-4">
                    <li class="flex items-start gap-3 text-gray-400">
                        <i data-lucide="map-pin" class="w-5 h-5 text-primary shrink-0"></i>
                        <span>Jl. Pangan Segar No. 123, <br>DKI Jakarta, Indonesia</span>
                    </li>
                    <li class="flex items-center gap-3 text-gray-400">
                        <i data-lucide="phone" class="w-5 h-5 text-primary shrink-0"></i>
                        <span>(+62) 822 2161 4060</span>
                    </li>
                    <li class="flex items-center gap-3 text-gray-400">
                        <i data-lucide="mail" class="w-5 h-5 text-primary shrink-0"></i>
                        <span>hello@befresh.com</span>
                    </li>
                </ul>
            </div>

            <!-- Business Hours -->
            <div data-aos="fade-up" data-aos-delay="300">
                <h6 class="text-white font-bold mb-6 flex items-center gap-2">
                    <span class="w-1.5 h-1.5 bg-primary rounded-full"></span> Jam Operasional
                </h6>
                <div class="bg-white/5 p-6 rounded-2xl border border-white/5">
                    <ul class="space-y-3">
                        <li class="flex justify-between text-sm">
                            <span class="text-gray-400">Senin - Jumat</span>
                            <span class="text-white font-semibold">08:00 - 20:00</span>
                        </li>
                        <li class="flex justify-between text-sm">
                            <span class="text-gray-400">Sabtu</span>
                            <span class="text-white font-semibold">09:00 - 18:00</span>
                        </li>
                        <li class="flex justify-between text-sm">
                            <span class="text-gray-400">Minggu</span>
                            <span
                                class="text-primary font-bold uppercase text-[10px] tracking-widest bg-primary/10 px-2 py-1 rounded">Tutup</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="border-t border-white/5 pt-10 flex flex-col md:flex-row justify-between items-center gap-6">
            <p class="text-gray-500 text-sm">
                &copy; {{ date('Y') }} BEFRESH. Crafted with <i data-lucide="heart"
                    class="w-4 h-4 inline text-red-500 fill-current"></i> for your health.
            </p>
            <div class="flex items-center gap-6 text-sm text-gray-500">
                <a href="#" class="hover:text-white transition-colors">Privacy Policy</a>
                <a href="#" class="hover:text-white transition-colors">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>
