@extends(Auth::check() && Auth::user()->role === 'user' ? 'layouts.member' : 'layouts.app')

@section('title', 'Hasil Tes Kecocokan KB — ' . ($assessment->participant_name ?? 'Peserta') . ' — FemCare')

@section('content')
@php
    $participantName = $assessment->participant_name ?: 'Peserta FemCare';
    $recommendations = is_array($assessment->top_recommendations) ? $assessment->top_recommendations : [];
    $summaryItems = $assessment->answers['summary_items'] ?? [];
@endphp

<div class="max-w-5xl mx-auto space-y-6">

    <!-- Top Back Navigation & Personalized Title -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <a href="{{ route('assessment.index') }}" class="inline-flex items-center gap-1 text-xs font-bold text-slate-600 hover:text-[#de5187] transition group mb-1.5">
                <i data-lucide="chevron-left" class="w-4 h-4 group-hover:-translate-x-0.5 transition-transform"></i>
                <span>Kembali ke Tes Kecocokan</span>
            </a>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                Hasil Tes Kecocokan KB untuk <span class="text-[#de5187]">{{ $participantName }}</span>
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Rekomendasi disusun berdasarkan kondisi tubuh, kesehatan, dan kenyamananmu • {{ $assessment->created_at->locale('id')->isoFormat('D MMMM Y, HH:mm') }} WIB
            </p>
        </div>

        <a href="{{ route('assessment.index') }}" class="inline-flex shrink-0 items-center gap-1.5 rounded-xl border border-rose-200 bg-white px-4 py-2 text-xs font-bold text-[#b84365] hover:bg-rose-50 transition">
            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
            Ulangi Tes
        </a>
    </div>

    <!-- Personalized Hero Summary Card -->
    @if(!empty($recommendations))
        @php($topMethod = $recommendations[0])
        <section class="rounded-3xl bg-gradient-to-r from-[#fff0f5] via-[#fcedf2] to-[#fbe4ec] border border-rose-100 p-5 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="space-y-1.5">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/90 px-3 py-1 text-[11px] font-bold text-[#b84365] shadow-2xs">
                        <i data-lucide="sparkles" class="w-3.5 h-3.5 text-[#de5187]"></i>
                        Hasil Analisis Pribadi • {{ $participantName }}
                    </span>
                    <h2 class="text-lg sm:text-xl font-extrabold text-[#583050]">
                        Pilihan KB Terbaik untuk {{ $participantName }}: {{ $topMethod['name'] ?? 'Metode KB' }}
                    </h2>
                    <p class="text-xs text-slate-600 max-w-2xl leading-relaxed">
                        Berdasarkan seluruh jawaban mengenai rencana keluarga, kondisi kesehatan, dan kenyamanan {{ $participantName }}, metode ini memiliki tingkat kecocokan tertinggi sebesar <strong>{{ $topMethod['match_percentage'] ?? 0 }}%</strong>.
                    </p>
                </div>

                <div class="shrink-0 rounded-2xl bg-white px-5 py-3.5 text-center border border-rose-100 shadow-2xs">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Skor Kecocokan</p>
                    <p class="text-3xl font-black text-[#de5187] mt-0.5">{{ $topMethod['match_percentage'] ?? 0 }}%</p>
                    <p class="text-[10.5px] font-semibold text-slate-500">{{ $topMethod['category'] ?? '' }}</p>
                </div>
            </div>
        </section>
    @endif

    <!-- Main Grid: Left Top 3 Recommendations & Right Answer Summary -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left Column: Top 3 Rekomendasi Metode KB -->
        <div class="lg:col-span-7 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-extrabold text-slate-800 uppercase tracking-wider">
                    Top 3 Rekomendasi Metode KB
                </h2>
                <span class="text-[11px] text-slate-400 font-medium">Diurutkan dari skor tertinggi</span>
            </div>

            @forelse($recommendations as $index => $rec)
                <article class="bg-white rounded-3xl p-5 border {{ $index === 0 ? 'border-[#de5187]/50 ring-2 ring-[#fcedf2]' : 'border-slate-200/80' }} shadow-2xs space-y-4">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="flex items-start gap-3.5">
                            <div class="w-11 h-11 rounded-2xl {{ $index === 0 ? 'bg-[#de5187] text-white' : 'bg-[#fcedf2] text-[#de5187]' }} flex items-center justify-center font-extrabold text-sm shrink-0">
                                #{{ $index + 1 }}
                            </div>
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-base font-extrabold text-slate-900">
                                        {{ $rec['name'] ?? 'Metode KB' }}
                                    </h3>
                                    @if($index === 0)
                                        <span class="px-2.5 py-0.5 rounded-full bg-[#de5187] text-white text-[10px] font-bold">
                                            Paling Sesuai
                                        </span>
                                    @endif
                                </div>
                                <div class="flex flex-wrap items-center gap-2 mt-1 text-[11px] text-slate-500">
                                    <span class="font-semibold text-slate-700">{{ $rec['category'] ?? '-' }}</span>
                                    <span>•</span>
                                    <span>Durasi: {{ $rec['duration'] ?? '-' }}</span>
                                    <span>•</span>
                                    <span>Efektivitas: <strong class="text-emerald-600">{{ $rec['effectiveness'] ?? '-' }}</strong></span>
                                </div>
                            </div>
                        </div>

                        <div class="text-right">
                            <span class="text-xl font-black {{ ($rec['match_percentage'] ?? 0) >= 80 ? 'text-[#de5187]' : 'text-slate-700' }}">
                                {{ $rec['match_percentage'] ?? 0 }}%
                            </span>
                            <span class="block text-[10px] font-semibold text-slate-400">Kecocokan</span>
                        </div>
                    </div>

                    <!-- Compatibility Progress Bar -->
                    <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full rounded-full {{ $index === 0 ? 'bg-[#de5187]' : 'bg-[#e884aa]' }}" style="width: {{ min(100, max(0, (int) ($rec['match_percentage'] ?? 0))) }}%;"></div>
                    </div>

                    <!-- Badges -->
                    <div class="flex flex-wrap gap-1.5 text-[10.5px] font-bold">
                        <span class="rounded-full px-2.5 py-0.5 {{ !empty($rec['is_hormonal']) ? 'bg-purple-50 text-purple-700' : 'bg-emerald-50 text-emerald-700' }}">
                            {{ !empty($rec['is_hormonal']) ? 'Mengandung Obat/Hormon KB' : 'Alami / Bebas Obat Hormon' }}
                        </span>
                        @if(isset($rec['breastfeeding_safe']))
                            <span class="rounded-full px-2.5 py-0.5 {{ $rec['breastfeeding_safe'] ? 'bg-sky-50 text-sky-700' : 'bg-amber-50 text-amber-700' }}">
                                {{ $rec['breastfeeding_safe'] ? 'Aman untuk Ibu Menyusui' : 'Perlu Evaluasi saat Menyusui' }}
                            </span>
                        @endif
                    </div>

                    @if(!empty($rec['summary']))
                        <p class="text-xs text-slate-600 leading-relaxed">
                            {{ $rec['summary'] }}
                        </p>
                    @endif

                    <!-- Rule-Based Reasons -->
                    @if(!empty($rec['reasons']))
                        <div class="rounded-2xl bg-slate-50/90 border border-slate-100 p-3.5 space-y-1.5">
                            <p class="text-[11px] font-bold text-slate-700 flex items-center gap-1.5">
                                <i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-emerald-600"></i>
                                Mengapa ini cocok untuk {{ $participantName }}:
                            </p>
                            <ul class="space-y-1 text-[11.5px] text-slate-600">
                                @foreach($rec['reasons'] as $reason)
                                    <li class="flex items-start gap-1.5">
                                        <span class="text-emerald-500 mt-0.5">•</span>
                                        <span>{{ $reason }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Clinical Warnings (if any) -->
                    @if(!empty($rec['warnings']))
                        <div class="rounded-2xl bg-amber-50/70 border border-amber-200/70 p-3 space-y-1">
                            <p class="text-[11px] font-bold text-amber-800 flex items-center gap-1.5">
                                <i data-lucide="alert-triangle" class="w-3.5 h-3.5 text-amber-600"></i>
                                Catatan Perhatian Medis:
                            </p>
                            <ul class="space-y-1 text-[11px] text-amber-700">
                                @foreach($rec['warnings'] as $warning)
                                    <li>• {{ $warning }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(!empty($rec['slug']))
                        <div class="pt-1">
                            <a href="{{ route('methods.show', $rec['slug']) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#de5187] hover:text-[#b84365] transition">
                                <span>Pelajari Detail {{ $rec['name'] ?? 'Metode' }}</span>
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>
                    @endif
                </article>
            @empty
                <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center text-xs text-slate-500">
                    Belum ada data metode KB yang cocok untuk ditampilkan.
                </div>
            @endforelse
        </div>

        <!-- Right Column: Ringkasan Profil & Jawaban Peserta -->
        <div class="lg:col-span-5 space-y-4">
            <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-2xs space-y-4">
                <div class="border-b border-slate-100 pb-3">
                    <h3 class="text-sm font-extrabold text-slate-800">
                        Ringkasan Jawaban {{ $participantName }}
                    </h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">
                        Seluruh jawaban yang digunakan untuk menentukan hasil rekomendasi
                    </p>
                </div>

                @if(!empty($summaryItems))
                    <div class="space-y-3 text-xs">
                        @foreach($summaryItems as $idx => $item)
                            <div class="rounded-2xl bg-slate-50/80 border border-slate-100 p-3 space-y-1">
                                <p class="text-[10.5px] font-semibold text-slate-400">
                                    {{ $idx + 1 }}. {{ preg_replace('/^\d+\.\s*/', '', $item['question'] ?? '') }}
                                </p>
                                <p class="text-xs font-bold text-slate-700 leading-snug">
                                    {{ $item['answer'] ?? '-' }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="space-y-2.5 text-xs text-slate-600">
                        @foreach(($assessment->answers ?? []) as $key => $val)
                            @continue(in_array($key, ['participant_name', 'summary_items'], true))
                            <div class="rounded-xl bg-slate-50 p-2.5">
                                <span class="block text-[10px] font-bold uppercase text-slate-400">{{ str_replace('_', ' ', $key) }}</span>
                                <span class="font-semibold text-slate-700">{{ is_array($val) ? implode(', ', $val) : $val }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Medical Disclaimer Card -->
            <div class="rounded-2xl bg-[#fdedf3] border border-rose-100 p-4 flex items-start gap-2.5 text-xs text-[#b84365]">
                <i data-lucide="shield-alert" class="w-4 h-4 shrink-0 mt-0.5"></i>
                <p class="text-[11.5px] leading-relaxed">
                    <strong>Catatan Penting untuk {{ $participantName }}:</strong> Hasil ini membantu kamu mengenal pilihan KB yang paling cocok. Sebelum memakai atau memasang KB, tetap cek tekanan darah dan konsultasi langsung dengan dokter kandungan atau bidan terpercaya ya.
                </p>
            </div>
        </div>

    </div>

    <!-- Recommended Experts Section -->
    @if(isset($experts) && $experts->isNotEmpty())
        <section class="bg-white rounded-3xl border border-slate-200/80 p-5 sm:p-6 shadow-2xs space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm sm:text-base font-extrabold text-slate-800">
                        Konsultasikan Hasil Ini dengan Dokter atau Bidan
                    </h2>
                    <p class="text-xs text-slate-500">
                        Bawa ringkasan hasil {{ $participantName }} saat berkonsultasi untuk validasi medis.
                    </p>
                </div>
                <a href="{{ route('consultation.index') }}" class="text-xs font-bold text-[#de5187] hover:underline">
                    Lihat Semua Tenaga Medis →
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach($experts as $expert)
                    <a href="{{ route('consultation.show', $expert->id) }}" class="group rounded-2xl border border-slate-200/90 p-4 hover:border-[#de5187]/50 hover:shadow-sm transition flex items-center gap-3">
                        <img
                            src="{{ $expert->photo_url }}"
                            alt="{{ $expert->name }}"
                            class="w-12 h-12 rounded-xl object-cover shrink-0 bg-rose-50"
                            onerror="this.onerror=null; this.src='{{ asset('images/experts/dr-anisa.jpg') }}'"
                        >
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-slate-800 truncate group-hover:text-[#de5187]">{{ $expert->name }}</p>
                            <p class="text-[11px] text-slate-500 truncate">{{ $expert->role_type }}</p>
                            <p class="text-[10.5px] font-semibold text-emerald-600 mt-0.5">Rp {{ number_format($expert->consultation_fee, 0, ',', '.') }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Bottom Action Buttons -->
    <div class="flex flex-col sm:flex-row gap-3 pt-1">
        <a href="{{ route('methods.index') }}" class="flex-1 py-3 px-6 rounded-2xl bg-[#de5187] hover:bg-[#c93f73] text-white text-xs font-bold text-center shadow-xs transition">
            Jelajahi Semua Metode KB
        </a>
        <a href="{{ route('consultation.index') }}" class="flex-1 py-3 px-6 rounded-2xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold text-center transition">
            Booking Konsultasi Bidan / Dokter
        </a>
    </div>

</div>
@endsection
