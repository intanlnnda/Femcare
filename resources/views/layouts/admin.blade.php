<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel — FemCare')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#fff9fb] text-slate-800 antialiased">

    <div id="adminBackdrop" class="fixed inset-0 z-40 hidden bg-slate-950/40 backdrop-blur-sm lg:hidden" onclick="toggleAdminSidebar()"></div>
    <div class="min-h-screen lg:flex">
    <aside id="adminSidebar" class="fixed inset-y-0 left-0 z-50 flex w-60 -translate-x-full flex-col border-r border-rose-100 bg-white text-slate-600 transition-transform duration-300 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0">
        <!-- Logo -->
        <div class="flex h-20 items-center justify-between gap-2 border-b border-rose-100 bg-white px-6">
            <a href="{{ route('admin.dashboard') }}" class="flex flex-col min-w-0">
                <x-femcare-logo />
                <span class="mt-1 w-fit rounded-full bg-[#fcedf2] px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-widest text-[#b84365]">Ruang Admin</span>
            </a>
            <button type="button" class="ml-auto rounded-lg p-2 text-slate-400 hover:bg-slate-100 lg:hidden" onclick="toggleAdminSidebar()" aria-label="Tutup menu">
                <i data-lucide="x" class="h-5 w-5"></i>
            </button>
        </div>

        <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4">
            @php($adminMenu = [
                ['label' => 'Beranda', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'icon' => 'house'],
                ['label' => 'Manajemen Pengguna', 'route' => 'admin.users', 'active' => 'admin.users*', 'icon' => 'users-round'],
                ['label' => 'Konten Edukasi', 'route' => 'admin.content', 'active' => 'admin.content*', 'icon' => 'book-open-text'],
                ['label' => 'Smart KB', 'route' => 'admin.smart-kb', 'active' => 'admin.smart-kb*', 'icon' => 'brain'],
                ['label' => 'Perbandingan Metode KB', 'route' => 'admin.comparison', 'active' => 'admin.comparison', 'icon' => 'arrow-left-right'],
                ['label' => 'Kuis Edukasi', 'route' => 'admin.quizzes', 'active' => 'admin.quizzes*', 'icon' => 'clipboard-check'],
                ['label' => 'Jadwal Konsultasi', 'route' => 'admin.bookings', 'active' => 'admin.bookings*', 'icon' => 'calendar-days'],
                ['label' => 'Data Bidan', 'route' => 'admin.experts', 'active' => 'admin.experts*', 'icon' => 'user-round-check'],
                ['label' => 'Notifikasi', 'route' => 'admin.notifications', 'active' => 'admin.notifications*', 'icon' => 'bell-ring'],
                ['label' => 'Laporan', 'route' => 'admin.reports', 'active' => 'admin.reports', 'icon' => 'file-chart-column'],
                ['label' => 'Statistik', 'route' => 'admin.statistics', 'active' => 'admin.statistics', 'icon' => 'chart-no-axes-column-increasing'],
                ['label' => 'Pengaturan Sistem', 'route' => 'admin.settings', 'active' => 'admin.settings', 'icon' => 'settings-2'],
            ])

            @foreach($adminMenu as $item)
                <a href="{{ route($item['route']) }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs($item['active']) ? 'bg-[#de5187] text-white shadow-sm' : 'text-slate-600 hover:bg-rose-50 hover:text-[#b84365]' }}">
                    <i data-lucide="{{ $item['icon'] }}" class="h-4 w-4 shrink-0"></i>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <div class="space-y-3 border-t border-rose-100 p-4">
            <div class="rounded-2xl border border-rose-100 bg-rose-50/70 p-3">
                <div class="flex items-center gap-2 text-xs font-bold text-[#583050]">
                    <i data-lucide="shield-check" class="h-4 w-4 text-[#de5187]"></i>
                    Kelola dengan aman
                </div>
                <p class="mt-1 text-[10px] leading-relaxed text-slate-500">Jaga kerahasiaan data kesehatan dan akses akun admin Anda.</p>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-[#b84365] transition hover:bg-rose-50">
                    <i data-lucide="log-out" class="h-4 w-4"></i>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Admin Content Area -->
    <div class="flex min-h-screen min-w-0 flex-1 flex-col">
        <!-- Top Bar -->
        <header class="sticky top-0 z-30 flex min-h-18 items-center justify-between gap-3 border-b border-slate-200 bg-white px-4 shadow-xs sm:px-8">
            <div class="flex min-w-0 items-center gap-3">
                <button type="button" class="rounded-xl p-2 text-slate-500 hover:bg-slate-100 lg:hidden" onclick="toggleAdminSidebar()" aria-label="Buka menu">
                    <i data-lucide="menu" class="h-5 w-5"></i>
                </button>
                <div class="min-w-0">
                    <p class="text-xs font-medium text-slate-500">FemCare Admin <span class="px-1 text-slate-300">/</span> <span class="font-semibold text-slate-700">@yield('page_title', 'Beranda')</span></p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <span class="hidden text-xs font-medium text-slate-500 sm:inline">{{ now()->isoFormat('dddd, D MMMM Y') }}</span>
                <a href="{{ route('admin.notifications') }}" aria-label="Buka notifikasi" class="rounded-full p-2 text-slate-500 transition hover:bg-rose-50 hover:text-[#de5187]">
                    <i data-lucide="bell" class="h-4 w-4"></i>
                </a>
                <div class="flex items-center gap-2 border-l border-slate-200 pl-3">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#fcedf2] text-xs font-bold text-[#b84365]">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </span>
                    <span class="hidden text-xs font-semibold text-slate-700 sm:inline">{{ Auth::user()->name }}</span>
                </div>
            </div>
        </header>

        <!-- Flash messages -->
        <div class="p-6 pb-0">
            @if(session('success'))
                <div class="flex items-center gap-3 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm mb-4">
                    <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600 shrink-0"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error') || $errors->any())
                <div class="flex items-center gap-3 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm mb-4">
                    <i data-lucide="alert-triangle" class="w-5 h-5 text-rose-600 shrink-0"></i>
                    <div>
                        @if(session('error'))
                            <span>{{ session('error') }}</span>
                        @else
                            <ul class="list-disc list-inside">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        <main class="flex-1 p-4 sm:p-8">
            @yield('content')
        </main>
    </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            lucide.createIcons();
        });

        function toggleAdminSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('adminBackdrop');
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }
    </script>
    @stack('scripts')
</body>
</html>
