<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Masuk Akun — FemCare')</title>
    <meta name="description" content="FemCare — Sahabat Cerdas Edukasi & Pengingat KB untuk Perempuan Indonesia.">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Outfit', 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>
<body class="min-h-screen bg-[#eef1f5] text-slate-800 antialiased flex flex-col justify-between py-6 px-4 sm:px-6">

    <!-- Top floating navigation bar -->
    <header class="w-full max-w-[900px] mx-auto flex items-center justify-between py-2 text-xs">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-slate-500 hover:text-[#de5187] font-semibold transition group">
            <i data-lucide="arrow-left" class="w-4 h-4 group-hover:-translate-x-0.5 transition-transform"></i>
            <span>Kembali ke Beranda</span>
        </a>

        @auth
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-[11px] font-semibold text-slate-600 transition hover:border-rose-200 hover:bg-rose-50 hover:text-[#b84365]">
                    <i data-lucide="log-out" class="h-3.5 w-3.5"></i>
                    Logout
                </button>
            </form>
        @endauth
    </header>

    <!-- Main Card Container -->
    <main class="w-full max-w-[900px] mx-auto my-auto bg-white rounded-[28px] sm:rounded-[32px] shadow-[0_20px_50px_rgba(20,24,38,0.06)] border border-slate-200/70 overflow-hidden">
        <div class="grid grid-cols-1 md:grid-cols-2 min-h-[540px]">

            <!-- Left Column: Shared Brand & Illustration (Figma Design) -->
            <div class="bg-[#fcedf2] p-8 sm:p-10 lg:p-12 flex flex-col justify-between relative overflow-hidden select-none">
                <!-- Top Brand Header -->
                <div class="z-10">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 group">
                        <!-- Floral Petal Mark Icon -->
                        <div class="w-7 h-7 flex items-center justify-center text-[#de5187]">
                            <svg class="w-7 h-7" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M14 16 C14 7.5 21 1.5 27 1.5 C29 8 23 15 14 16 Z" fill="#de5187" />
                                <path d="M14 16 C5.5 14 -0.5 21 -0.5 27 C6 29 13 23 14 16 Z" fill="#de5187" />
                                <path d="M14 16 C16 23.5 22.5 30 29 28 C30 21.5 23.5 15 14 16 Z" fill="#de5187" />
                            </svg>
                        </div>
                        <!-- Logo Typography: Fem in dark purple, Care in vibrant rose -->
                        <span class="text-2xl font-extrabold tracking-tight">
                            <span class="text-[#583050]">Fem</span><span class="text-[#de5187]">Care</span>
                        </span>
                    </a>

                    <div class="mt-5 space-y-1.5">
                        <h2 class="text-[12.5px] font-bold text-slate-800 tracking-tight">
                            Sehat Hari Ini, Pilihan Lebih Baik Nanti
                        </h2>
                        <p class="text-[11.5px] leading-relaxed text-slate-500 max-w-[280px]">
                            Temukan informasi, pilih KB yang tepat, dan rawat kesehatan bersama FemCare.
                        </p>
                    </div>
                </div>

                <!-- Bottom Serene Woman Illustration -->
                <div class="mt-8 flex justify-center items-end relative">
                    <img src="{{ asset('images/auth-woman-hero.png') }}" alt="FemCare Sehat & Tenang" class="w-full max-w-[310px] object-contain pointer-events-none select-none">
                </div>
            </div>

            <!-- Right Column: Specific Page Form Content -->
            <div class="p-8 sm:p-10 lg:p-12 flex flex-col justify-center bg-white">
                <!-- Alerts / Flash Messages -->
                @if (session('success'))
                    <div class="mb-5 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-center gap-2">
                        <i data-lucide="check-circle" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-5 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs flex items-center gap-2">
                        <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600 shrink-0"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @yield('auth_content')
            </div>

        </div>
    </main>

    <!-- Footer Copyright -->
    <footer class="w-full max-w-[900px] mx-auto text-center py-2 text-[11px] text-slate-400">
        &copy; {{ date('Y') }} FemCare Indonesia. Sahabat Edukasi & Pengingat KB Terpercaya.
    </footer>

    <script>
        lucide.createIcons();

        function togglePasswordVisibility(inputId, btnEl) {
            const input = document.getElementById(inputId);
            if (!input) return;
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            
            // Toggle eye icon
            const icon = btnEl.querySelector('i');
            if (icon) {
                icon.setAttribute('data-lucide', isPassword ? 'eye-off' : 'eye');
                lucide.createIcons();
            }
        }
    </script>
    @yield('scripts')
</body>
</html>
