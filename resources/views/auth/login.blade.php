@extends('layouts.auth')

@section('title', 'Masuk Akun — FemCare')

@section('auth_content')
<div>
    <!-- Header -->
    <div class="mb-5">
        <h1 class="text-2xl font-bold text-slate-800 tracking-tight leading-snug">
            Selamat Datang<br>di <span class="text-[#583050]">Fem</span><span class="text-[#de5187]">Care</span>
        </h1>
        <p class="text-xs text-slate-400 mt-1 font-normal">
            Masuk untuk melanjutkan perjalananmu.
        </p>
    </div>

    <!-- Role Switcher Tabs -->
    <div class="mb-4">
        <div class="p-1 bg-slate-100/90 rounded-2xl flex items-center gap-1 border border-slate-200/70">
            <button 
                type="button" 
                onclick="selectRole('user')" 
                id="tab-user"
                class="role-tab flex-1 py-1.5 px-2 rounded-xl text-xs font-semibold flex items-center justify-center gap-1.5 transition-all cursor-pointer bg-white text-[#de5187] shadow-xs">
                <i data-lucide="user" class="w-3.5 h-3.5"></i>
                <span>Pengguna</span>
            </button>

            <button 
                type="button" 
                onclick="selectRole('expert')" 
                id="tab-expert"
                class="role-tab flex-1 py-1.5 px-2 rounded-xl text-xs font-semibold flex items-center justify-center gap-1.5 transition-all cursor-pointer text-slate-500 hover:text-purple-600">
                <i data-lucide="stethoscope" class="w-3.5 h-3.5"></i>
                <span>Dokter/Bidan</span>
            </button>

            <button 
                type="button" 
                onclick="selectRole('admin')" 
                id="tab-admin"
                class="role-tab flex-1 py-1.5 px-2 rounded-xl text-xs font-semibold flex items-center justify-center gap-1.5 transition-all cursor-pointer text-slate-500 hover:text-slate-900">
                <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                <span>Admin</span>
            </button>
        </div>

        <!-- Role Context Badge Indicator -->
        <div id="role-badge" class="mt-2 px-3 py-1.5 rounded-xl bg-rose-50/80 border border-rose-100 text-[11px] text-[#de5187] font-medium flex items-center justify-between transition-all">
            <span class="flex items-center gap-1.5" id="role-desc">
                <i data-lucide="info" class="w-3.5 h-3.5 shrink-0"></i>
                <span id="role-text">Masuk sebagai pengguna FemCare</span>
            </span>
            <span class="text-[10px] text-slate-400 font-normal">Akun terdaftar</span>
        </div>
    </div>

    <!-- Login Form -->
    <form action="{{ route('login') }}" method="POST" class="space-y-3">
        @csrf
        <input type="hidden" name="role" id="role" value="{{ old('role', $initialRole) }}">

        <!-- Email or Phone -->
        <div>
            <div class="relative flex items-center">
                <span class="absolute left-3.5 text-slate-400 pointer-events-none flex items-center justify-center">
                    <i data-lucide="mail" class="w-4 h-4 stroke-[1.8]"></i>
                </span>
                <input 
                    type="text" 
                    name="login" 
                    id="login" 
                    value="{{ old('login') }}" 
                    required 
                    autofocus
                    placeholder="Email atau No. HP"
                    class="w-full pl-10 pr-4 py-2.5 bg-white border @error('login') border-rose-300 ring-1 ring-rose-200 @else border-slate-200 @enderror rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-[#de5187] focus:ring-2 focus:ring-[#de5187]/20 transition shadow-2xs">
            </div>
            @error('login')
                <p class="text-[11px] text-rose-500 mt-1 flex items-center gap-1">
                    <i data-lucide="alert-circle" class="w-3 h-3"></i> {{ $message }}
                </p>
            @enderror
            @error('email')
                <p class="text-[11px] text-rose-500 mt-1 flex items-center gap-1">
                    <i data-lucide="alert-circle" class="w-3 h-3"></i> {{ $message }}
                </p>
            @enderror
        </div>

        <!-- Password -->
        <div>
            <div class="relative flex items-center">
                <span class="absolute left-3.5 text-slate-400 pointer-events-none flex items-center justify-center">
                    <i data-lucide="lock" class="w-4 h-4 stroke-[1.8]"></i>
                </span>
                <input 
                    type="password" 
                    name="password" 
                    id="password" 
                    required
                    placeholder="Password"
                    class="w-full pl-10 pr-10 py-2.5 bg-white border @error('password') border-rose-300 ring-1 ring-rose-200 @else border-slate-200 @enderror rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-[#de5187] focus:ring-2 focus:ring-[#de5187]/20 transition shadow-2xs">
                
                <button 
                    type="button" 
                    onclick="togglePasswordVisibility('password', this)" 
                    class="absolute right-3.5 text-slate-400 hover:text-slate-600 transition p-0.5" 
                    aria-label="Lihat Password">
                    <i data-lucide="eye" class="w-4 h-4 stroke-[1.8]"></i>
                </button>
            </div>
            @error('password')
                <p class="text-[11px] text-rose-500 mt-1 flex items-center gap-1">
                    <i data-lucide="alert-circle" class="w-3 h-3"></i> {{ $message }}
                </p>
            @enderror
            @error('role')
                <p class="text-[11px] text-rose-500 mt-1 flex items-center gap-1">
                    <i data-lucide="alert-circle" class="w-3 h-3"></i> {{ $message }}
                </p>
            @enderror
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between text-xs pt-0.5 pb-0.5">
            <label class="flex items-center gap-2 cursor-pointer select-none">
                <input 
                    type="checkbox" 
                    name="remember" 
                    id="remember" 
                    class="w-3.5 h-3.5 rounded border-slate-300 text-[#de5187] accent-[#de5187] focus:ring-[#de5187]">
                <span class="text-slate-600 text-[11.5px]">Ingat saya</span>
            </label>

            <a href="{{ route('password.request') }}" class="text-[11.5px] font-medium text-[#de5187] hover:underline">
                Lupa password?
            </a>
        </div>

        <!-- Submit Button -->
        <button 
            type="submit" 
            id="submitBtn"
            class="w-full py-2.5 px-4 bg-[#de5187] hover:bg-[#c93f73] text-white font-semibold text-xs tracking-wide rounded-xl shadow-xs hover:shadow-sm transition active:scale-[0.99] cursor-pointer flex items-center justify-center gap-1.5">
            <span>Masuk</span>
        </button>
    </form>

    <!-- Quick Demo Accounts -->
    <div class="mt-4 p-3 rounded-2xl bg-slate-50/90 border border-slate-200/80 space-y-2">
        <div class="flex items-center justify-between text-slate-600 font-semibold text-[11px]">
            <span class="flex items-center gap-1">
                <i data-lucide="sparkles" class="w-3.5 h-3.5 text-[#de5187]"></i>
                <span>Pilih Akun Demo (1-Klik):</span>
            </span>
            <span class="text-[10px] text-slate-400">Password: <code class="bg-white px-1.5 py-0.5 rounded border border-slate-200 text-[#de5187] font-mono font-bold">password</code></span>
        </div>
        <div class="grid grid-cols-3 gap-1.5">
            <button 
                type="button" 
                onclick="fillAccount('user@com', 'user')" 
                class="p-2 rounded-xl bg-white border border-slate-200 hover:border-pink-300 hover:shadow-2xs text-left transition cursor-pointer group">
                <span class="block text-[10px] font-bold text-[#de5187] flex items-center gap-1">
                    <i data-lucide="user" class="w-3 h-3"></i> Pasien
                </span>
                <span class="block text-[9.5px] text-slate-500 truncate mt-0.5 group-hover:text-slate-800">user@com</span>
            </button>
            <button 
                type="button" 
                onclick="fillAccount('dokter@com', 'expert')" 
                class="p-2 rounded-xl bg-white border border-slate-200 hover:border-purple-300 hover:shadow-2xs text-left transition cursor-pointer group">
                <span class="block text-[10px] font-bold text-purple-700 flex items-center gap-1">
                    <i data-lucide="stethoscope" class="w-3 h-3"></i> Dokter
                </span>
                <span class="block text-[9.5px] text-slate-500 truncate mt-0.5 group-hover:text-slate-800">dokter@com</span>
            </button>
            <button 
                type="button" 
                onclick="fillAccount('admin@com', 'admin')" 
                class="p-2 rounded-xl bg-white border border-slate-200 hover:border-slate-400 hover:shadow-2xs text-left transition cursor-pointer group">
                <span class="block text-[10px] font-bold text-slate-800 flex items-center gap-1">
                    <i data-lucide="shield-check" class="w-3 h-3"></i> Admin
                </span>
                <span class="block text-[9.5px] text-slate-500 truncate mt-0.5 group-hover:text-slate-800">admin@com</span>
            </button>
        </div>
    </div>

    <!-- Register Link -->
    <p class="mt-4 text-center text-xs text-slate-500 font-normal">
        Belum punya akun? 
        <a href="{{ route('register') }}" class="font-bold text-[#de5187] hover:underline ml-0.5">
            Daftar di sini
        </a>
    </p>
