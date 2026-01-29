@extends('landingpage.layouts.main')
@section('container')
    <!-- Header Section -->
    <section class="bg-gray-50 py-12">
        <div class="container mx-auto px-4">
            <div data-aos="fade-down" class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <h1 class="text-3xl font-black text-dark mb-2">Profil <span class="text-primary italic">Saya</span></h1>
                    <div class="flex items-center gap-2 text-sm font-bold text-gray-400">
                        <a href="/" class="hover:text-primary transition-colors">Beranda</a>
                        <i data-lucide="chevron-right" class="w-4 h-4 text-gray-300"></i>
                        <span class="text-primary">Pengaturan Profil</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Profile Section -->
    <section class="py-16">
        <div class="container mx-auto px-4">
            @if (session('berhasil'))
                <div class="mb-8 p-4 bg-green-50 border border-green-100 rounded-2xl flex items-center gap-3 text-green-600 animate-pulse"
                    data-aos="fade-up">
                    <i data-lucide="check-circle" class="w-5 h-5"></i>
                    <span class="text-sm font-bold">{{ session('berhasil') }}</span>
                </div>
            @endif

            <div class="flex flex-wrap -mx-6">
                <!-- Left: Profile Info & Photo -->
                <div class="w-full lg:w-1/3 px-6 mb-12 lg:mb-0">
                    <div class="bg-white rounded-[2.5rem] p-8 border border-gray-100 shadow-sm text-center"
                        data-aos="fade-right">
                        <div class="relative inline-block mb-6 group">
                            <div
                                class="absolute -inset-2 bg-primary/10 rounded-full blur-xl group-hover:bg-primary/20 transition-all">
                            </div>
                            <div
                                class="relative w-40 h-40 rounded-full border-4 border-white shadow-lg overflow-hidden bg-gray-100">
                                @if (auth()->user()->foto == null)
                                    <div class="w-full h-full flex items-center justify-center text-gray-300">
                                        <i data-lucide="user" class="w-20 h-20"></i>
                                    </div>
                                @else
                                    <img src="{{ asset('storage/' . auth()->user()->foto) }}"
                                        class="w-full h-full object-cover">
                                @endif
                            </div>
                        </div>

                        <h3 class="text-2xl font-black text-dark mb-1">{{ auth()->user()->name }}</h3>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-8">Pelanggan Setia</p>

                        <form action="/profile-user/{{ auth()->user()->id }}" method="post" enctype="multipart/form-data"
                            class="space-y-4">
                            @csrf
                            <div class="relative">
                                <label
                                    class="flex items-center justify-center gap-2 w-full py-4 bg-gray-50 border-2 border-dashed border-gray-200 rounded-2xl cursor-pointer hover:border-primary/50 hover:bg-primary/5 transition-all text-sm font-bold text-gray-500 hover:text-primary group">
                                    <i data-lucide="camera" class="w-5 h-5 group-hover:scale-110 transition-transform"></i>
                                    <span>Ganti Foto Profil</span>
                                    <input type="file" name="foto" class="hidden" onchange="this.form.submit()">
                                </label>
                            </div>
                            <p class="text-[10px] text-gray-400 font-medium italic">Format: JPG, PNG. Max: 2MB</p>
                        </form>
                    </div>
                </div>

                <!-- Right: Settings Form -->
                <div class="w-full lg:w-2/3 px-6">
                    <div class="space-y-8">
                        <!-- Personal Info -->
                        <div class="bg-white rounded-[2.5rem] p-10 border border-gray-100 shadow-sm" data-aos="fade-left">
                            <h4 class="text-xl font-black text-dark mb-8 flex items-center gap-3">
                                <i data-lucide="settings" class="w-6 h-6 text-primary"></i> Data Pribadi
                            </h4>

                            <form action="/profile-user/{{ auth()->user()->id }}" method="post" class="space-y-6">
                                @csrf
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label
                                            class="block text-[10px] font-black text-gray-400 uppercase tracking-[2px] mb-2 ml-1">Nama
                                            Lengkap</label>
                                        <input type="text" name="name" required class="form-input-modern"
                                            value="{{ auth()->user()->name }}" placeholder="Nama Anda">
                                    </div>
                                    <div>
                                        <label
                                            class="block text-[10px] font-black text-gray-400 uppercase tracking-[2px] mb-2 ml-1">Nomor
                                            Telepon</label>
                                        <input type="text" name="no_telp" required class="form-input-modern"
                                            value="{{ auth()->user()->no_telp }}" placeholder="08xxxxxxxxxx">
                                    </div>
                                    <div class="md:col-span-2">
                                        <label
                                            class="block text-[10px] font-black text-gray-400 uppercase tracking-[2px] mb-2 ml-1">Alamat
                                            Email</label>
                                        <input type="email" name="email" required
                                            class="form-input-modern @error('email') border-red-500 @enderror"
                                            value="{{ auth()->user()->email }}" placeholder="email@contoh.com">
                                        @error('email')
                                            <p class="mt-1 text-[10px] font-bold text-red-500 ml-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                                <div class="pt-6">
                                    <button type="submit" class="btn-primary-modern px-8 py-4">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>

                        <!-- Password Security -->
                        <div class="bg-dark rounded-[2.5rem] p-10 text-white shadow-2xl" data-aos="fade-left"
                            data-aos-delay="100">
                            <h4 class="text-xl font-black mb-8 flex items-center gap-3">
                                <i data-lucide="lock" class="w-6 h-6 text-primary"></i> Keamanan Akun
                            </h4>

                            <form method="POST" action="/changePassword/{{ auth()->user()->id }}" class="space-y-6">
                                @csrf
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                    <div>
                                        <label
                                            class="block text-[10px] font-black text-gray-400 uppercase tracking-[2px] mb-2 ml-1">Password
                                            Lama</label>
                                        <input type="password" name="old_pass" required
                                            class="w-full p-4 bg-white/5 border border-white/10 rounded-2xl focus:ring-4 focus:ring-primary/20 focus:border-primary transition-all outline-none font-semibold text-white">
                                        @error('old_pass')
                                            <p class="mt-1 text-[10px] font-bold text-red-500 italic">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label
                                            class="block text-[10px] font-black text-gray-400 uppercase tracking-[2px] mb-2 ml-1">Password
                                            Baru</label>
                                        <input type="password" name="new_pass" required
                                            class="w-full p-4 bg-white/5 border border-white/10 rounded-2xl focus:ring-4 focus:ring-primary/20 focus:border-primary transition-all outline-none font-semibold text-white">
                                        @error('new_pass')
                                            <p class="mt-1 text-[10px] font-bold text-red-500 italic">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label
                                            class="block text-[10px] font-black text-gray-400 uppercase tracking-[2px] mb-2 ml-1">Konfirmasi</label>
                                        <input type="password" name="konf_pass" required
                                            class="w-full p-4 bg-white/5 border border-white/10 rounded-2xl focus:ring-4 focus:ring-primary/20 focus:border-primary transition-all outline-none font-semibold text-white">
                                        @error('konf_pass')
                                            <p class="mt-1 text-[10px] font-bold text-red-500 italic">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                                <div class="pt-6">
                                    <button type="submit"
                                        class="bg-primary hover:bg-primary-dark text-white px-8 py-4 rounded-2xl font-black text-sm uppercase tracking-widest transition-all transform hover:scale-[1.02]">
                                        Update Password
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
