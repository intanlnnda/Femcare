@extends(Auth::check() && Auth::user()->role === 'user' ? 'layouts.member' : 'layouts.app')

@section('title', 'Hasil Quiz — FemCare')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Header (Figma) -->
    <div>
        <a href="{{ route('quiz.index') }}" class="inline-flex items-center gap-1 text-xs font-bold text-slate-700 hover:text-[#de5187] transition group mb-1">
            <i data-lucide="chevron-left" class="w-4 h-4 group-hover:-translate-x-0.5 transition-transform"></i>
            <span class="text-sm font-bold">Hasil Quiz</span>
        </a>
        <p class="text-xs text-slate-400">
            Mitos atau Fakta? Seputar KB &bull; 10 pertanyaan selesai
        </p>
    </div>

    <!-- Skor Banner Card Pink (Figma) -->
    <div class="bg-gradient-to-r from-[#fae8ef] via-[#faedf2] to-[#fdedf3] rounded-3xl p-5 sm:p-7 border border-rose-100/80 shadow-2xs">
        <div class="flex items-center gap-4 sm:gap-6">
            
            <!-- Large Score Circle (Figma: 8/10) -->
            <div class="w-20 h-20 sm:w-22 sm:h-22 rounded-full bg-white text-[#de5187] font-black text-2xl sm:text-3xl flex items-center justify-center shrink-0 shadow-2xs border border-rose-100/60">
                8/10
            </div>

            <!-- Score Description -->
            <div class="space-y-1">
                <h2 class="text-base sm:text-lg font-black text-slate-800 leading-snug">
                    Bagus! Terus kenali pilihan KB.
                </h2>
                <p class="text-xs font-bold text-slate-600">
                    8 jawaban benar &bull; 2 jawaban perlu dipelajari
                </p>
                <p class="text-[11px] text-slate-400 leading-relaxed">
                    Skor ini mengukur pengetahuan quiz, bukan kecocokan metode KB atau kondisi kesehatan.
                </p>
            </div>
        </div>
    </div>

    <!-- Section Pembahasan 10 Pertanyaan (Figma) -->
    <div class="space-y-3.5">
        <h3 class="text-xs font-bold text-slate-800 tracking-tight">
            Pembahasan 10 Pertanyaan
        </h3>

        <!-- Grid 2 Kolom (10 Cards) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            
            <!-- Soal 1: Benar -->
            <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-2xs space-y-1.5">
                <h4 class="text-xs font-bold text-slate-800">
                    1. Pil KB perlu digunakan sesuai jadwal.
                </h4>
                <p class="text-[11px] text-emerald-600 font-bold flex items-center gap-1">
                    <span>&#10003; Jawabanmu benar</span>
                </p>
                <p class="text-[11px] text-slate-400">
                    Fakta. Ikuti petunjuk jenis pil dan tenaga kesehatan.
                </p>
            </div>

            <!-- Soal 6: Benar -->
            <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-2xs space-y-1.5">
                <h4 class="text-xs font-bold text-slate-800">
                    6. KB hormonal bisa mengubah pola haid.
                </h4>
                <p class="text-[11px] text-emerald-600 font-bold flex items-center gap-1">
                    <span>&#10003; Jawabanmu benar</span>
                </p>
                <p class="text-[11px] text-slate-400">
                    Fakta. Perubahan dapat terjadi dan perlu dibahas bila mengganggu.
                </p>
            </div>

            <!-- Soal 2: Benar -->
            <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-2xs space-y-1.5">
                <h4 class="text-xs font-bold text-slate-800">
                    2. IUD hanya untuk yang sudah melahirkan.
                </h4>
                <p class="text-[11px] text-emerald-600 font-bold flex items-center gap-1">
                    <span>&#10003; Jawabanmu benar</span>
                </p>
                <p class="text-[11px] text-slate-400">
                    Mitos. Kelayakan dinilai, bukan hanya riwayat melahirkan.
                </p>
            </div>

            <!-- Soal 7: Perlu Dipelajari (Pink) -->
            <div class="bg-[#fceded]/50 rounded-2xl p-4 border border-rose-200/80 shadow-2xs space-y-1.5">
                <h4 class="text-xs font-bold text-slate-800">
                    7. KB menyebabkan infertilitas permanen.
                </h4>
                <p class="text-[11px] text-[#de5187] font-bold flex items-center gap-1">
                    <span>Perlu dipelajari &bull; Jawabanmu: Fakta</span>
                </p>
                <p class="text-[11px] text-slate-500">
                    Mitos. Metode reversibel tidak menyebabkan infertilitas permanen; suntik dapat menunda kembalinya kesuburan.
                </p>
            </div>

            <!-- Soal 3: Perlu Dipelajari (Pink) -->
            <div class="bg-[#fceded]/50 rounded-2xl p-4 border border-rose-200/80 shadow-2xs space-y-1.5">
                <h4 class="text-xs font-bold text-slate-800">
                    3. Semua KB melindungi dari IMS.
                </h4>
                <p class="text-[11px] text-[#de5187] font-bold flex items-center gap-1">
                    <span>Perlu dipelajari &bull; Jawabanmu: Fakta</span>
                </p>
                <p class="text-[11px] text-slate-500">
                    Mitos. Kondom membantu mengurangi risiko IMS; metode lain tidak.
                </p>
            </div>

            <!-- Soal 8: Benar -->
            <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-2xs space-y-1.5">
                <h4 class="text-xs font-bold text-slate-800">
                    8. IUD tembaga tidak mengandung hormon.
                </h4>
                <p class="text-[11px] text-emerald-600 font-bold flex items-center gap-1">
                    <span>&#10003; Jawabanmu benar</span>
                </p>
                <p class="text-[11px] text-slate-400">
                    Fakta. IUD hormonal merupakan jenis yang berbeda.
                </p>
            </div>

            <!-- Soal 4: Benar -->
            <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-2xs space-y-1.5">
                <h4 class="text-xs font-bold text-slate-800">
                    4. Implan perlu tindakan pemasangan.
                </h4>
                <p class="text-[11px] text-emerald-600 font-bold flex items-center gap-1">
                    <span>&#10003; Jawabanmu benar</span>
                </p>
                <p class="text-[11px] text-slate-400">
                    Fakta. Dipasang dan dilepas oleh tenaga terlatih.
                </p>
            </div>

            <!-- Soal 9: Benar -->
            <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-2xs space-y-1.5">
                <h4 class="text-xs font-bold text-slate-800">
                    9. Metode KB cocok untuk semua orang.
                </h4>
                <p class="text-[11px] text-emerald-600 font-bold flex items-center gap-1">
                    <span>&#10003; Jawabanmu benar</span>
                </p>
                <p class="text-[11px] text-slate-400">
                    Mitos. Kondisi kesehatan dan preferensi perlu dinilai.
                </p>
            </div>

            <!-- Soal 5: Benar -->
            <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-2xs space-y-1.5">
                <h4 class="text-xs font-bold text-slate-800">
                    5. Suntik KB perlu jadwal ulang.
                </h4>
                <p class="text-[11px] text-emerald-600 font-bold flex items-center gap-1">
                    <span>&#10003; Jawabanmu benar</span>
                </p>
                <p class="text-[11px] text-slate-400">
                    Fakta. Jadwal berbeda menurut jenis suntikan.
                </p>
            </div>

            <!-- Soal 10: Benar -->
            <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-2xs space-y-1.5">
                <h4 class="text-xs font-bold text-slate-800">
                    10. Konsultasi membantu memilih metode.
                </h4>
                <p class="text-[11px] text-emerald-600 font-bold flex items-center gap-1">
                    <span>&#10003; Jawabanmu benar</span>
                </p>
                <p class="text-[11px] text-slate-400">
                    Fakta. Dokter atau bidan menilai kelayakan dan kebutuhan.
                </p>
            </div>

        </div>
    </div>

    <!-- Action Buttons Row (Figma: Kembali ke Quiz & Pelajari Informasi KB) -->
    <div class="flex items-center gap-3 pt-2">
        <a href="{{ route('quiz.index') }}" class="flex-1 py-3 px-4 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition cursor-pointer text-center">
            Kembali ke Quiz
        </a>

        <a href="{{ route('methods.index') }}" class="flex-1 py-3 px-4 rounded-xl bg-[#de5187] hover:bg-[#c93f73] text-white text-xs font-bold transition shadow-xs cursor-pointer text-center">
            Pelajari Informasi KB
        </a>
    </div>

    <!-- Alert Note Info (Figma) -->
    <div class="p-3.5 rounded-2xl bg-[#fdedf3] border border-rose-100 flex items-start gap-2.5 text-xs text-[#de5187]">
        <i data-lucide="info" class="w-4 h-4 shrink-0 mt-0.5"></i>
        <p class="text-[11.5px] leading-relaxed">
            Punya pertanyaan tentang KB? Diskusikan dengan dokter atau bidan agar informasi sesuai dengan kebutuhanmu.
        </p>
    </div>

</div>
@endsection
