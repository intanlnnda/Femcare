@extends('layouts.auth')

@section('title', 'Lupa Password — FemCare')

@section('auth_content')
<div>
    <!-- Header -->
    <div class="mb-5">
        <h1 class="text-2xl font-bold text-slate-800 tracking-tight leading-snug">
            Lupa Password?
        </h1>
        <p class="text-xs text-slate-400 mt-1.5 leading-relaxed font-normal">
            Tidak apa-apa. Masukkan email akunmu untuk meminta tautan reset password.
        </p>
    </div>

    <!-- Form -->
    <form action="{{ route('password.email') }}" method="POST" class="space-y-3.5">
        @csrf

        <!-- Email -->
        <div>
            <label for="email" class="block text-[11px] font-medium text-slate-600 mb-1">Email terdaftar</label>
            <div class="relative flex items-center">
                <span class="absolute left-3.5 text-slate-400 pointer-events-none flex items-center justify-center">
                    <i data-lucide="mail" class="w-4 h-4 stroke-[1.8]"></i>
                </span>
                <input 
                    type="email" 
                    name="email" 
                    id="email" 
                    value="{{ old('email', session('email_sent', 'user@com')) }}" 
                    required 
                    autofocus
                    placeholder="user@com"
                    class="w-full pl-10 pr-3.5 py-2.5 bg-white border @error('email') border-rose-300 ring-1 ring-rose-200 @else border-slate-200 @enderror rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-[#de5187] focus:ring-2 focus:ring-[#de5187]/20 transition shadow-2xs">
            </div>
            <p class="text-[10.5px] text-slate-400 mt-1">
                Masukkan email dengan format yang benar, misalnya: nama@gmail.com
            </p>
            @error('email')
                <p class="text-[11px] text-rose-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Submit Button -->
        <button 
            type="submit" 
            class="w-full py-2.5 px-4 bg-[#de5187] hover:bg-[#c93f73] text-white font-semibold text-xs tracking-wide rounded-xl shadow-xs hover:shadow transition active:scale-[0.99] cursor-pointer">
            Kirim Tautan Reset
        </button>
    </form>

    <!-- Info Box (Greenish matching Figma screenshot) -->
    <div class="mt-4 p-3 bg-[#eefaf3] border border-[#d2f2df] rounded-xl text-[11px] text-[#1e6b45] leading-relaxed flex items-start gap-2">
        <i data-lucide="check-circle" class="w-4 h-4 text-[#1e8a52] shrink-0 mt-0.5"></i>
        <div>
            Jika email terdaftar, tautan reset akan dikirim. Periksa kotak masuk dan folder spam.
        </div>
    </div>

    <!-- Interactive Simulation Quick Link to Step 2 (Reset Password) -->
    <div class="mt-3 text-center">
        <a href="{{ route('password.reset', ['email' => 'user@com']) }}" class="text-[11px] text-[#de5187] hover:underline font-medium inline-flex items-center gap-1">
            <i data-lucide="arrow-right-circle" class="w-3.5 h-3.5"></i> Lanjut ke halaman Buat Password Baru (Simulasi Demo)
        </a>
    </div>

    <!-- Resend & Back link -->
    <div class="mt-4 text-center space-y-2">
        <p class="text-[11px] text-slate-400">
            Belum menerima email? <span class="text-slate-600 font-medium cursor-pointer hover:underline">Kirim ulang setelah 60 detik.</span>
        </p>

        <div class="pt-1">
            <a href="{{ route('login') }}" class="inline-flex items-center gap-1 text-xs text-slate-500 hover:text-slate-800 font-medium transition">
                <span>&larr;</span> Kembali ke Login
            </a>
        </div>
    </div>
</div>
@endsection
