@extends('layouts.auth')

@section('title', 'Buat Akun Baru — FemCare')

@section('auth_content')
<div>
    <!-- Header -->
    <div class="mb-5">
        <h1 class="text-2xl font-bold text-slate-800 tracking-tight leading-snug">
            Buat Akun Baru
        </h1>
        <p class="text-xs text-slate-400 mt-1 font-normal">
            Daftar dan mulai perjalanan kesehatan reproduksimu bersama FemCare.
        </p>
    </div>

    <!-- Register Form -->
    <form action="{{ route('register') }}" method="POST" class="space-y-3">
        @csrf

        <!-- Full Name -->
        <div>
            <label for="name" class="block text-[11px] font-medium text-slate-600 mb-1">Nama lengkap</label>
            <input 
                type="text" 
                name="name" 
                id="name" 
                value="{{ old('name', 'Michel') }}" 
                required 
                autofocus
                placeholder="Michel"
                class="w-full px-3.5 py-2 bg-white border @error('name') border-rose-300 ring-1 ring-rose-200 @else border-slate-200 @enderror rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-[#de5187] focus:ring-2 focus:ring-[#de5187]/20 transition shadow-2xs">
            @error('name')
                <p class="text-[11px] text-rose-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="block text-[11px] font-medium text-slate-600 mb-1">Email</label>
            <div class="relative flex items-center">
                <span class="absolute left-3.5 text-slate-400 pointer-events-none flex items-center justify-center">
                    <i data-lucide="mail" class="w-4 h-4 stroke-[1.8]"></i>
                </span>
                <input 
                    type="email" 
                    name="email" 
                    id="email" 
                    value="{{ old('email', 'user@com') }}" 
                    required 
                    placeholder="user@com"
                    class="w-full pl-10 pr-3.5 py-2 bg-white border @error('email') border-rose-300 ring-1 ring-rose-200 @else border-slate-200 @enderror rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-[#de5187] focus:ring-2 focus:ring-[#de5187]/20 transition shadow-2xs">
            </div>
            <p class="text-[10.5px] text-slate-400 mt-1">Gunakan email aktif untuk verifikasi akun.</p>
            @error('email')
                <p class="text-[11px] text-rose-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div>
            <label for="reg_password" class="block text-[11px] font-medium text-slate-600 mb-1">Password</label>
            <div class="relative flex items-center">
                <span class="absolute left-3.5 text-slate-400 pointer-events-none flex items-center justify-center">
                    <i data-lucide="lock" class="w-4 h-4 stroke-[1.8]"></i>
                </span>
                <input 
                    type="password" 
                    name="password" 
                    id="reg_password" 
                    required 
                    placeholder="••••••••••••"
                    class="w-full pl-10 pr-10 py-2 bg-white border @error('password') border-rose-300 ring-1 ring-rose-200 @else border-slate-200 @enderror rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-[#de5187] focus:ring-2 focus:ring-[#de5187]/20 transition shadow-2xs">
                <button 
                    type="button" 
                    onclick="togglePasswordVisibility('reg_password', this)" 
                    class="absolute right-3.5 text-slate-400 hover:text-slate-600 transition p-0.5">
                    <i data-lucide="eye" class="w-4 h-4 stroke-[1.8]"></i>
                </button>
            </div>
            <p class="text-[10.5px] text-slate-400 mt-1">Min. 8 karakter, gabungkan huruf dan angka.</p>
            @error('password')
                <p class="text-[11px] text-rose-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password Confirmation -->
        <div>
            <label for="password_confirmation" class="block text-[11px] font-medium text-slate-600 mb-1">Konfirmasi Password</label>
            <div class="relative flex items-center">
                <span class="absolute left-3.5 text-slate-400 pointer-events-none flex items-center justify-center">
                    <i data-lucide="lock" class="w-4 h-4 stroke-[1.8]"></i>
                </span>
                <input 
                    type="password" 
                    name="password_confirmation" 
                    id="password_confirmation" 
                    required 
                    placeholder="••••••••••••"
                    class="w-full pl-10 pr-10 py-2 bg-white border border-slate-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-[#de5187] focus:ring-2 focus:ring-[#de5187]/20 transition shadow-2xs">
                <button 
                    type="button" 
                    onclick="togglePasswordVisibility('password_confirmation', this)" 
                    class="absolute right-3.5 text-slate-400 hover:text-slate-600 transition p-0.5">
                    <i data-lucide="eye" class="w-4 h-4 stroke-[1.8]"></i>
                </button>
            </div>
            <p class="text-[10.5px] text-emerald-600 mt-1 flex items-center gap-1 font-medium">
                <i data-lucide="check" class="w-3 h-3"></i> Password sesuai
            </p>
        </div>

        <!-- Terms Agreement Checkbox -->
        <div class="pt-1">
            <label class="flex items-start gap-2 cursor-pointer select-none">
                <input 
                    type="checkbox" 
                    name="terms" 
                    id="terms" 
                    value="1" 
                    checked 
                    required
                    class="w-3.5 h-3.5 mt-0.5 rounded border-slate-300 text-[#de5187] accent-[#de5187] focus:ring-[#de5187]">
                <span class="text-[11px] text-slate-600 leading-tight">
                    Saya menyetujui <a href="#" class="text-[#de5187] hover:underline font-medium">Syarat dan Ketentuan</a> serta <a href="#" class="text-[#de5187] hover:underline font-medium">Kebijakan Privasi</a>.
                </span>
            </label>
            @error('terms')
                <p class="text-[11px] text-rose-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Submit Button -->
        <button 
            type="submit" 
            class="w-full py-2.5 px-4 bg-[#de5187] hover:bg-[#c93f73] text-white font-semibold text-xs tracking-wide rounded-xl shadow-xs hover:shadow transition active:scale-[0.99] mt-2 cursor-pointer">
            Daftar
        </button>
    </form>

    <!-- Login Link -->
    <p class="mt-4 text-center text-xs text-slate-500 font-normal">
        Sudah punya akun? 
        <a href="{{ route('login') }}" class="font-bold text-[#de5187] hover:underline ml-0.5">
            Masuk
        </a>
    </p>
</div>
@endsection
