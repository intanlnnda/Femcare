@extends(Auth::check() && Auth::user()->role === 'user' ? 'layouts.member' : 'layouts.app')

@section('title', 'Quiz KB — Pertanyaan — FemCare')

@section('content')
<div class="max-w-3xl mx-auto space-y-4">

    <!-- Top Navigation & Progress Header (Figma) -->
    <div class="flex items-center justify-between">
        <a href="{{ route('quiz.index') }}" class="inline-flex items-center gap-1 text-xs font-bold text-slate-700 hover:text-[#de5187] transition group">
            <i data-lucide="chevron-left" class="w-4 h-4 group-hover:-translate-x-0.5 transition-transform"></i>
            <span class="text-sm font-bold">Mitos atau Fakta? Seputar KB</span>
        </a>

        <span id="quizCounterText" class="text-xs text-slate-400 font-semibold">
            Pertanyaan 1 dari 10 &bull; 5 menit
        </span>
    </div>

    <!-- Pink Progress Bar (Figma) -->
    <div class="w-full h-1 bg-slate-100 rounded-full overflow-hidden">
        <div id="quizProgressBar" class="h-full bg-[#de5187] transition-all duration-300 rounded-full" style="width: 10%;"></div>
    </div>

    <!-- Card Form Pertanyaan Quiz -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-2xs">
        <form action="{{ route('quiz.submit') }}" method="POST" id="quizPlayForm">
            @csrf

            @php
                $demoQuestions = [
                    ['id' => 1, 'tag' => 'MITOS ATAU FAKTA?', 'q' => 'Pil KB perlu digunakan sesuai jadwal rutin yang sama setiap harinya.', 'sub' => 'Tentukan apakah pernyataan di atas merupakan mitos atau fakta.', 'type' => 'mf', 'ans' => 'fakta'],
                    ['id' => 2, 'tag' => 'MITOS ATAU FAKTA?', 'q' => 'IUD hanya boleh digunakan untuk wanita yang sudah pernah melahirkan.', 'sub' => 'Tentukan apakah pernyataan di atas merupakan mitos atau fakta.', 'type' => 'mf', 'ans' => 'mitos'],
                    ['id' => 3, 'tag' => 'MITOS ATAU FAKTA?', 'q' => 'Semua metode KB melindungi dari infeksi menular seksual (IMS).', 'sub' => 'Tentukan apakah pernyataan di atas merupakan mitos atau fakta.', 'type' => 'mf', 'ans' => 'mitos'],
                    ['id' => 4, 'tag' => 'MITOS ATAU FAKTA?', 'q' => 'Implan memerlukan tindakan pemasangan kecil oleh tenaga medis terlatih.', 'sub' => 'Tentukan apakah pernyataan di atas merupakan mitos atau fakta.', 'type' => 'mf', 'ans' => 'fakta'],
                    ['id' => 5, 'tag' => 'MITOS ATAU FAKTA?', 'q' => 'Suntik KB membutuhkan jadwal suntik ulang secara berkala agar tetap efektif.', 'sub' => 'Tentukan apakah pernyataan di atas merupakan mitos atau fakta.', 'type' => 'mf', 'ans' => 'fakta'],
                    ['id' => 6, 'tag' => 'MITOS ATAU FAKTA?', 'q' => 'KB hormonal dapat menyebabkan perubahan pada pola haid atau siklus bulanan.', 'sub' => 'Tentukan apakah pernyataan di atas merupakan mitos atau fakta.', 'type' => 'mf', 'ans' => 'fakta'],
                    ['id' => 7, 'tag' => 'MITOS ATAU FAKTA?', 'q' => 'Penggunaan alat kontrasepsi menyebabkan infertilitas (kemandulan) permanen.', 'sub' => 'Tentukan apakah pernyataan di atas merupakan mitos atau fakta.', 'type' => 'mf', 'ans' => 'mitos'],
                    ['id' => 8, 'tag' => 'MITOS ATAU FAKTA?', 'q' => 'IUD tembaga bekerja mencegah kehamilan tanpa mengandung hormon sintetis.', 'sub' => 'Tentukan apakah pernyataan di atas merupakan mitos atau fakta.', 'type' => 'mf', 'ans' => 'fakta'],
                    ['id' => 9, 'tag' => 'MITOS ATAU FAKTA?', 'q' => 'Satu jenis metode KB pasti cocok untuk digunakan oleh semua orang.', 'sub' => 'Tentukan apakah pernyataan di atas merupakan mitos atau fakta.', 'type' => 'mf', 'ans' => 'mitos'],
                    ['id' => 10, 'tag' => 'MITOS ATAU FAKTA?', 'q' => 'Konsultasi bersama dokter atau bidan membantu memilih metode yang paling sesuai.', 'sub' => 'Tentukan apakah pernyataan di atas merupakan mitos atau fakta.', 'type' => 'mf', 'ans' => 'fakta'],
                ];
            @endphp

            @foreach($demoQuestions as $idx => $item)
                <div id="quiz-question-{{ $idx + 1 }}" class="quiz-question-step {{ $idx === 0 ? '' : 'hidden' }} space-y-5">
                    
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-start">
                        <div class="md:col-span-9 space-y-2">
                            <span class="inline-block text-[10px] font-extrabold text-[#de5187] uppercase tracking-wider bg-[#fceded] px-2.5 py-0.5 rounded-md">
                                {{ $item['tag'] }}
                            </span>
                            <h2 class="text-base sm:text-lg font-bold text-slate-800 leading-snug">
                                {{ $item['q'] }}
                            </h2>
                            <p class="text-xs text-slate-400">
                                {{ $item['sub'] }}
                            </p>
                        </div>
                        <div class="md:col-span-3 flex justify-end">
                            <img src="{{ asset('images/auth-woman-hero.png') }}" alt="Ilustrasi" class="h-20 object-contain pointer-events-none select-none hidden sm:block">
                        </div>
                    </div>

                    <!-- Pilihan Mitos / Fakta (Figma) -->
                    <div class="space-y-2.5">
                        <label class="quiz-radio-card relative flex items-center justify-between p-3.5 rounded-2xl border border-slate-200/90 hover:border-[#de5187]/60 cursor-pointer transition select-none has-checked:border-[#de5187] has-checked:bg-[#fdedf3]/40">
                            <div class="flex items-center gap-3">
                                <input type="radio" name="answers[{{ $item['id'] }}]" value="0" onchange="onQuizAnswerSelected({{ $idx + 1 }}, 'Mitos')" class="w-4 h-4 text-[#de5187] accent-[#de5187] focus:ring-[#de5187]">
                                <div>
                                    <span class="text-xs font-bold text-slate-800">Mitos</span>
                                    <span class="text-[11px] text-slate-400 block">Pernyataan tidak benar</span>
                                </div>
                            </div>
                        </label>

                        <label class="quiz-radio-card relative flex items-center justify-between p-3.5 rounded-2xl border border-slate-200/90 hover:border-[#de5187]/60 cursor-pointer transition select-none has-checked:border-[#de5187] has-checked:bg-[#fdedf3]/40">
                            <div class="flex items-center gap-3">
                                <input type="radio" name="answers[{{ $item['id'] }}]" value="1" checked onchange="onQuizAnswerSelected({{ $idx + 1 }}, 'Fakta')" class="w-4 h-4 text-[#de5187] accent-[#de5187] focus:ring-[#de5187]">
                                <div>
                                    <span class="text-xs font-bold text-slate-800">Fakta</span>
                                    <span class="text-[11px] text-slate-400 block">Pernyataan benar</span>
                                </div>
                            </div>
                        </label>
                    </div>

                    <!-- Alert Note Pink (Figma) -->
                    <div class="p-3.5 rounded-2xl bg-[#fdedf3] border border-rose-100 flex items-start gap-2.5 text-xs text-[#de5187]">
                        <i data-lucide="info" class="w-4 h-4 shrink-0 mt-0.5"></i>
                        <p class="text-[11.5px] leading-relaxed">
                            <span id="selectedChoiceText-{{ $idx + 1 }}">Jawaban dipilih: Fakta.</span> Pembahasan akan ditampilkan setelah kamu menyelesaikan 10 pertanyaan.
                        </p>
                    </div>
                </div>
            @endforeach

            <!-- Action Buttons (Figma: Sebelumnya & Pertanyaan Berikutnya) -->
            <div class="flex items-center gap-3 pt-6 border-t border-slate-100">
                <button 
                    type="button" 
                    id="btnQuizPrev" 
                    onclick="prevQuestion()" 
                    class="flex-1 py-2.5 px-4 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition cursor-pointer text-center">
                    Sebelumnya
                </button>

                <button 
                    type="button" 
                    id="btnQuizNext" 
                    onclick="nextQuestion()" 
                    class="flex-1 py-2.5 px-4 rounded-xl bg-[#de5187] hover:bg-[#c93f73] text-white text-xs font-bold transition shadow-xs cursor-pointer text-center">
                    Pertanyaan Berikutnya
                </button>
            </div>
        </form>
    </div>

    <!-- Footer Note (Figma) -->
    <p class="text-center text-[10.5px] text-slate-400">
        Ragu-ragu? Progres yang belum selesai tidak masuk ke hasil kuis.
    </p>

