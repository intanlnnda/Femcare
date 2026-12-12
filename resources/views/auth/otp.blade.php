@extends('layouts.auth')

@section('title', 'Verifikasi Akun OTP — FemCare')

@section('auth_content')
<div>
    <!-- Header -->
    <div class="mb-5">
        <h1 class="text-2xl font-bold text-slate-800 tracking-tight leading-snug">
            Verifikasi Akun
        </h1>
        <p class="text-xs text-slate-400 mt-1 font-normal">
            Masukkan kode 6 digit yang dikirim ke email kamu.
        </p>
        <div class="mt-2 text-xs font-semibold text-slate-700">
            {{ $email ?? 'user@com' }}
        </div>
    </div>

    <!-- OTP Form -->
    <form action="{{ route('auth.otp.verify') }}" method="POST" class="space-y-4">
        @csrf

        <!-- 6 OTP Inputs -->
        <div class="flex items-center justify-between gap-1.5 sm:gap-2">
            @for ($i = 0; $i < 6; $i++)
                <input 
                    type="text" 
                    name="otp[]" 
                    maxlength="1" 
                    class="otp-box w-10 sm:w-11 h-12 sm:h-13 text-center text-lg font-bold text-slate-800 bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-[#de5187] focus:ring-2 focus:ring-[#de5187]/20 transition shadow-2xs"
                    pattern="[0-9]" 
                    inputmode="numeric" 
                    value="{{ [2, 4, 8, 6, 1, 9][$i] ?? '' }}"
                    required>
            @endfor
        </div>

        <!-- Info / Disclaimer Box (Pink tint matching Figma) -->
        <div class="p-3 bg-[#fdf0f3] border border-[#fbdbe3] rounded-xl text-[11px] text-[#8c3b52] leading-relaxed flex items-start gap-2">
            <i data-lucide="info" class="w-4 h-4 text-[#de5187] shrink-0 mt-0.5"></i>
            <div>
                Kode terdiri dari 6 angka dan berlaku 5 menit. Jika kode salah atau kedaluwarsa, periksa kembali atau minta kode baru.
            </div>
        </div>

        <!-- Submit Button -->
        <button 
            type="submit" 
            class="w-full py-2.5 px-4 bg-[#de5187] hover:bg-[#c93f73] text-white font-semibold text-xs tracking-wide rounded-xl shadow-xs hover:shadow transition active:scale-[0.99] cursor-pointer">
            Verifikasi Akun
        </button>
    </form>

    <!-- Resend & Change email -->
    <div class="mt-5 text-center space-y-2">
        <p class="text-xs text-slate-400">
            Belum menerima kode? <span class="text-slate-500 font-medium">Periksa folder spam.</span>
        </p>
        <p class="text-xs text-[#de5187] font-medium">
            Kirim ulang kode - tersedia dalam <span id="countdown">00:45</span>
        </p>
        <div class="pt-1">
            <a href="{{ route('register') }}" class="inline-flex items-center gap-1 text-xs text-slate-500 hover:text-slate-800 font-medium transition">
                <span>&larr;</span> Ubah email
            </a>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const boxes = document.querySelectorAll('.otp-box');
        boxes.forEach((box, index) => {
            box.addEventListener('input', (e) => {
                if (e.target.value.length === 1 && index < boxes.length - 1) {
                    boxes[index + 1].focus();
                }
            });
            box.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && !e.target.value && index > 0) {
                    boxes[index - 1].focus();
                }
            });
        });

        // Simple visual countdown
        let seconds = 45;
        const countdownEl = document.getElementById('countdown');
        if (countdownEl) {
            const timer = setInterval(() => {
                seconds--;
                if (seconds <= 0) {
                    clearInterval(timer);
                    countdownEl.textContent = '00:00 (Kirim Sekarang)';
                } else {
                    countdownEl.textContent = '00:' + (seconds < 10 ? '0' : '') + seconds;
                }
            }, 1000);
        }
    });
</script>
@endsection
