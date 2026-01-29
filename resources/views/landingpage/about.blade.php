@extends('landingpage.layouts.main')
@section('container')
    <!-- Premium Header Section -->
    <section class="relative min-h-[500px] flex items-center bg-dark overflow-hidden">
        <div class="absolute inset-0 opacity-40">
            <img src="{{ asset('assets/img/breakfast.jpg') }}" class="w-full h-full object-cover grayscale">
            <div class="absolute inset-0 bg-gradient-to-r from-dark via-dark/80 to-transparent"></div>
        </div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-2xl" data-aos="fade-right">
                <span
                    class="inline-block py-2 px-6 mb-6 text-xs font-black bg-primary text-white rounded-full uppercase tracking-[4px] shadow-lg shadow-primary/20">
                    Kisah Kami
                </span>
                <h1 class="text-5xl lg:text-8xl font-black text-white mb-8 uppercase tracking-tighter leading-[1] italic">
                    Stok <span class="text-primary not-italic">Sembako</span> <br> Selalu Aman.
                </h1>
                <div class="flex items-center gap-3 text-sm font-black uppercase tracking-[2px] text-white/50">
                    <a href="/" class="hover:text-primary transition-colors">Beranda</a>
                    <i data-lucide="arrow-right" class="w-4 h-4 text-primary"></i>
                    <span class="text-white">Tentang Kami</span>
                </div>
            </div>
        </div>

        <!-- Floating decorative text -->
        <div class="absolute -bottom-10 right-0 opacity-5 pointer-events-none hidden lg:block">
            <span
                class="text-[200px] font-black text-white uppercase tracking-tighter leading-none italic select-none">BEFRESH</span>
        </div>
    </section>

    <!-- Main Content Section -->
    <section class="py-32 bg-white relative">
        <!-- Background Elements -->
        <div class="absolute top-0 right-0 w-96 h-96 bg-primary/5 rounded-full blur-3xl -mr-48 -mt-48"></div>

        <div class="container mx-auto px-4">
            <div class="flex flex-wrap items-center -mx-4">
                <div class="w-full lg:w-1/2 px-4 mb-20 lg:mb-0" data-aos="fade-right">
                    <div class="pr-0 lg:pr-20">
                        <span class="text-primary font-black uppercase tracking-[6px] text-xs mb-6 block">Our Vision</span>
                        <h2
                            class="text-4xl lg:text-6xl font-black text-dark mb-10 leading-tight uppercase tracking-tighter italic">
                            Evolusi Belanja <br> <span class="text-primary not-italic">Dapur Modern</span>
                        </h2>

                        <div class="space-y-8 text-lg font-medium text-gray-500 leading-relaxed italic">
                            <p>
                                <strong class="text-dark font-black uppercase tracking-tight not-italic">Befresh</strong>
                                lahir untuk memudahkan para keluarga dalam memenuhi stok sembako harian. Kami sadar,
                                kebutuhan pokok seperti beras, telur, dan minyak goreng adalah hal yang paling krusial di
                                setiap dapur.
                            </p>
                            <p>
                                Kami bekerja sama langsung dengan distributor dan petani lokal pilihan untuk memastikan Anda
                                mendapatkan harga yang jujur dan kualitas yang selalu segar. Nggak perlu lagi repot antre
                                atau panas-panasan ke pasar, biar kami yang antar semua kebutuhan dapur Anda.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-10 mt-16 pt-16 border-t border-gray-100">
                            <div class="space-y-4 group">
                                <div
                                    class="w-14 h-14 bg-dark rounded-2xl flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-white transition-all duration-500 shadow-xl shadow-primary/10">
                                    <i data-lucide="shield-check" class="w-8 h-8"></i>
                                </div>
                                <h4 class="text-xl font-black text-dark uppercase tracking-tight italic">Kualitas Utama</h4>
                                <p class="text-sm font-semibold text-gray-400">Setiap produk kami kurasi dengan ketat
                                    sebelum sampai ke dapur Anda.</p>
                            </div>
                            <div class="space-y-4 group">
                                <div
                                    class="w-14 h-14 bg-dark rounded-2xl flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-white transition-all duration-500 shadow-xl shadow-primary/10">
                                    <i data-lucide="truck" class="w-8 h-8"></i>
                                </div>
                                <h4 class="text-xl font-black text-dark uppercase tracking-tight italic">Ramah Lingkungan
                                </h4>
                                <p class="text-sm font-semibold text-gray-400">Kami peduli pada bumi, karena dari situlah
                                    segala kesegaran bermula.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="w-full lg:w-1/2 px-4" data-aos="fade-left">
                    <div class="relative pl-0 lg:pl-10">
                        <!-- Decorative Frame -->
                        <div
                            class="absolute -inset-6 border-[20px] border-primary/5 rounded-[4rem] transform rotate-3 scale-95 pointer-events-none">
                        </div>

                        <div class="relative rounded-[3.5rem] overflow-hidden shadow-[0_50px_100px_rgba(0,0,0,0.1)] group">
                            <img src="{{ asset('assets/img/breakfast.jpg') }}" alt="BEFRESH Experience"
                                class="w-full h-auto object-cover transition-transform duration-1000 group-hover:scale-105">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-dark/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700">
                            </div>
                        </div>

                        <!-- Floating Badge -->
                        <div class="absolute -bottom-12 -left-12 glass p-10 rounded-[3rem] shadow-2xl border-white/40"
                            data-aos="zoom-in" data-aos-delay="400">
                            <div class="flex items-center gap-6">
                                <div
                                    class="w-20 h-20 bg-primary rounded-[1.5rem] flex items-center justify-center text-white shadow-xl rotate-12">
                                    <span class="text-3xl font-black">4.9</span>
                                </div>
                                <div>
                                    <p
                                        class="text-[10px] font-black text-gray-400 uppercase tracking-[3px] mb-2 leading-none">
                                        Customer Satisfaction</p>
                                    <div class="flex text-yellow-500 gap-1">
                                        @for ($i = 0; $i < 5; $i++)
                                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                                        @endfor
                                    </div>
                                    <p class="text-[10px] font-bold text-dark mt-2 uppercase tracking-widest italic">Trusted
                                        by 10k+ Families</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Partners / Local Farmers Section -->
    <section class="py-24 bg-gray-50/50">
        <div class="container mx-auto px-4 text-center">
            <span class="text-gray-400 font-black uppercase tracking-[10px] text-[10px] mb-12 block">Partner Petani Lokal
                Kami</span>
            <div
                class="flex flex-wrap items-center justify-center gap-12 lg:gap-24 opacity-30 grayscale hover:grayscale-0 transition-all duration-700">
                <i data-lucide="leaf" class="w-12 h-12"></i>
                <i data-lucide="sun" class="w-12 h-12"></i>
                <i data-lucide="droplets" class="w-12 h-12"></i>
                <i data-lucide="sprout" class="w-12 h-12"></i>
                <i data-lucide="wind" class="w-12 h-12"></i>
            </div>
        </div>
    </section>
@endsection