</div>
@endsection

@section('scripts')
<script>
    let activeQuestion = 1;
    const totalQuestionsCount = 10;

    function onQuizAnswerSelected(qNum, label) {
        const textSpan = document.getElementById(`selectedChoiceText-${qNum}`);
        if (textSpan) {
            textSpan.textContent = `Jawaban dipilih: ${label}.`;
        }
    }

    function updateQuestionUI() {
        for (let i = 1; i <= totalQuestionsCount; i++) {
            const el = document.getElementById(`quiz-question-${i}`);
            if (el) {
                if (i === activeQuestion) {
                    el.classList.remove('hidden');
                } else {
                    el.classList.add('hidden');
                }
            }
        }

        const counter = document.getElementById('quizCounterText');
        const bar = document.getElementById('quizProgressBar');
        if (counter) counter.innerHTML = `Pertanyaan ${activeQuestion} dari ${totalQuestionsCount} &bull; 5 menit`;
        if (bar) bar.style.width = `${(activeQuestion / totalQuestionsCount) * 100}%`;

        const btnPrev = document.getElementById('btnQuizPrev');
        const btnNext = document.getElementById('btnQuizNext');

        if (activeQuestion === 1) {
            btnPrev.disabled = true;
            btnPrev.classList.add('opacity-50', 'cursor-not-allowed');
        } else {
            btnPrev.disabled = false;
            btnPrev.classList.remove('opacity-50', 'cursor-not-allowed');
        }

        if (activeQuestion === totalQuestionsCount) {
            btnNext.textContent = 'Lihat Hasil Kuis';
        } else {
            btnNext.textContent = 'Pertanyaan Berikutnya';
        }

        if (window.lucide) {
            lucide.createIcons();
        }
    }

    function nextQuestion() {
        if (activeQuestion < totalQuestionsCount) {
            activeQuestion++;
            updateQuestionUI();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        } else {
            document.getElementById('quizPlayForm').submit();
        }
    }

    function prevQuestion() {
        if (activeQuestion > 1) {
            activeQuestion--;
            updateQuestionUI();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        updateQuestionUI();
    });
</script>
@endsection
