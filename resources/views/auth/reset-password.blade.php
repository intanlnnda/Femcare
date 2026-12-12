@extends('layouts.auth')

@section('title', 'Buat Password Baru — FemCare')

@section('auth_content')
<div>
    <!-- Header -->
    <div class="mb-5">
        <h1 class="text-2xl font-bold text-slate-800 tracking-tight leading-snug">
            Buat Password Baru
        </h1>
        <p class="text-xs text-slate-400 mt-1 leading-relaxed font-normal">
            Gunakan password yang berbeda dari sebelumnya untuk akun <span class="font-semibold text-slate-600">{{ $email ?? 'user@com' }}</span>.
        </p>
    </div>

    <!-- Form -->
    <form action="{{ route('password.update') }}" method="POST" class="space-y-3.5">
        @csrf
        <input type="hidden" name="email" value="{{ $email ?? 'user@com' }}">

        <!-- New Password -->
        <div>
            <label for="new_password" class="block text-[11px] font-medium text-slate-600 mb-1">Password Baru</label>
            <div class="relative flex items-center">
                <span class="absolute left-3.5 text-slate-400 pointer-events-none flex items-center justify-center">
                    <i data-lucide="lock" class="w-4 h-4 stroke-[1.8]"></i>
                </span>
                <input 
                    type="password" 
                    name="password" 
                    id="new_password" 
                    required 
                    autofocus
                    value="FemCare@2026!"
                    placeholder="••••••••••••"
                    class="w-full pl-10 pr-10 py-2.5 bg-white border @error('password') border-rose-300 ring-1 ring-rose-200 @else border-slate-200 @enderror rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-[#de5187] focus:ring-2 focus:ring-[#de5187]/20 transition shadow-2xs">
                <button 
                    type="button" 
                    onclick="togglePasswordVisibility('new_password', this)" 
                    class="absolute right-3.5 text-slate-400 hover:text-slate-600 transition p-0.5">
                    <i data-lucide="eye" class="w-4 h-4 stroke-[1.8]"></i>
                </button>
            </div>

            <!-- Password Strength Bar (Matching Figma screenshot) -->
            <div class="mt-2 space-y-1">
                <div class="grid grid-cols-4 gap-1.5 h-1">
                    <div class="bg-emerald-500 rounded-full h-full"></div>
                    <div class="bg-emerald-500 rounded-full h-full"></div>
                    <div class="bg-emerald-500 rounded-full h-full"></div>
                    <div class="bg-emerald-500 rounded-full h-full"></div>
                </div>
                <div class="flex items-center justify-between text-[10.5px]">
                    <span class="text-emerald-700 font-semibold">Kekuatan password: Kuat</span>
                </div>
                <div class="flex flex-wrap items-center gap-2 text-[10px] text-slate-500">
                    <span class="text-emerald-600 flex items-center gap-0.5"><i data-lucide="check" class="w-3 h-3"></i> Min. 8 Karakter</span>
                    <span class="text-emerald-600 flex items-center gap-0.5"><i data-lucide="check" class="w-3 h-3"></i> Huruf besar & kecil</span>
                    <span class="text-emerald-600 flex items-center gap-0.5"><i data-lucide="check" class="w-3 h-3"></i> Angka</span>
                </div>
            </div>
            @error('password')
                <p class="text-[11px] text-rose-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="new_password_confirmation" class="block text-[11px] font-medium text-slate-600 mb-1">Konfirmasi Password Baru</label>
            <div class="relative flex items-center">
                <span class="absolute left-3.5 text-slate-400 pointer-events-none flex items-center justify-center">
                    <i data-lucide="lock" class="w-4 h-4 stroke-[1.8]"></i>
                </span>
                <input 
                    type="password" 
                    name="password_confirmation" 
                    id="new_password_confirmation" 
                    required 
                    value="FemCare@2026!"
                    placeholder="••••••••••••"
                    class="w-full pl-10 pr-10 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-[#de5187] focus:ring-2 focus:ring-[#de5187]/20 transition shadow-2xs">
                <button 
                    type="button" 
                    onclick="togglePasswordVisibility('new_password_confirmation', this)" 
                    class="absolute right-3.5 text-slate-400 hover:text-slate-600 transition p-0.5">
                    <i data-lucide="eye" class="w-4 h-4 stroke-[1.8]"></i>
                </button>
            </div>
            <p class="text-[10.5px] text-emerald-600 mt-1 flex items-center gap-1 font-medium">
                <i data-lucide="check" class="w-3 h-3"></i> Kedua password sudah sama
            </p>
        </div>

        <!-- Alert disclaimer box (Pinkish tint matching Figma) -->
        <div class="p-3 bg-[#fdf0f3] border border-[#fbdbe3] rounded-xl text-[11px] text-[#8c3b52] leading-relaxed flex items-start gap-2">
            <i data-lucide="info" class="w-4 h-4 text-[#de5187] shrink-0 mt-0.5"></i>
            <div>
                Jangan gunakan nama atau tanggal lahir. Jangan bagikan password kepada siapa pun.
            </div>
        </div>

        <!-- Submit Button -->
        <button 
            type="submit" 
            class="w-full py-2.5 px-4 bg-[#de5187] hover:bg-[#c93f73] text-white font-semibold text-xs tracking-wide rounded-xl shadow-xs hover:shadow transition active:scale-[0.99] cursor-pointer">
            Simpan Password Baru
        </button>
    </form>

    <!-- Back to Login -->
    <div class="mt-4 text-center">
        <a href="{{ route('login') }}" class="inline-flex items-center gap-1 text-xs text-slate-500 hover:text-slate-800 font-medium transition">
            <span>&larr;</span> Kembali ke Login
        </a>
    </div>
</div>
@endsection
