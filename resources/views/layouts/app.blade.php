<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'FemCare — Sahabat Kesehatan Reproduksi & Edukasi KB Modern')</title>
    <meta name="description" content="Aplikasi cerdas untuk membantu wanita memilih, mengelola, dan memahami informasi seputar KB bersama dokter spesialis obgyn dan bidan terpercaya.">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex flex-col min-h-screen bg-[#faf8f7] text-slate-800 antialiased selection:bg-rose-500 selection:text-white">

    <!-- Top Announcement Bar -->
    <header class="bg-[#b84365] text-white text-xs py-2 px-4 shadow-xs">
        <div class="max-w-7xl mx-auto flex flex-wrap justify-between items-center gap-2">
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-1 bg-white/20 text-white font-medium px-2 py-0.5 rounded-full text-[11px]">
                    <i data-lucide="shield-check" class="w-3.5 h-3.5"></i> Terverifikasi Medis
                </span>
                <span class="hidden sm:inline text-rose-100">Didukung panduan medis Kemenkes & rekomendasi BKKBN</span>
            </div>

            <div class="flex items-center gap-2">
                @auth
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg px-2 py-1 text-[11px] font-semibold text-rose-100 transition hover:bg-white/10 hover:text-white">
                            <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                            Logout
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Navigation Bar -->
    <nav class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-[#fce1e7] shadow-xs transition-all">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <div class="flex items-center gap-3">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                        <div class="w-11 h-11 rounded-full bg-[#b84365] flex items-center justify-center text-white shadow-md shadow-[#b84365]/20 group-hover:scale-105 transition-transform shrink-0">
                            <i data-lucide="heart" class="w-6 h-6 stroke-[2.2] fill-none"></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-extrabold text-2xl tracking-tight text-slate-900 group-hover:text-[#b84365] transition-colors leading-tight">Fem<span class="text-[#b84365]">Care</span></span>
                            <span class="text-[10px] font-bold tracking-[0.14em] text-[#b84365]/80 uppercase -mt-0.5">SAHABAT CERDAS KB</span>
                        </div>
                    </a>
                </div>

                <!-- Desktop Menu Links -->
                <div class="hidden lg:flex items-center gap-1 xl:gap-2">
                    <a href="{{ route('home') }}" class="px-3.5 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('home') ? 'text-[#b84365] bg-[#fdeef2] font-bold' : 'text-slate-600 hover:text-[#b84365] hover:bg-[#fff0f3]' }} transition">
                        Beranda
                    </a>

                    <a href="{{ route('methods.index') }}" class="px-3.5 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('methods.*') ? 'text-[#b84365] bg-[#fdeef2] font-bold' : 'text-slate-600 hover:text-[#b84365] hover:bg-[#fff0f3]' }} transition">
                        <span class="flex items-center gap-1.5"><i data-lucide="book-open" class="w-4 h-4"></i> Informasi KB</span>
                    </a>

                    <a href="{{ route('assessment.index') }}" class="px-3.5 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('assessment.*') ? 'text-[#b84365] bg-[#fdeef2] font-bold' : 'text-slate-600 hover:text-[#b84365] hover:bg-[#fff0f3]' }} transition">
                        <span class="flex items-center gap-1.5"><i data-lucide="sparkles" class="w-4 h-4 text-amber-500"></i> Tes KB Cocok</span>
                    </a>

                    <a href="{{ route('consultation.index') }}" class="px-3.5 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('consultation.*') ? 'text-[#b84365] bg-[#fdeef2] font-bold' : 'text-slate-600 hover:text-[#b84365] hover:bg-[#fff0f3]' }} transition">
                        <span class="flex items-center gap-1.5"><i data-lucide="stethoscope" class="w-4 h-4 text-purple-500"></i> Konsultasi</span>
                    </a>

                    <a href="{{ route('quiz.index') }}" class="px-3.5 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('quiz.*') ? 'text-[#b84365] bg-[#fdeef2] font-bold' : 'text-slate-600 hover:text-[#b84365] hover:bg-[#fff0f3]' }} transition">
                        <span class="flex items-center gap-1.5"><i data-lucide="gamepad-2" class="w-4 h-4 text-indigo-500"></i> Quiz Edukasi</span>
                    </a>
                </div>

                <!-- User Profile / Auth CTA -->
                <div class="hidden sm:flex items-center gap-3">
                    @auth
                        <a href="{{ Auth::user()->isAdmin() ? route('admin.dashboard') : (Auth::user()->isExpert() ? route('expert.dashboard') : route('dashboard')) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl text-xs sm:text-sm font-bold bg-[#b84365] text-white hover:bg-[#9f3352] transition shadow-md shadow-[#b84365]/20">
                            <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                            <span>Buka Dashboard</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-700 hover:text-[#b84365] px-3 py-2">Masuk</a>
                        <a href="{{ route('register') }}" class="inline-flex items-center gap-2 text-sm font-bold text-white bg-[#b84365] hover:bg-[#9f3352] px-5 py-2.5 rounded-2xl shadow-md shadow-[#b84365]/20 hover:shadow-lg transition">
                            Daftar Akun
                        </a>
                    @endauth
                </div>

                <!-- Mobile Menu Button -->
                <div class="flex lg:hidden items-center gap-2">
                    <button id="mobileMenuBtn" type="button" class="p-2 rounded-xl text-slate-600 hover:text-rose-600 hover:bg-rose-50 focus:outline-none">
                        <i data-lucide="menu" class="w-6 h-6"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div id="mobileMenu" class="hidden lg:hidden border-t border-rose-100 bg-white px-4 pt-3 pb-6 space-y-2 shadow-xl">
            <a href="{{ route('methods.index') }}" class="block px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-700 hover:bg-rose-50 hover:text-rose-600">
                <i data-lucide="book-open" class="w-4 h-4 inline mr-2 text-rose-500"></i> Informasi KB
            </a>
            <a href="{{ route('assessment.index') }}" class="block px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-700 hover:bg-rose-50 hover:text-rose-600">
                <i data-lucide="sparkles" class="w-4 h-4 inline mr-2 text-amber-500"></i> Tes KB Cocok
            </a>
            <a href="{{ route('schedules.index') }}" class="block px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-700 hover:bg-rose-50 hover:text-rose-600">
                <i data-lucide="calendar-clock" class="w-4 h-4 inline mr-2 text-rose-500"></i> Jadwal & Pengingat
            </a>
            <a href="{{ route('consultation.index') }}" class="block px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-700 hover:bg-rose-50 hover:text-rose-600">
                <i data-lucide="stethoscope" class="w-4 h-4 inline mr-2 text-purple-500"></i> Konsultasi Dokter & Bidan
            </a>
            <a href="{{ route('history.index') }}" class="block px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-700 hover:bg-rose-50 hover:text-rose-600">
                <i data-lucide="clipboard-list" class="w-4 h-4 inline mr-2 text-teal-600"></i> Riwayat KB
            </a>
            <a href="{{ route('quiz.index') }}" class="block px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-700 hover:bg-rose-50 hover:text-rose-600">
                <i data-lucide="gamepad-2" class="w-4 h-4 inline mr-2 text-indigo-500"></i> Quiz Edukasi KB
            </a>
            @if(Auth::check() && Auth::user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2.5 rounded-xl text-sm font-bold text-white bg-slate-900">
                    <i data-lucide="layout-dashboard" class="w-4 h-4 inline mr-2 text-rose-400"></i> Panel Admin
                </a>
            @elseif(Auth::check() && Auth::user()->isExpert())
                <a href="{{ route('expert.dashboard') }}" class="block px-3 py-2.5 rounded-xl text-sm font-bold text-white bg-[#de5187]">
                    <i data-lucide="layout-dashboard" class="w-4 h-4 inline mr-2"></i> Dashboard Tenaga Medis
                </a>
            @elseif(Auth::check())
                <a href="{{ route('dashboard') }}" class="block px-3 py-2.5 rounded-xl text-sm font-bold text-white bg-[#de5187]">
                    <i data-lucide="layout-dashboard" class="w-4 h-4 inline mr-2"></i> Dashboard Pengguna
                </a>
            @endif

            <div class="pt-4 border-t border-slate-100 flex flex-col gap-2">
                @auth
                    <div class="px-3 py-2 bg-rose-50 rounded-xl flex items-center justify-between">
                        <div>
                            <div class="font-bold text-sm text-slate-800">{{ Auth::user()->name }}</div>
                            <div class="text-xs text-rose-600 font-semibold">{{ Auth::user()->email }} ({{ Auth::user()->role }})</div>
                        </div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="text-xs bg-rose-600 text-white px-3 py-1.5 rounded-lg font-semibold">Keluar</button>
                        </form>
                    </div>
                @else
                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('login') }}" class="text-center py-2 text-sm font-semibold border border-rose-200 rounded-xl text-slate-700">Masuk</a>
                        <a href="{{ route('register') }}" class="text-center py-2 text-sm font-semibold bg-rose-500 text-white rounded-xl shadow-xs">Daftar</a>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Global Flash Notification Messages -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
        @if(session('success'))
            <div class="flex items-center gap-3 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm shadow-xs animate-fade-in">
                <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 shrink-0"></i>
                <div class="font-medium flex-1">{{ session('success') }}</div>
            </div>
        @endif

        @if(session('info'))
            <div class="flex items-center gap-3 p-4 rounded-2xl bg-sky-50 border border-sky-200 text-sky-800 text-sm shadow-xs animate-fade-in">
                <i data-lucide="info" class="w-5 h-5 text-sky-600 shrink-0"></i>
                <div class="font-medium flex-1">{{ session('info') }}</div>
            </div>
        @endif

        @if(session('error') || $errors->any())
            <div class="flex items-center gap-3 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm shadow-xs animate-fade-in">
                <i data-lucide="alert-circle" class="w-5 h-5 text-rose-600 shrink-0"></i>
                <div class="font-medium flex-1">
                    @if(session('error'))
                        {{ session('error') }}
                    @else
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        @endif
    </div>

    <!-- Main Content Area -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-300 pt-16 pb-12 mt-20 border-t border-rose-950/40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 pb-12 border-b border-slate-800">
                <!-- Col 1: Brand & Mission -->
                <div class="lg:col-span-2 space-y-4">
                    <div class="flex items-center gap-2.5">
                        <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-rose-500 to-pink-500 flex items-center justify-center text-white shadow-md">
                            <i data-lucide="heart" class="w-5 h-5 fill-current"></i>
                        </div>
                        <span class="font-bold text-2xl tracking-tight text-white">Fem<span class="text-rose-400">Care</span></span>
                    </div>
                    <p class="text-sm text-slate-400 leading-relaxed max-w-sm">
                        Platform kesehatan reproduksi cerdas yang memberdayakan wanita Indonesia untuk merencanakan masa depan keluarga secara aman, teredukasi, dan terhubung langsung dengan dokter dan bidan terpercaya.
                    </p>
                    <div class="flex items-center gap-3 text-xs text-rose-300 bg-slate-800/80 p-3 rounded-xl border border-slate-700/60 max-w-sm">
                        <i data-lucide="phone-call" class="w-4 h-4 text-rose-400 shrink-0"></i>
                        <span>Hotline Edukasi KB & Konseling BKKBN: <strong>1500-112</strong> (Bebas Pulsa)</span>
                    </div>
                </div>

                <!-- Col 2: Fitur Utama -->
                <div class="space-y-3">
                    <h3 class="text-white text-sm font-bold tracking-wider uppercase">Layanan FemCare</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('assessment.index') }}" class="hover:text-rose-400 transition">Tes “KB Apa yang Cocok?”</a></li>
                        <li><a href="{{ route('methods.index') }}" class="hover:text-rose-400 transition">Ensiklopedia Informasi KB</a></li>
                        <li><a href="{{ route('schedules.index') }}" class="hover:text-rose-400 transition">Jadwal & Pengingat Kontrol</a></li>
                        <li><a href="{{ route('consultation.index') }}" class="hover:text-rose-400 transition">Booking Dokter & Bidan</a></li>
                        <li><a href="{{ route('history.index') }}" class="hover:text-rose-400 transition">Riwayat Pemakaian KB</a></li>
                        <li><a href="{{ route('quiz.index') }}" class="hover:text-rose-400 transition">Quiz Edukasi Mitos & Fakta</a></li>
                    </ul>
                </div>

                <!-- Col 3: Ragam KB -->
                <div class="space-y-3">
                    <h3 class="text-white text-sm font-bold tracking-wider uppercase">Metode Kontrasepsi</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('methods.index', ['category' => 'IUD / AKDR']) }}" class="hover:text-rose-400 transition">IUD Tembaga & Hormonal</a></li>
                        <li><a href="{{ route('methods.index', ['category' => 'Implan / Susuk']) }}" class="hover:text-rose-400 transition">Implan / Susuk 3 Tahun</a></li>
                        <li><a href="{{ route('methods.index', ['category' => 'Suntik KB']) }}" class="hover:text-rose-400 transition">Suntik KB 1 & 3 Bulan</a></li>
                        <li><a href="{{ route('methods.index', ['category' => 'Pil KB']) }}" class="hover:text-rose-400 transition">Pil Kombinasi & Mini Pil Laktasi</a></li>
                        <li><a href="{{ route('methods.index', ['category' => 'Kontrasepsi Mantap']) }}" class="hover:text-rose-400 transition">Tubektomi (MOW)</a></li>
                    </ul>
                </div>

                <!-- Col 4: Keamanan & Legal -->
                <div class="space-y-3">
                    <h3 class="text-white text-sm font-bold tracking-wider uppercase">Pusat Medis</h3>
                    <div class="text-xs text-slate-400 space-y-2">
                        <p class="leading-relaxed">
                            Informasi medis pada platform ini disusun berdasarkan kriteria kelayakan medis WHO (Medical Eligibility Criteria for Contraceptive Use) dan panduan BKKBN.
                        </p>
                        <div class="pt-2 flex items-center gap-2 text-emerald-400 font-semibold text-xs">
                            <i data-lucide="check-circle" class="w-4 h-4"></i> Data Pasien Terenkripsi
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-8 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-slate-500">
                <div>
                    &copy; {{ date('Y') }} <strong>FemCare</strong>. Seluruh Hak Cipta Dilindungi.
                </div>
                <div class="flex items-center gap-4">
                    <span class="hover:text-slate-400">Privasi Medis</span>
                    <span>•</span>
                    <span class="hover:text-slate-400">Syarat & Ketentuan Konsultasi</span>
                    <span>•</span>
                    <a href="{{ route('admin.dashboard') }}" class="text-rose-400 hover:underline">Akses Admin</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Initialize Lucide Icons & UI scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            lucide.createIcons();

            // Mobile menu toggle
            const menuBtn = document.getElementById('mobileMenuBtn');
            const menu = document.getElementById('mobileMenu');
            if (menuBtn && menu) {
                menuBtn.addEventListener('click', function () {
                    menu.classList.toggle('hidden');
                });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
