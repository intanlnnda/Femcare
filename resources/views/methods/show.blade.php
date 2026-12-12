@extends('layouts.member')

@section('title', 'Detail Metode KB — ' . $method->name . ' — FemCare')

@section('content')
<div class="max-w-4xl mx-auto space-y-5">

    <!-- Header (Figma: < Detail Metode KB) -->
    <div>
        <a href="{{ route('methods.index') }}" class="inline-flex items-center gap-1 text-xs font-bold text-slate-700 hover:text-[#de5187] transition group mb-1">
            <i data-lucide="chevron-left" class="w-4 h-4 group-hover:-translate-x-0.5 transition-transform"></i>
            <span class="text-sm font-bold">Detail Metode KB</span>
        </a>
    </div>

    <!-- Hero Card Pink (Figma) -->
    <div class="bg-gradient-to-r from-[#fae8ef] via-[#faedf2] to-[#fdedf3] rounded-3xl p-6 sm:p-7 border border-rose-100/80 shadow-2xs">
        <div class="flex items-center gap-4 sm:gap-5">
            <!-- Icon Circle -->
            <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-white text-[#de5187] flex items-center justify-center shrink-0 shadow-2xs border border-rose-100/60">
                <i data-lucide="{{ $method->icon_name ?? 'syringe' }}" class="w-7 h-7"></i>
            </div>
            
            <div class="space-y-1">
                <h1 class="text-xl sm:text-2xl font-black text-slate-800 tracking-tight">
                    {{ $method->name }}
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 leading-relaxed max-w-2xl">
                    {{ $method->short_summary ?? 'Batang kecil yang dipasang di bawah kulit lengan untuk melepaskan hormon progestin.' }}
                </p>
                <p class="text-[11px] font-semibold text-[#de5187] pt-0.5">
                    {{ $method->is_hormonal ? 'Hormonal' : 'Non-Hormonal' }} &bull; {{ $method->duration_label ?? 'Jangka panjang' }} &bull; Dapat dilepas oleh tenaga kesehatan
                </p>
            </div>
        </div>
    </div>

    <!-- Grid 2x2: Manfaat, Keterbatasan, Cara Penggunaan, Apakah Cocok (Figma) -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        
        <!-- Card 1: Manfaat -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-2xs space-y-3">
            <h3 class="text-sm font-bold text-slate-800">
                Manfaat
            </h3>
            <ul class="space-y-2 text-xs text-slate-600 leading-relaxed">
                @if(!empty($method->pros) && is_array($method->pros))
                    @foreach($method->pros as $pro)
                        <li class="flex items-start gap-2">
                            <span class="text-slate-400">&bull;</span>
                            <span>{{ $pro }}</span>
                        </li>
                    @endforeach
                @else
                    <li class="flex items-start gap-2">
                        <span class="text-slate-400">&bull;</span>
                        <span>Sangat efektif untuk mencegah kehamilan.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-slate-400">&bull;</span>
                        <span>Tidak perlu diminum atau diingat setiap hari.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-slate-400">&bull;</span>
                        <span>Dapat dilepas bila ingin berhenti menggunakan.</span>
                    </li>
                @endif
            </ul>
        </div>

        <!-- Card 2: Keterbatasan & efek yang mungkin -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-2xs space-y-3">
            <h3 class="text-sm font-bold text-slate-800">
                Keterbatasan & efek yang mungkin
            </h3>
            <ul class="space-y-2 text-xs text-slate-600 leading-relaxed">
                @if(!empty($method->cons) && is_array($method->cons))
                    @foreach($method->cons as $con)
                        <li class="flex items-start gap-2">
                            <span class="text-slate-400">&bull;</span>
                            <span>{{ $con }}</span>
                        </li>
                    @endforeach
                @else
                    <li class="flex items-start gap-2">
                        <span class="text-slate-400">&bull;</span>
                        <span>Pola haid dapat berubah atau tidak teratur.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-slate-400">&bull;</span>
                        <span>Memerlukan tindakan pemasangan dan pelepasan.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-slate-400">&bull;</span>
                        <span>Tidak melindungi dari infeksi menular seksual.</span>
                    </li>
                @endif
            </ul>
        </div>

        <!-- Card 3: Cara penggunaan -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-2xs space-y-2.5">
            <h3 class="text-sm font-bold text-slate-800">
                Cara penggunaan
            </h3>
            <p class="text-xs text-slate-600 leading-relaxed">
                {{ $method->how_it_works ?? 'Dokter atau bidan terlatih memasang implan dengan anestesi lokal. Lama penggunaan umumnya 3–5 tahun, sesuai produk.' }}
            </p>
            <p class="text-xs text-slate-400 leading-relaxed">
                Waktu mulai perlindungan dan kebutuhan metode tambahan bergantung waktu pemasangan. Ikuti arahan tenaga kesehatan.
            </p>
        </div>

        <!-- Card 4: Apakah cocok untukmu? -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-2xs space-y-2.5">
            <h3 class="text-sm font-bold text-slate-800">
                Apakah cocok untukmu?
            </h3>
            <p class="text-xs text-slate-600 leading-relaxed">
                Riwayat kesehatan, obat yang digunakan, dan rencana kehamilan perlu dibahas. Beberapa kondisi, seperti kanker payudara aktif, dapat memengaruhi kelayakan.
            </p>
            <p class="text-xs text-slate-400 leading-relaxed">
                Jangan memilih metode hanya berdasarkan hasil tes preferensi.
            </p>
        </div>

    </div>

    <!-- Alert Note Info Pink (Figma) -->
    <div class="p-3.5 rounded-2xl bg-[#fdedf3] border border-rose-100 flex items-start gap-2.5 text-xs text-[#de5187]">
        <i data-lucide="info" class="w-4 h-4 shrink-0 mt-0.5"></i>
        <p class="text-[11.5px] leading-relaxed">
            Informasi ini untuk edukasi, bukan diagnosis. Pilihan metode dan kelayakan medis perlu dinilai bersama dokter atau bidan.
        </p>
    </div>

    <!-- Action Buttons (Figma: Bandingkan Metode & Konsultasi tentang Metode) -->
    <div class="flex items-center gap-3 pt-2">
        <a href="{{ route('assessment.index') }}" onclick="if(window.app){ app.navigateTo('tes-kb'); return false; }" class="flex-1 py-3 px-4 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition cursor-pointer text-center">
            Bandingkan Metode
        </a>

        <a href="{{ route('consultation.index') }}" onclick="if(window.app){ app.navigateTo('konsultasi'); return false; }" class="flex-1 py-3 px-4 rounded-xl bg-[#de5187] hover:bg-[#c93f73] text-white text-xs font-bold transition shadow-xs cursor-pointer text-center">
            Konsultasi tentang {{ $method->name }}
        </a>
    </div>

</div>
@endsection