</div>
@endsection

@section('scripts')
<script>
    const rolesConfig = {
        user: {
            text: 'Masuk sebagai pengguna FemCare',
            btnText: 'Masuk sebagai Pengguna',
            tabClass: 'bg-white text-[#de5187] shadow-xs ring-1 ring-slate-200/50',
            badgeBg: 'bg-rose-50/80 border-rose-100 text-[#de5187]'
        },
        expert: {
            text: 'Masuk sebagai dokter atau bidan terdaftar',
            btnText: 'Masuk sebagai Dokter/Bidan',
            tabClass: 'bg-white text-purple-700 shadow-xs ring-1 ring-purple-200/50',
            badgeBg: 'bg-purple-50/80 border-purple-100 text-purple-700'
        },
        admin: {
            text: 'Masuk sebagai administrator FemCare',
            btnText: 'Masuk sebagai Admin',
            tabClass: 'bg-white text-slate-900 shadow-xs ring-1 ring-slate-300/50',
            badgeBg: 'bg-slate-100 border-slate-200 text-slate-800'
        }
    };

    let activeRole = @json(old('role', $initialRole ?? 'user'));

    function selectRole(roleKey) {
        if (!rolesConfig[roleKey]) roleKey = 'user';
        activeRole = roleKey;
        const config = rolesConfig[roleKey];

        const roleInput = document.getElementById('role');
        if (roleInput) roleInput.value = roleKey;

        const submitBtn = document.getElementById('submitBtn');
        if (submitBtn) {
            submitBtn.querySelector('span').textContent = config.btnText;
        }

        ['user', 'expert', 'admin'].forEach(r => {
            const tab = document.getElementById(`tab-${r}`);
            if (tab) {
                if (r === roleKey) {
                    tab.className = `role-tab flex-1 py-1.5 px-2 rounded-xl text-xs font-semibold flex items-center justify-center gap-1.5 transition-all cursor-pointer ${config.tabClass}`;
                } else {
                    tab.className = `role-tab flex-1 py-1.5 px-2 rounded-xl text-xs font-semibold flex items-center justify-center gap-1.5 transition-all cursor-pointer text-slate-500 hover:text-slate-800`;
                }
            }
        });

        const badge = document.getElementById('role-badge');
        const descText = document.getElementById('role-text');
        if (badge && descText) {
            badge.className = `mt-2 px-3 py-1.5 rounded-xl border text-[11px] font-medium flex items-center justify-between transition-all ${config.badgeBg}`;
            descText.textContent = config.text;
        }

        if (window.lucide) {
            lucide.createIcons();
        }
    }

    function fillAccount(email, role) {
        selectRole(role);
        const loginInput = document.getElementById('login');
        const pwInput = document.getElementById('password');
        if (loginInput) loginInput.value = email;
        if (pwInput) pwInput.value = 'password';
        if (loginInput) loginInput.focus();
    }

    document.addEventListener('DOMContentLoaded', function () {
        selectRole(activeRole);
    });
</script>
@endsection
