@extends('layouts.auth')

@section('title', 'Password Berhasil Diperbarui — FemCare')

@section('auth_content')
<div class="text-center py-2">
    <!-- Header -->
    <div class="mb-5">
        <h1 class="text-2xl font-bold text-slate-800 tracking-tight leading-snug">
            Password Berhasil<br>Diperbarui
        </h1>
        <p class="text-xs text-slate-400 mt-1.5 leading-relaxed font-normal max-w-xs mx-auto">
            Kamu bisa kembali masuk ke FemCare menggunakan password barumu.
        </p>
    </div>

    <!-- Pink Circular Success Icon (Matching Figma Screenshot) -->
    <div class="my-5 flex justify-center">
        <div class="w-14 h-14 rounded-full bg-[#fdeef2] border-2 border-[#fbdbe3] flex items-center justify-center text-[#de5187] shadow-xs animate-bounce">
            <i data-lucide="check" class="w-7 h-7 stroke-[2.5]"></i>
        </div>
    </div>

    <!-- Green Alert Box -->
    <div class="p-3 bg-[#eefaf3] border border-[#d2f2df] rounded-xl text-xs text-[#1e6b45] leading-relaxed flex items-center justify-center gap-2 mb-6">
        <i data-lucide="check-circle" class="w-4 h-4 text-[#1e8a52] shrink-0"></i>
        <span>Password akun <strong class="font-bold">{{ $email ?? 'user@com' }}</strong> telah diperbarui.</span>
    </div>

    <!-- Button Back to Login -->
    <a href="{{ route('login') }}" class="block w-full py-2.5 px-4 bg-[#de5187] hover:bg-[#c93f73] text-white font-semibold text-xs tracking-wide rounded-xl shadow-xs hover:shadow transition active:scale-[0.99]">
        Kembali ke Login
    </a>

    <!-- Subtext note -->
    <p class="mt-4 text-[11px] text-slate-400 leading-relaxed max-w-xs mx-auto">
        Simpan password barumu dengan baik agar perjalananmu bersama FemCare tetap nyaman.
    </p>
</div>
@endsection
