@extends(Auth::check() && Auth::user()->role === 'user' ? 'layouts.member' : 'layouts.app')

@section('title', 'Quiz KB — FemCare')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Top Header -->
    <div>
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1 text-xs font-bold text-slate-700 hover:text-[#de5187] transition group">
            <i data-lucide="chevron-left" class="w-4 h-4 group-hover:-translate-x-0.5 transition-transform"></i>
            <span class="text-sm font-bold">Quiz KB</span>
        </a>
    </div>

    <!-- Hero Card Pink (Figma: Yuk, uji pengetahuanmu tentang KB!) -->
    <div class="bg-gradient-to-r from-[#fae8ef] via-[#faedf2] to-[#fdedf3] rounded-3xl p-6 sm:p-8 border border-rose-100/80 shadow-2xs relative overflow-hidden">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
            
            <div class="md:col-span-8 space-y-3 z-10">
                <h1 class="text-xl sm:text-2xl font-black text-slate-800 tracking-tight leading-snug">
                    Yuk, uji pengetahuanmu tentang KB!
                </h1>
                <p class="text-xs text-slate-500 max-w-md leading-relaxed">
                    Jawab pertanyaan dengan benar dan dapatkan skor.
                </p>
                <div class="pt-1">
                    <a href="{{ route('quiz.play') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#de5187] hover:bg-[#c93f73] text-white text-xs font-bold rounded-xl shadow-xs transition active:scale-[0.98] cursor-pointer">
                        <span>Mulai Quiz</span>
                    </a>
                </div>
            </div>

            <div class="md:col-span-4 flex justify-center md:justify-end items-center">
                <img src="{{ asset('images/auth-woman-hero.png') }}" alt="Ilustrasi Quiz" class="max-h-36 sm:max-h-40 object-contain pointer-events-none select-none">
            </div>
        </div>
    </div>

    <!-- Tabs Filter (Figma: Kuis Tersedia, Populer, Semua) -->
    <div class="border-b border-slate-200/80">
        <div class="flex items-center gap-6 text-xs font-semibold">
            <button type="button" class="pb-2.5 text-[#de5187] border-b-2 border-[#de5187] font-bold cursor-pointer">
                Kuis Tersedia
            </button>
            <button type="button" class="pb-2.5 text-slate-400 hover:text-slate-600 cursor-pointer">
                Populer
            </button>
            <button type="button" class="pb-2.5 text-slate-400 hover:text-slate-600 cursor-pointer">
                Semua
            </button>
        </div>
    </div>

    <!-- List Kuis (Figma) -->
    <div class="space-y-3">
        
        <!-- Kuis 1: Mitos atau Fakta? Seputar KB -->
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 shadow-2xs flex items-center justify-between gap-4 hover:border-[#de5187]/40 transition">
            <div class="flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-[#fceded] text-[#de5187] flex items-center justify-center shrink-0">
                    <i data-lucide="file-text" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="text-xs sm:text-sm font-bold text-slate-800">
                        Mitos atau Fakta? Seputar KB
                    </h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">
                        10 soal &bull; 5 menit
                    </p>
                </div>
            </div>

            <a href="{{ route('quiz.play', ['category' => 'Mitos & Fakta']) }}" class="px-5 py-1.5 rounded-full border border-[#de5187] text-[#de5187] hover:bg-[#de5187] hover:text-white text-xs font-bold transition cursor-pointer">
                Mulai
            </a>
        </div>

        <!-- Kuis 2: Jenis-jenis KB -->
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 shadow-2xs flex items-center justify-between gap-4 hover:border-[#de5187]/40 transition">
            <div class="flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-[#fceded] text-[#de5187] flex items-center justify-center shrink-0">
                    <i data-lucide="hourglass" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="text-xs sm:text-sm font-bold text-slate-800">
                        Jenis-jenis KB
                    </h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">
                        10 soal &bull; 5 menit
                    </p>
                </div>
            </div>

            <a href="{{ route('quiz.play', ['category' => 'Jenis KB']) }}" class="px-5 py-1.5 rounded-full border border-[#de5187] text-[#de5187] hover:bg-[#de5187] hover:text-white text-xs font-bold transition cursor-pointer">
                Mulai
            </a>
        </div>

        <!-- Kuis 3: Tips Sehat KB -->
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 shadow-2xs flex items-center justify-between gap-4 hover:border-[#de5187]/40 transition">
            <div class="flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-[#fceded] text-[#de5187] flex items-center justify-center shrink-0">
                    <i data-lucide="bell" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="text-xs sm:text-sm font-bold text-slate-800">
                        Tips Sehat KB
                    </h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">
                        10 soal &bull; 5 menit
                    </p>
                </div>
            </div>

            <a href="{{ route('quiz.play', ['category' => 'Aturan Pakai']) }}" class="px-5 py-1.5 rounded-full border border-[#de5187] text-[#de5187] hover:bg-[#de5187] hover:text-white text-xs font-bold transition cursor-pointer">
                Mulai
            </a>
        </div>

    </div>

</div>
@endsection
