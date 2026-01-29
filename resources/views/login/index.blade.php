<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login | BEFRESH</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link rel="shortcut icon" href="{{ asset('assets/img/gambargrocery.png') }}" type="image/x-icon">

    <!-- Frameworks -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#00a868',
                        'primary-dark': '#008f58',
                        dark: '#1c2e26',
                        secondary: '#f4fbf8',
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --primary: #00a868;
            --primary-dark: #008f58;
            --dark: #1c2e26;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: #fbfbfb;
            overflow-x: hidden;
        }

        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }

        .glass-dark {
            background: rgba(26, 26, 26, 0.6);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .auth-image-overlay {
            background: linear-gradient(to bottom, rgba(26, 26, 26, 0.2), rgba(26, 26, 26, 0.8));
        }

        .input-premium {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid #f0f0f0;
        }

        .input-premium:focus {
            border-color: var(--primary);
            background: white;
            box-shadow: 0 10px 25px -5px rgba(0, 168, 104, 0.1);
            transform: translateY(-2px);
        }

        @keyframes float {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
    </style>
</head>

<body class="min-h-screen bg-secondary flex items-center justify-center p-4 lg:p-10">
    <div
        class="w-full max-w-[1200px] flex flex-col lg:flex-row bg-white rounded-[3rem] shadow-[0_50px_100px_-20px_rgba(0,0,0,0.1)] overflow-hidden min-h-[750px] relative">

        <!-- Decoration -->
        <div class="absolute top-0 right-0 w-64 h-64 bg-primary/5 rounded-full blur-3xl -mr-32 -mt-32"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-primary/5 rounded-full blur-3xl -ml-48 -mb-48"></div>

        <!-- Left Side: Immersive Image -->
        <div class="hidden lg:flex lg:w-3/5 relative overflow-hidden group">
            <img src="{{ asset('assets/img/breakfast.jpg') }}"
                class="absolute inset-0 w-full h-full object-cover transition-transform duration-1000 group-hover:scale-105"
                alt="Fresh Food">
            <div class="absolute inset-0 auth-image-overlay"></div>

            <div class="relative z-10 w-full h-full p-20 flex flex-col justify-between text-white">
                <a href="/" class="flex items-center gap-3 group/logo">
                    <div
                        class="w-12 h-12 glass flex items-center justify-center rounded-2xl group-hover/logo:rotate-12 transition-transform">
                        <img src="{{ asset('assets/img/gambargrocery.png') }}" class="h-8 w-auto" alt="Logo">
                    </div>
                    <span class="text-3xl font-black tracking-tighter italic">BEFRESH</span>
                </a>

                <div data-aos="fade-right">
                    <div
                        class="inline-flex items-center gap-2 px-4 py-2 glass-dark rounded-full text-[10px] font-black uppercase tracking-[3px] mb-8">
                        <span class="w-2 h-2 bg-primary rounded-full animate-pulse"></span>
                        Solusi Dapur Lengkap
                    </div>
                    <h2 class="text-6xl font-black mb-8 leading-[1.1] uppercase tracking-tighter italic">
                        Stok <span class="text-primary not-italic">Sembako</span> <br> Selalu <br> Aman
                    </h2>
                    <p class="text-white/70 leading-relaxed text-xl max-w-md font-medium italic">
                        "Kami dampingi setiap kebutuhan dapur Anda dengan produk pilihan dan harga yang bersahabat."
                    </p>
                </div>

                <div class="flex items-center gap-8">
                    <div class="flex -space-x-4">
                        <div
                            class="w-12 h-12 rounded-2xl border-4 border-dark/20 bg-gray-200 overflow-hidden shadow-xl">
                            <img src="https://i.pravatar.cc/100?img=1" alt="">
                        </div>
                        <div
                            class="w-12 h-12 rounded-2xl border-4 border-dark/20 bg-gray-300 overflow-hidden shadow-xl">
                            <img src="https://i.pravatar.cc/100?img=2" alt="">
                        </div>
                        <div
                            class="w-12 h-12 rounded-2xl border-4 border-dark/20 bg-gray-400 overflow-hidden shadow-xl">
                            <img src="https://i.pravatar.cc/100?img=3" alt="">
                        </div>
                    </div>
                    <div class="h-10 w-px bg-white/20"></div>
                    <p class="text-xs font-black uppercase tracking-widest text-white/60 leading-tight">
                        Bergabung dengan <br> <span class="text-white text-base">15,000+</span> Pelanggan
                    </p>
                </div>
            </div>

        </div>

        <!-- Right Side: Clean Modern Form -->
        <div class="w-full lg:w-2/5 p-8 lg:p-20 flex flex-col justify-center bg-white relative">
            <div class="max-w-md mx-auto w-full relative z-10">
                <div class="mb-14" data-aos="fade-up">
                    <h1 class="text-4xl font-black text-dark mb-4 uppercase tracking-tighter italic">Halo <span
                            class="text-primary not-italic">Lagi!</span></h1>
                    <p class="text-gray-400 font-bold uppercase tracking-widest text-[10px]">Senang melihat Anda
                        kembali. Yuk, lanjut belanja sehatnya.</p>
                </div>

                @if (session()->has('berhasil'))
                    <div class="mb-10 p-5 bg-green-50 border border-green-100 rounded-[2rem] flex items-center gap-4 text-green-600"
                        data-aos="fade-in">
                        <div
                            class="w-10 h-10 bg-green-600 text-white rounded-xl flex items-center justify-center flex-shrink-0">
                            <i data-lucide="check" class="w-5 h-5"></i>
                        </div>
                        <span class="text-sm font-black italic">{{ session('berhasil') }}</span>
                    </div>
                @endif

                @if (session()->has('gagal'))
                    <div class="mb-10 p-5 bg-red-50 border border-red-100 rounded-[2rem] flex items-center gap-4 text-red-600 animate-bounce"
                        data-aos="fade-in">
                        <div
                            class="w-10 h-10 bg-red-600 text-white rounded-xl flex items-center justify-center flex-shrink-0">
                            <i data-lucide="alert-circle" class="w-5 h-5"></i>
                        </div>
                        <span class="text-sm font-black italic">{{ session('gagal') }}</span>
                    </div>
                @endif

                <form action="/login" method="POST" class="space-y-8" data-aos="fade-up" data-aos-delay="100">
                    @csrf
                    <div class="group">
                        <label
                            class="block text-[10px] font-black text-gray-400 uppercase tracking-[3px] mb-3 ml-2 group-focus-within:text-primary transition-colors">Alamat
                            Email</label>
                        <div class="relative">
                            <i data-lucide="mail"
                                class="absolute left-6 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-300 group-focus-within:text-primary transition-colors"></i>
                            <input type="email" name="email" required value="{{ old('email') }}"
                                class="w-full pl-16 pr-6 py-5 bg-gray-50 border-none rounded-[1.5rem] input-premium font-bold text-dark placeholder:text-gray-300 @error('email') ring-2 ring-red-500 @enderror"
                                placeholder="nama@email.com">
                        </div>
                        @error('email')
                            <p class="mt-3 text-[10px] font-black text-red-500 uppercase tracking-widest ml-2">
                                {{ $message }}</p>
                        @enderror
                    </div>

                    <div class="group">
                        <div class="flex justify-between mb-3 ml-2">
                            <label
                                class="block text-[10px] font-black text-gray-400 uppercase tracking-[3px] group-focus-within:text-primary transition-colors">Password</label>
                            <a href="#"
                                class="text-[10px] font-black text-primary uppercase tracking-widest hover:underline">Lupa?</a>
                        </div>
                        <div class="relative">
                            <i data-lucide="lock"
                                class="absolute left-6 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-300 group-focus-within:text-primary transition-colors"></i>
                            <input type="password" name="password" required
                                class="w-full pl-16 pr-6 py-5 bg-gray-50 border-none rounded-[1.5rem] input-premium font-bold text-dark placeholder:text-gray-300"
                                placeholder="••••••••">
                        </div>
                    </div>

                    <div class="pt-4">
                        <button type="submit"
                            class="w-full py-5 bg-dark hover:bg-primary text-white rounded-[1.5rem] font-black text-sm uppercase tracking-[4px] transition-all transform hover:scale-[1.02] active:scale-[0.98] shadow-2xl shadow-dark/20 hover:shadow-primary/40 flex items-center justify-center gap-3 group">
                            Masuk Ke Akun
                            <i data-lucide="arrow-right"
                                class="w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
                        </button>
                    </div>
                </form>

                <div class="mt-16 text-center" data-aos="fade-up" data-aos-delay="200">
                    <p class="text-gray-400 font-bold text-xs uppercase tracking-widest">
                        Baru di befresh?
                        <a href="/register"
                            class="text-primary font-black hover:text-dark transition-colors ml-2 border-b-2 border-primary/20 pb-0.5">Buat
                            Akun Gratis</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Background Elements -->
    <div class="fixed top-20 right-[15%] w-96 h-96 bg-primary/5 rounded-full blur-[100px] -z-10 animate-pulse"></div>
    <div class="fixed bottom-20 left-[10%] w-[500px] h-[500px] bg-primary/10 rounded-full blur-[120px] -z-10"></div>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        lucide.createIcons();
        AOS.init({
            duration: 1200,
            once: true,
            easing: 'ease-out-back'
        });
    </script>
</body>

</html>
