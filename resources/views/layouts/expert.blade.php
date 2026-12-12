<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Tenaga Medis — FemCare')</title>
    <meta name="description" content="Dashboard dokter dan bidan FemCare untuk mengelola jadwal konsultasi pasien.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f8fafc] font-sans text-slate-800 antialiased">
    <div id="expertBackdrop" class="fixed inset-0 z-40 hidden bg-slate-950/40 backdrop-blur-sm lg:hidden" onclick="toggleExpertSidebar()"></div>
    <div class="min-h-screen lg:flex">
        <aside id="expertSidebar" class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col border-r border-[#f5d8e3] bg-[#fdf1f5] transition-transform duration-300 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0">
            <div class="flex h-20 items-center justify-between gap-2 px-6">
                <a href="{{ route('expert.dashboard') }}" class="flex flex-col min-w-0">
                    <x-femcare-logo />
                    <p class="mt-1.5 w-fit rounded-full bg-[#f8dce7] px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-[0.12em] text-[#a73664]">Ruang Bidan</p>
                </a>
                <button type="button" class="ml-auto rounded-lg p-2 text-slate-400 hover:bg-white/70 lg:hidden" onclick="toggleExpertSidebar()" aria-label="Tutup menu">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <nav class="flex-1 space-y-1.5 overflow-y-auto px-4 py-3">
                <a href="{{ route('expert.dashboard') }}" @class([
                    'flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition',
                    'bg-[#c53b73] font-bold text-white shadow-sm shadow-[#c53b73]/20' => request()->routeIs('expert.dashboard'),
                    'font-medium text-slate-600 hover:bg-[#f9e3ec] hover:text-[#a73664]' => ! request()->routeIs('expert.dashboard'),
                ])>
                    <i data-lucide="layout-dashboard" class="h-4 w-4 shrink-0"></i>
                    Beranda
                </a>
                <a href="{{ route('expert.schedule') }}" @class([
                    'flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition',
                    'bg-[#c53b73] font-bold text-white shadow-sm shadow-[#c53b73]/20' => request()->routeIs('expert.schedule'),
                    'font-medium text-slate-600 hover:bg-[#f9e3ec] hover:text-[#a73664]' => ! request()->routeIs('expert.schedule'),
                ])>
                    <i data-lucide="calendar-days" class="h-4 w-4 shrink-0"></i>
                    Jadwal Praktik
                </a>
                <a href="{{ route('expert.bookings') }}" @class([
                    'flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition',
                    'bg-[#c53b73] font-bold text-white shadow-sm shadow-[#c53b73]/20' => request()->routeIs('expert.bookings'),
                    'font-medium text-slate-600 hover:bg-[#f9e3ec] hover:text-[#a73664]' => ! request()->routeIs('expert.bookings'),
                ])>
                    <i data-lucide="notebook-tabs" class="h-4 w-4 shrink-0"></i>
                    Booking Konsultasi
                </a>
                <a href="{{ route('expert.consultations') }}" @class([
                    'flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition',
                    'bg-[#c53b73] font-bold text-white shadow-sm shadow-[#c53b73]/20' => request()->routeIs('expert.consultations', 'expert.bookings.show'),
                    'font-medium text-slate-600 hover:bg-[#f9e3ec] hover:text-[#a73664]' => ! request()->routeIs('expert.consultations', 'expert.bookings.show'),
                ])>
                    <i data-lucide="notebook-pen" class="h-4 w-4 shrink-0"></i>
                    Konsultasi &amp; Detail Pasien
                </a>
                <a href="{{ route('expert.patients') }}" @class([
                    'flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition',
                    'bg-[#c53b73] font-bold text-white shadow-sm shadow-[#c53b73]/20' => request()->routeIs('expert.patients'),
                    'font-medium text-slate-600 hover:bg-[#f9e3ec] hover:text-[#a73664]' => ! request()->routeIs('expert.patients'),
                ])>
                    <i data-lucide="users-round" class="h-4 w-4 shrink-0"></i>
                    Pasien Saya
                </a>
                <a href="{{ route('expert.medical-records') }}" @class([
                    'flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition',
                    'bg-[#c53b73] font-bold text-white shadow-sm shadow-[#c53b73]/20' => request()->routeIs('expert.medical-records*'),
                    'font-medium text-slate-600 hover:bg-[#f9e3ec] hover:text-[#a73664]' => ! request()->routeIs('expert.medical-records*'),
                ])>
                    <i data-lucide="file-check-2" class="h-4 w-4 shrink-0"></i>
                    Validasi Informasi Medis
                </a>
            </nav>

            <div class="space-y-3 p-4">
                <div class="rounded-2xl border border-[#f5d8e3] bg-white p-4 shadow-2xs">
                    <p class="text-xs font-bold text-slate-800">Privasi Pasien Terjaga</p>
                    <p class="mt-1 text-[11px] leading-relaxed text-slate-500">Anda hanya bisa melihat pasien yang membuat janji konsultasi dengan Anda.</p>
                </div>
                <div class="flex items-center gap-3 rounded-2xl border border-[#f5d8e3] bg-white/80 p-3">
                    @if($expert?->photo_url)
                        <img src="{{ $expert->photo_url }}" alt="" class="h-9 w-9 rounded-xl object-cover" onerror="this.hidden = true; this.nextElementSibling.hidden = false">
                        <span hidden class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#f8dce7] text-[#c53b73]">
                            <i data-lucide="user-round" class="h-4 w-4"></i>
                        </span>
                    @else
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#f8dce7] text-[#c53b73]">
                            <i data-lucide="user-round" class="h-4 w-4"></i>
                        </span>
                    @endif
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-xs font-bold text-slate-800">{{ Auth::user()->name }}</p>
                        <p class="truncate text-[11px] text-slate-500">{{ $expert?->role_type ?? 'Tenaga Medis' }}</p>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl border border-[#f0c7d8] bg-white px-4 py-2.5 text-xs font-bold text-[#a73664] transition hover:bg-[#fdf1f5] cursor-pointer">
                        <i data-lucide="log-out" class="h-4 w-4"></i>
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex min-h-screen min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-30 flex items-center justify-between gap-4 border-b border-rose-100 bg-white/95 px-4 py-3 backdrop-blur sm:px-7">
                <div class="flex min-w-0 items-center gap-3">
                    <button type="button" class="rounded-xl p-2 text-slate-500 hover:bg-slate-100 lg:hidden" onclick="toggleExpertSidebar()" aria-label="Buka menu">
                        <i data-lucide="menu" class="h-5 w-5"></i>
                    </button>
                    <div class="min-w-0">
                        <h1 class="truncate text-base font-bold text-slate-800 sm:text-lg">@yield('page_title', 'Dashboard Tenaga Medis')</h1>
                        <p class="hidden text-xs text-slate-500 sm:block">Kelola konsultasi dan jadwal praktik FemCare</p>
                    </div>
                </div>
                <div class="flex shrink-0 items-center gap-2">
                    <span class="hidden items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-[11px] font-semibold text-emerald-700 sm:inline-flex">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                        Tenaga Medis
                    </span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-[#de5187] px-3 py-2 text-xs font-bold text-white transition hover:bg-[#c93f73] sm:px-4">
                            <i data-lucide="log-out" class="h-4 w-4"></i>
                            <span class="hidden sm:inline">Logout</span>
                        </button>
                    </form>
                </div>
            </header>

            @if(session('success') || $errors->any())
                <div class="space-y-2 px-4 pt-4 sm:px-7">
                    @if(session('success'))
                        <div class="flex items-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-xs font-semibold text-emerald-800">
                            <i data-lucide="circle-check" class="h-4 w-4 shrink-0"></i>
                            {{ session('success') }}
                        </div>
                    @endif
                    @if($errors->any())
                        <div class="rounded-xl border border-rose-200 bg-rose-50 p-3 text-xs text-rose-800">
                            @foreach($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif

            <main class="w-full flex-1 p-4 sm:p-7">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            lucide.createIcons();
        });

        function toggleExpertSidebar() {
            document.getElementById('expertSidebar').classList.toggle('-translate-x-full');
            document.getElementById('expertBackdrop').classList.toggle('hidden');
        }
    </script>
    @stack('scripts')
</body>
</html>
