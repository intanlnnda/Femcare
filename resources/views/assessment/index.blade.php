@extends(Auth::check() && Auth::user()->role === 'user' ? 'layouts.member' : 'layouts.app')

@section('title', 'Smart KB – Tes Kecocokan — FemCare')

@section('content')
@php
    $hasDynamicQuestions = isset($questions) && $questions->isNotEmpty();
    $totalQuestionsCount = $hasDynamicQuestions ? $questions->count() : 5;
@endphp

<div class="max-w-3xl mx-auto space-y-4">

    <!-- Top Nav Header -->
    <div class="flex items-center justify-between">
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-700 hover:text-[#de5187] transition group">
            <i data-lucide="chevron-left" class="w-4 h-4 group-hover:-translate-x-0.5 transition-transform"></i>
            <span class="text-sm">Smart KB – Tes Kecocokan</span>
        </a>

        <span id="stepCounterText" class="text-xs text-slate-500 font-semibold">
            Data Peserta
        </span>
    </div>

    <!-- Pink Progress Bar -->
    <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
        <div id="stepProgressBar" class="h-full bg-[#de5187] transition-all duration-300 rounded-full" style="width: 5%;"></div>
    </div>

    <!-- Server-side Validation Errors (if any) -->
    @if ($errors->any())
        <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-xs text-rose-700 space-y-1">
            <p class="font-bold flex items-center gap-1.5">
                <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                Mohon lengkapi seluruh isian kuesioner sistem pakar:
            </p>
            <ul class="list-disc list-inside space-y-0.5 pl-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Wizard Card -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-2xs">
        <form action="{{ route('assessment.submit') }}" method="POST" id="smartKbForm" novalidate>
            @csrf
            <input type="hidden" name="from_wizard" value="1">

            <!-- Inline Step Validation Alert (JS) -->
            <div id="wizardValidationAlert" class="hidden mb-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-700 flex items-center gap-2">
                <i data-lucide="alert-triangle" class="w-4 h-4 shrink-0 text-rose-600"></i>
                <span id="wizardValidationText">Semua kuesioner wajib diisi sebelum melanjutkan.</span>
            </div>

            <!-- STEP 0: Identitas Peserta (Wajib Diisi Sebelum Tes) -->
            <div id="step-0" class="wizard-step space-y-5" data-step-type="name">
                <div class="space-y-2">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#fcedf2] px-3 py-1 text-[11px] font-bold text-[#b84365]">
                        <i data-lucide="stethoscope" class="w-3.5 h-3.5"></i>
                        Panduan Pemilihan KB Sesuai Kondisi Tubuhmu
                    </span>
                    <h1 class="text-lg sm:text-xl font-extrabold text-slate-800 leading-snug">
                        Halo! Sebelum mulai, masukkan nama lengkapmu dulu ya
                    </h1>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Nama ini akan muncul di hasil rekomendasi KB pribadimu. Jawab semua {{ $totalQuestionsCount }} pertanyaan singkat berikut dengan jujur agar hasilnya paling pas untukmu.
                    </p>
                </div>

                <div class="space-y-2">
                    <label for="participantNameInput" class="block text-xs font-bold text-slate-700">
                        Nama Peserta <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="text"
                        name="participant_name"
                        id="participantNameInput"
                        value="{{ old('participant_name', Auth::user()?->name ?? '') }}"
                        required
                        minlength="2"
                        maxlength="100"
                        placeholder="Contoh: Siti Rahmawati"
                        class="w-full rounded-2xl border border-slate-200 bg-slate-50/40 px-4 py-3 text-sm font-medium text-slate-800 placeholder-slate-400 focus:border-[#de5187] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#de5187]/20 transition"
                    >
                    <p class="text-[11px] text-slate-400">
                        Wajib diisi (minimal 2 karakter). Tidak boleh dikosongkan.
                    </p>
                </div>

                <div class="rounded-2xl border border-rose-100 bg-[#fff7fa] p-4 space-y-2 text-xs text-slate-600">
                    <p class="font-bold text-[#583050] flex items-center gap-1.5">
                        <i data-lucide="shield-check" class="w-4 h-4 text-[#de5187]"></i>
                        Apa saja yang akan dievaluasi?
                    </p>
                    <ul class="grid grid-cols-1 sm:grid-cols-2 gap-1.5 text-[11.5px] text-slate-500">
                        <li class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-[#de5187]"></span>Usia &amp; rencana punya anak</li>
                        <li class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-[#de5187]"></span>Status menyusui &amp; setelah melahirkan</li>
                        <li class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-[#de5187]"></span>Kebiasaan harian &amp; kondisi haid</li>
                        <li class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-[#de5187]"></span>Riwayat kesehatan &amp; kenyamananmu</li>
                    </ul>
                </div>
            </div>

            @if($hasDynamicQuestions)
                {{-- DYNAMIC CLINICAL QUESTIONS FROM RULE-BASED EXPERT SYSTEM --}}
                @foreach($questions as $question)
                    <div
                        id="step-{{ $loop->iteration }}"
                        class="wizard-step hidden space-y-5"
                        data-step-type="{{ $question->input_type }}"
                        data-field-name="{{ $question->code }}"
                    >
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <span class="text-[11px] font-bold uppercase tracking-wider text-[#de5187]">
                                    Pertanyaan {{ $loop->iteration }} dari {{ $totalQuestionsCount }} • Wajib Diisi
                                </span>
                                <span class="text-[10.5px] font-semibold text-slate-400">
                                    {{ $question->input_type === 'checkbox' ? 'Pilih satu atau lebih' : 'Pilih satu jawaban' }}
                                </span>
                            </div>
                            <h2 class="text-base sm:text-lg font-bold text-slate-800 leading-snug">
                                {{ $loop->iteration }}. {{ preg_replace('/^\d+\.\s*/', '', $question->question) }} <span class="text-rose-500">*</span>
                            </h2>
                            @if($question->description)
                                <p class="text-xs text-slate-500 mt-1">
                                    {{ $question->description }}
                                </p>
                            @endif
                        </div>

                        @if($question->input_type === 'checkbox')
                            @php($oldArr = (array) old($question->code, []))
                            <div class="grid grid-cols-1 gap-2.5">
                                @foreach($question->activeOptions as $option)
                                    @php($isExclusiveNone = str_starts_with(strtolower($option->label), 'tidak memiliki') || str_starts_with(strtolower($option->label), 'tidak ada'))
                                    <label class="wizard-option-label flex items-start gap-3 p-4 rounded-2xl border border-slate-200/90 hover:border-[#de5187]/60 cursor-pointer transition select-none has-checked:border-[#de5187] has-checked:bg-[#fdedf3]/40">
                                        <input
                                            type="checkbox"
                                            name="{{ $question->code }}[]"
                                            value="{{ $option->value }}"
                                            data-exclusive-none="{{ $isExclusiveNone ? '1' : '0' }}"
                                            @checked(in_array($option->value, $oldArr, true))
                                            onchange="handleExclusiveCheckbox(this)"
                                            class="w-4 h-4 mt-0.5 rounded text-[#de5187] accent-[#de5187] shrink-0"
                                        >
                                        <div class="flex flex-col">
                                            <span class="text-xs font-semibold text-slate-700">{{ $option->label }}</span>
                                            @if($option->hint)
                                                <span class="text-[11px] text-slate-400 mt-0.5">{{ $option->hint }}</span>
                                            @endif
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        @else
                            @php($oldVal = old($question->code))
                            <div class="space-y-2.5">
                                @foreach($question->activeOptions as $option)
                                    <label class="wizard-option-label relative flex items-start gap-3 p-4 rounded-2xl border border-slate-200/90 hover:border-[#de5187]/60 cursor-pointer transition select-none has-checked:border-[#de5187] has-checked:bg-[#fdedf3]/40">
                                        <input
                                            type="radio"
                                            name="{{ $question->code }}"
                                            value="{{ $option->value }}"
                                            @checked($oldVal === $option->value)
                                            onchange="clearStepError()"
                                            class="w-4 h-4 mt-0.5 text-[#de5187] accent-[#de5187] focus:ring-[#de5187] shrink-0"
                                        >
                                        <div class="flex flex-col">
                                            <span class="text-xs font-semibold text-slate-700">{{ $option->label }}</span>
                                            @if($option->hint)
                                                <span class="text-[11px] text-slate-400 mt-0.5">{{ $option->hint }}</span>
                                            @endif
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        @endif

                        @if($loop->last)
                            <div class="p-3.5 rounded-2xl bg-[#fdedf3] border border-rose-100 flex items-start gap-2.5 text-xs text-[#de5187]">
                                <i data-lucide="info" class="w-4 h-4 shrink-0 mt-0.5"></i>
                                <p class="text-[11.5px] leading-relaxed">
                                    Informasi ini merupakan panduan awal untuk membantu kamu mengenal pilihan KB yang paling cocok. Keputusan akhir tetap perlu dicek langsung bersama dokter kandungan atau bidan ya.
                                </p>
                            </div>
                        @endif
                    </div>
                @endforeach
            @else
                {{-- FALLBACK WIZARD IF NO QUESTIONS ARE SEEDED IN DB --}}
                <div id="step-1" class="wizard-step hidden space-y-5" data-step-type="radio" data-field-name="purpose">
                    <div>
                        <h2 class="text-base sm:text-lg font-bold text-slate-800 leading-snug">
                            1. Apa tujuan utama kamu menggunakan KB? <span class="text-rose-500">*</span>
                        </h2>
                        <p class="text-xs text-slate-400 mt-1">Pilih jawaban yang paling sesuai dengan kebutuhanmu.</p>
                    </div>
                    <div class="space-y-2.5">
                        @foreach(['Menunda kehamilan', 'Mengatur jarak kehamilan', 'Menghentikan kehamilan sama sekali', 'Lainnya'] as $opt)
                            <label class="wizard-option-label relative flex items-center gap-3 p-4 rounded-2xl border border-slate-200/90 hover:border-[#de5187]/60 cursor-pointer transition select-none has-checked:border-[#de5187] has-checked:bg-[#fdedf3]/40">
                                <input type="radio" name="purpose" value="{{ $opt }}" onchange="clearStepError()" class="w-4 h-4 text-[#de5187] accent-[#de5187]">
                                <span class="text-xs font-semibold text-slate-700">{{ $opt }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <div id="step-2" class="wizard-step hidden space-y-5" data-step-type="radio" data-field-name="duration">
                    <div>
                        <h2 class="text-base sm:text-lg font-bold text-slate-800 leading-snug">
                            2. Berapa lama kamu ingin menunda kehamilan? <span class="text-rose-500">*</span>
                        </h2>
                    </div>
                    <div class="space-y-2.5">
                        @foreach(['Jangka panjang (3 tahun atau lebih)', 'Jangka menengah (1-2 tahun)', 'Jangka pendek (kurang dari 1 tahun)', 'Belum yakin dengan rencana saya'] as $opt)
                            <label class="wizard-option-label relative flex items-center gap-3 p-4 rounded-2xl border border-slate-200/90 hover:border-[#de5187]/60 cursor-pointer transition select-none has-checked:border-[#de5187] has-checked:bg-[#fdedf3]/40">
                                <input type="radio" name="duration" value="{{ $opt }}" onchange="clearStepError()" class="w-4 h-4 text-[#de5187] accent-[#de5187]">
                                <span class="text-xs font-semibold text-slate-700">{{ $opt }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <div id="step-3" class="wizard-step hidden space-y-5" data-step-type="radio" data-field-name="preference">
                    <div>
                        <h2 class="text-base sm:text-lg font-bold text-slate-800 leading-snug">
                            3. Bagaimana preferensimu dalam penggunaan KB? <span class="text-rose-500">*</span>
                        </h2>
                    </div>
                    <div class="space-y-2.5">
                        @foreach(['Tidak ingin mengingat penggunaan setiap hari', 'Nyaman menggunakan KB setiap hari', 'Nyaman datang kembali secara berkala', 'Ingin menggunakan hanya saat diperlukan'] as $opt)
                            <label class="wizard-option-label relative flex items-center gap-3 p-4 rounded-2xl border border-slate-200/90 hover:border-[#de5187]/60 cursor-pointer transition select-none has-checked:border-[#de5187] has-checked:bg-[#fdedf3]/40">
                                <input type="radio" name="preference" value="{{ $opt }}" onchange="clearStepError()" class="w-4 h-4 text-[#de5187] accent-[#de5187]">
                                <span class="text-xs font-semibold text-slate-700">{{ $opt }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <div id="step-4" class="wizard-step hidden space-y-5" data-step-type="radio" data-field-name="hormonal">
                    <div>
                        <h2 class="text-base sm:text-lg font-bold text-slate-800 leading-snug">
                            4. Apa preferensimu tentang metode hormonal? <span class="text-rose-500">*</span>
                        </h2>
                    </div>
                    <div class="space-y-2.5">
                        @foreach(['Terbuka untuk metode hormonal', 'Lebih memilih metode non-hormonal', 'Belum tahu, ingin mempelajari keduanya', 'Memilih tidak menjawab'] as $opt)
                            <label class="wizard-option-label relative flex items-center gap-3 p-4 rounded-2xl border border-slate-200/90 hover:border-[#de5187]/60 cursor-pointer transition select-none has-checked:border-[#de5187] has-checked:bg-[#fdedf3]/40">
                                <input type="radio" name="hormonal" value="{{ $opt }}" onchange="clearStepError()" class="w-4 h-4 text-[#de5187] accent-[#de5187]">
                                <span class="text-xs font-semibold text-slate-700">{{ $opt }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <div id="step-5" class="wizard-step hidden space-y-5" data-step-type="checkbox" data-field-name="health_conditions">
                    <div>
                        <h2 class="text-base sm:text-lg font-bold text-slate-800 leading-snug">
                            5. Adakah kondisi kesehatan yang perlu dibahas? <span class="text-rose-500">*</span>
                        </h2>
                    </div>
                    <div class="grid grid-cols-1 gap-2.5">
                        @foreach(['Sedang hamil, baru melahirkan, atau menyusui', 'Riwayat bekuan darah atau penyakit jantung', 'Migrain dengan aura atau tekanan darah tinggi', 'Tidak ada kondisi khusus yang saya ketahui'] as $opt)
                            <label class="wizard-option-label flex items-start gap-2.5 p-3.5 rounded-2xl border border-slate-200 hover:border-slate-300 transition cursor-pointer select-none has-checked:border-[#de5187] has-checked:bg-[#fdedf3]/40">
                                <input type="checkbox" name="health_conditions[]" value="{{ $opt }}" data-exclusive-none="{{ str_starts_with($opt, 'Tidak ada') ? '1' : '0' }}" onchange="handleExclusiveCheckbox(this)" class="w-4 h-4 mt-0.5 rounded text-[#de5187] accent-[#de5187]">
                                <span class="text-xs text-slate-700">{{ $opt }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Action Buttons Row -->
            <div class="flex items-center gap-3 pt-6 mt-6 border-t border-slate-100">
                <button
                    type="button"
                    id="btnPrev"
                    onclick="prevStep()"
                    class="flex-1 py-2.5 px-4 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition cursor-pointer text-center"
                >
                    Kembali
                </button>

                <button
                    type="button"
                    id="btnNext"
                    onclick="nextStep()"
                    class="flex-1 py-2.5 px-4 rounded-xl bg-[#de5187] hover:bg-[#c93f73] text-white text-xs font-bold transition shadow-xs cursor-pointer text-center"
                >
                    Mulai Tes
                </button>
            </div>
        </form>
    </div>

</div>
@endsection

@section('scripts')
<script>
    let currentStepIndex = 0; // 0 = Identitas Peserta (Nama), 1..totalQuestions = Pertanyaan Kuis
    const totalQuestions = {{ $totalQuestionsCount }};

    function clearStepError() {
        const alertBox = document.getElementById('wizardValidationAlert');
        if (alertBox) {
            alertBox.classList.add('hidden');
        }
    }

    function showStepError(message) {
        const alertBox = document.getElementById('wizardValidationAlert');
        const alertText = document.getElementById('wizardValidationText');
        if (alertBox && alertText) {
            alertText.textContent = message;
            alertBox.classList.remove('hidden');
            alertBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    }

    function handleExclusiveCheckbox(checkboxEl) {
        clearStepError();
        const stepEl = checkboxEl.closest('.wizard-step');
        if (!stepEl) return;

        const allCheckboxes = stepEl.querySelectorAll('input[type="checkbox"]');
        if (checkboxEl.dataset.exclusiveNone === '1' && checkboxEl.checked) {
            allCheckboxes.forEach((cb) => {
                if (cb !== checkboxEl) {
                    cb.checked = false;
                }
            });
        } else if (checkboxEl.checked) {
            allCheckboxes.forEach((cb) => {
                if (cb.dataset.exclusiveNone === '1') {
                    cb.checked = false;
                }
            });
        }
    }

    function validateCurrentStep() {
        clearStepError();
        const stepEl = document.getElementById(`step-${currentStepIndex}`);
        if (!stepEl) return true;

        const stepType = stepEl.dataset.stepType;

        if (stepType === 'name') {
            const nameInput = document.getElementById('participantNameInput');
            const nameVal = nameInput ? nameInput.value.trim() : '';
            if (nameVal.length < 2) {
                showStepError('Silakan masukkan nama lengkapmu (minimal 2 karakter) terlebih dahulu sebelum memulai tes.');
                if (nameInput) nameInput.focus();
                return false;
            }
            return true;
        }

        if (stepType === 'radio') {
            const checkedRadio = stepEl.querySelector('input[type="radio"]:checked');
            if (!checkedRadio) {
                showStepError('Pertanyaan ini wajib diisi. Silakan pilih salah satu jawaban sebelum melanjutkan.');
                return false;
            }
            return true;
        }

        if (stepType === 'checkbox') {
            const checkedBoxes = stepEl.querySelectorAll('input[type="checkbox"]:checked');
            if (checkedBoxes.length === 0) {
                showStepError('Pertanyaan ini wajib diisi. Pilih minimal satu opsi yang sesuai (atau pilih opsi "Tidak memiliki...").');
                return false;
            }
            return true;
        }

        return true;
    }

    function updateStepUI() {
        for (let i = 0; i <= totalQuestions; i++) {
            const stepEl = document.getElementById(`step-${i}`);
            if (stepEl) {
                stepEl.classList.toggle('hidden', i !== currentStepIndex);
            }
        }

        const counterEl = document.getElementById('stepCounterText');
        const barEl = document.getElementById('stepProgressBar');

        if (currentStepIndex === 0) {
            if (counterEl) counterEl.textContent = 'Langkah Awal: Nama Peserta';
            if (barEl) barEl.style.width = '6%';
        } else {
            if (counterEl) counterEl.textContent = `Langkah ${currentStepIndex} dari ${totalQuestions}`;
            if (barEl) barEl.style.width = `${Math.round((currentStepIndex / totalQuestions) * 100)}%`;
        }

        const btnPrev = document.getElementById('btnPrev');
        const btnNext = document.getElementById('btnNext');

        if (currentStepIndex === 0) {
            btnPrev.disabled = true;
            btnPrev.classList.add('opacity-50', 'cursor-not-allowed');
            btnNext.textContent = 'Mulai Tes';
        } else {
            btnPrev.disabled = false;
            btnPrev.classList.remove('opacity-50', 'cursor-not-allowed');
            btnNext.textContent = currentStepIndex === totalQuestions ? 'Lihat Hasil Analisis' : 'Lanjut';
        }

        if (window.lucide) {
            lucide.createIcons();
        }
    }

    function nextStep() {
        if (!validateCurrentStep()) {
            return;
        }

        if (currentStepIndex < totalQuestions) {
            currentStepIndex++;
            updateStepUI();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        } else {
            document.getElementById('smartKbForm').submit();
        }
    }

    function prevStep() {
        clearStepError();
        if (currentStepIndex > 0) {
            currentStepIndex--;
            updateStepUI();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        updateStepUI();
        const nameInput = document.getElementById('participantNameInput');
        if (nameInput) {
            nameInput.addEventListener('input', clearStepError);
        }
    });
</script>
@endsection
