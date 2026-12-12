<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'FemCare — Sahabat Cerdas KB')</title>
    <meta name="description" content="FemCare — Sahabat Cerdas Edukasi & Pengingat KB untuk Perempuan Indonesia.">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            background-color: #fafbfc;
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Outfit', 'Plus Jakarta Sans', sans-serif;
        }
        .sidebar-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 9px 14px;
            border-radius: 14px;
            font-size: 13px;
            font-weight: 600;
            color: #64748b;
            text-decoration: none;
            transition: all 0.2s ease;
            cursor: pointer;
        }
        .sidebar-item:hover {
            color: #de5187;
            background-color: #fdf2f6;
        }
        .sidebar-item.active {
            background-color: #de5187;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(222, 81, 135, 0.28);
        }
        .sidebar-item.active svg,
        .sidebar-item.active i {
            color: #ffffff !important;
            stroke: #ffffff !important;
        }
    </style>
</head>
<body class="bg-[#fafbfc] text-slate-800 antialiased min-h-screen flex selection:bg-[#de5187] selection:text-white">

    <!-- Mobile Backdrop -->
    <div id="mobileBackdrop" class="fixed inset-0 z-40 bg-slate-900/40 backdrop-blur-xs lg:hidden hidden" onclick="toggleMobileSidebar()"></div>

    <!-- Left Sidebar (Matching Figma Design) -->
    <aside id="mainSidebar" class="fixed inset-y-0 left-0 z-50 w-60 bg-white border-r border-slate-200/80 flex flex-col shrink-0 transition-transform duration-300 -translate-x-full lg:translate-x-0 lg:static lg:h-screen lg:sticky lg:top-0 shadow-xs">
        
        <!-- Sidebar Brand Header -->
        <div class="h-18 px-6 flex items-center justify-between border-b border-slate-100 bg-white">
            <a href="{{ route('dashboard') }}" class="group inline-flex items-center">
                <x-femcare-logo />
            </a>
            <button onclick="toggleMobileSidebar()" class="lg:hidden text-slate-400 hover:text-slate-600 p-1 rounded-lg">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <!-- Sidebar Navigation Menu (Matching Figma Menu Order) -->
        <div class="flex-1 space-y-1 overflow-y-auto px-3 py-4">
            
            <!-- 1. Beranda -->
            <a href="{{ route('dashboard') }}" class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i data-lucide="home" class="w-4 h-4 shrink-0"></i>
                <span>Beranda</span>
            </a>

            <!-- 2. Smart KB -->
            <a href="{{ route('assessment.index') }}" class="sidebar-item {{ request()->routeIs('assessment.*') ? 'active' : '' }}">
                <i data-lucide="shield" class="w-4 h-4 shrink-0"></i>
                <span>Smart KB</span>
            </a>

            <!-- 3. Informasi KB -->
            <a href="{{ route('methods.index') }}" class="sidebar-item {{ request()->routeIs('methods.*') ? 'active' : '' }}">
                <i data-lucide="book-open" class="w-4 h-4 shrink-0"></i>
                <span>Informasi KB</span>
            </a>

            <!-- 4. Quiz KB -->
            <a href="{{ route('quiz.index') }}" class="sidebar-item {{ request()->routeIs('quiz.*') ? 'active' : '' }}">
                <i data-lucide="help-circle" class="w-4 h-4 shrink-0"></i>
                <span>Quiz KB</span>
            </a>

            <!-- 5. Jadwal & Reminder -->
            <a href="{{ route('schedules.index') }}" class="sidebar-item {{ request()->routeIs('schedules.*') ? 'active' : '' }}">
                <i data-lucide="calendar" class="w-4 h-4 shrink-0"></i>
                <span>Jadwal & Reminder</span>
            </a>

            <!-- 6. Konsultasi -->
            <a href="{{ route('consultation.index') }}" class="sidebar-item {{ request()->routeIs('consultation.*') ? 'active' : '' }}">
                <i data-lucide="stethoscope" class="w-4 h-4 shrink-0"></i>
                <span>Konsultasi</span>
            </a>

            <!-- 7. Riwayat -->
            <a href="{{ route('history.index') }}" class="sidebar-item {{ request()->routeIs('history.*') ? 'active' : '' }}">
                <i data-lucide="history" class="w-4 h-4 shrink-0"></i>
                <span>Riwayat</span>
            </a>
        </div>

        <!-- Sidebar Bottom: Settings & Logout -->
        <div class="p-3 border-t border-slate-100 bg-white space-y-1">
            <a href="{{ route('profile.edit') }}" class="sidebar-item {{ request()->routeIs('profile.*') ? 'active' : '' }}" title="Pengaturan Akun">
                <i data-lucide="settings" class="w-4 h-4 shrink-0"></i>
                <span>Pengaturan</span>
            </a>

            <div class="pt-1 border-t border-slate-100/60">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full sidebar-item text-rose-500 hover:text-rose-600 hover:bg-rose-50 cursor-pointer">
                        <i data-lucide="log-out" class="w-4 h-4 shrink-0"></i>
                        <span>Keluar Akun</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0 min-h-screen">
        
        <!-- Top App Bar (Matching Figma Header) -->
        <header class="bg-white border-b border-slate-200/80 sticky top-0 z-30 px-5 sm:px-8 py-3">
            <div class="flex items-center justify-between gap-4">
                
                <!-- Left: Mobile Toggle & Search Input -->
                <div class="flex items-center gap-3 flex-1 max-w-md">
                    <button id="mobileMenuToggle" onclick="toggleMobileSidebar()" class="lg:hidden p-1.5 rounded-xl text-slate-500 hover:text-slate-700 hover:bg-slate-100">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>

                    <!-- Search Input Pill (Figma) -->
                    <form action="{{ route('methods.index') }}" method="GET" class="relative w-full">
                        <i data-lucide="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                        <input type="search" name="search" value="{{ request('search') }}" aria-label="Cari informasi KB" placeholder="Cari informasi KB..." class="w-full rounded-full border border-slate-200 bg-slate-50/70 py-2 pl-9 pr-4 text-xs text-slate-700 placeholder-slate-400 shadow-2xs transition-all focus:border-[#de5187] focus:bg-white focus:outline-none">
                    </form>
                </div>

                <!-- Right: Notification Bell & User Profile Dropdown -->
                <div class="flex items-center gap-3 shrink-0">
                    
                    <!-- Notification Bell -->
                    <a href="{{ route('notifications.index') }}" aria-label="Lihat notifikasi" class="relative rounded-full p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-600">
                        <i data-lucide="bell" class="w-4 h-4"></i>
                    </a>

                    <!-- User Profile Dropdown -->
                    <a href="{{ route('profile.edit') }}" class="relative flex items-center gap-2 border-l border-slate-200/80 pl-2">
                        <div class="w-8 h-8 rounded-full overflow-hidden border border-[#de5187]/20 shrink-0 shadow-2xs bg-rose-50 flex items-center justify-center">
                            @if(Auth::check() && Auth::user()->avatar)
                                <img src="{{ Auth::user()->avatar }}" alt="{{ Auth::user()->name }}" class="w-full h-full object-cover">
                            @else
                                <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=120&h=120&q=80" alt="Avatar" class="w-full h-full object-cover">
                            @endif
                        </a>
                        <span class="text-xs font-bold text-slate-700 hidden sm:inline">
                            {{ Auth::check() ? Auth::user()->name : 'Michel' }}
                        </span>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400"></i>
                    </div>
                </div>
            </div>
        </header>

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="max-w-6xl mx-auto w-full px-5 sm:px-8 mt-4">
                <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center justify-between shadow-2xs">
                    <span class="flex items-center gap-2">
                        <i data-lucide="check-circle" class="w-4 h-4 text-emerald-600"></i>
                        {{ session('success') }}
                    </span>
                    <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">&times;</button>
                </div>
            </div>
        @endif

        <!-- Main Body Content Slot -->
        <main class="flex-1 p-5 sm:p-8">
            @yield('content')
        </main>
    </div>

    <!-- Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.lucide) {
                lucide.createIcons();
            }
        });

        function toggleMobileSidebar() {
            const sidebar = document.getElementById('mainSidebar');
            const backdrop = document.getElementById('mobileBackdrop');
            if (sidebar.classList.contains('-translate-x-full')) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }
        }
    </script>
    @yield('scripts')
</body>
</html>
