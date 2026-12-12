@extends(Auth::check() && Auth::user()->role === 'user' ? 'layouts.member' : 'layouts.app')

@section('title', 'Riwayat — FemCare')

@section('content')
<div class="space-y-6 max-w-6xl mx-auto pb-10" x-data="{ activeTab: 'konsultasi' }">
    <!-- Top Back Navigation & Header -->
    <div class="space-y-1">
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-slate-800 hover:text-[#de5187] font-bold text-lg sm:text-xl transition">
            <i data-lucide="chevron-left" class="w-6 h-6 text-[#de5187]"></i>
            <span>Riwayat</span>
        </a>
        <p class="text-xs sm:text-sm text-slate-500">
            Temukan kembali hasil tes, konsultasi, dan jadwal yang pernah kamu buat.
        </p>
    </div>

    <!-- Tab Pills -->
    <div class="flex items-center gap-2 border-b border-slate-100 pb-2">
        <button type="button" @click="activeTab = 'tes'" :class="activeTab === 'tes' ? 'bg-[#de5187] text-white shadow-xs' : 'bg-white text-slate-600 hover:bg-pink-50 border border-slate-200'" class="px-5 py-2 rounded-full font-bold text-xs transition cursor-pointer">
            Tes KB
        </button>
        <button type="button" @click="activeTab = 'konsultasi'" :class="activeTab === 'konsultasi' ? 'bg-[#de5187] text-white shadow-xs' : 'bg-white text-slate-600 hover:bg-pink-50 border border-slate-200'" class="px-5 py-2 rounded-full font-bold text-xs transition cursor-pointer">
            Konsultasi
        </button>
        <button type="button" @click="activeTab = 'jadwal'" :class="activeTab === 'jadwal' ? 'bg-[#de5187] text-white shadow-xs' : 'bg-white text-slate-600 hover:bg-pink-50 border border-slate-200'" class="px-5 py-2 rounded-full font-bold text-xs transition cursor-pointer">
            Jadwal
        </button>
    </div>

    <!-- TAB 1: KONSULTASI (Default) -->
    <div x-show="activeTab === 'konsultasi'" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left: Riwayat Konsultasi (7 cols) -->
        <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-7 border border-pink-100 shadow-sm space-y-5">
            <div class="space-y-0.5">
                <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Riwayat Konsultasi</h2>
                <p class="text-xs text-slate-400">
                    {{ $consultationHistories->count() > 0 ? $consultationHistories->count() : 3 }} aktivitas • Semua status
                </p>
            </div>

            <!-- List Activities -->
            <div class="space-y-4 pt-1">
                @php
                    $allKbHistories = ($currentHistories ?? collect())->concat($pastHistories ?? collect());
                @endphp
                @if($allKbHistories->isNotEmpty())
                    <div class="rounded-2xl border border-rose-100 bg-rose-50/40 p-4 space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#b84365]">Catatan &amp; Evaluasi Riwayat Medis KB</p>
                            <a href="{{ route('consultation.my-bookings') }}" class="text-[11px] font-bold text-[#de5187] hover:underline">Lihat Konsultasi Saya</a>
                        </div>
                        @foreach($allKbHistories as $kbItem)
                            @php
                                $reviewMeta = match($kbItem->review_status) {
                                    'follow_up', 'needs_follow_up' => ['bg' => 'bg-amber-50 text-amber-800 border border-amber-200', 'label' => 'Perlu tindak lanjut'],
                                    'reviewed' => ['bg' => 'bg-emerald-50 text-emerald-700 border border-emerald-200', 'label' => 'Ditinjau Bidan'],
                                    default => ['bg' => 'bg-slate-100 text-slate-600 border border-slate-200', 'label' => 'Menunggu tinjauan'],
                                };
                            @endphp
                            <div class="rounded-xl border border-rose-100 bg-white p-3 text-xs text-slate-700">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <p class="font-bold text-slate-800">{{ $kbItem->method_name }}</p>
                                    <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold {{ $reviewMeta['bg'] }}">{{ $reviewMeta['label'] }}</span>
                                </div>
                                @if($kbItem->doctor_bidan_name)
                                    <p class="mt-1 text-[11px] text-slate-500">Penanggung jawab: {{ $kbItem->doctor_bidan_name }}</p>
                                @endif
                                @if($kbItem->review_notes)
                                    <p class="mt-2 rounded-lg bg-slate-50 px-2.5 py-2 text-[11px] text-slate-700">
                                        <span class="font-semibold text-slate-800">Catatan Bidan:</span> {{ $kbItem->review_notes }}
                                    </p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif

                @if($consultationHistories->isNotEmpty())
                    @foreach($consultationHistories as $item)
                        @php
                            $statusBadge = match($item->status) {
                                'completed' => ['bg' => 'bg-emerald-50 text-emerald-700 border border-emerald-200', 'label' => 'Selesai ditangani', 'btn' => 'Lihat Ringkasan'],
                                'confirmed' => ['bg' => 'bg-sky-50 text-sky-700 border border-sky-200', 'label' => 'Dikonfirmasi Bidan', 'btn' => 'Lihat Detail'],
                                'pending' => ['bg' => 'bg-amber-50 text-amber-700 border border-amber-200', 'label' => 'Menunggu Konfirmasi', 'btn' => 'Lihat Janji'],
                                default => ['bg' => 'bg-slate-100 text-slate-600 border border-slate-200', 'label' => 'Dibatalkan', 'btn' => 'Lihat Detail']
                            };
                        @endphp
                        <div class="p-4 rounded-2xl border border-slate-100 hover:border-pink-200 transition bg-[#fafbfc] flex items-start justify-between gap-4">
                            <div class="flex items-start gap-3">
                                <span class="w-2.5 h-2.5 rounded-full border-2 border-[#de5187] bg-white mt-1.5 shrink-0"></span>
                                <div class="space-y-1">
                                    <h3 class="text-xs sm:text-sm font-bold text-slate-900">
                                        {{ $item->patient_notes ? 'Konsultasi: ' . \Illuminate\Support\Str::limit($item->patient_notes, 30) : 'Konsultasi KB' }}
                                    </h3>
                                    <p class="text-xs text-slate-500 font-medium">{{ $item->expert?->name ?? 'Dr. Anisa Putri, Sp.OG' }}</p>
                                    <p class="text-[11px] text-slate-400">
                                        {{ \Carbon\Carbon::parse($item->booking_date)->locale('id')->isoFormat('D MMM Y') }} • {{ $item->booking_time }} • {{ ucfirst($item->consultation_type) }}
                                    </p>
                                    <span class="inline-block text-[10px] font-bold px-2 py-0.5 rounded-full {{ $statusBadge['bg'] }}">
                                        {{ $statusBadge['label'] }}
                                    </span>
                                    @if($item->booking_code)
                                        <span class="ml-1.5 text-[10px] font-medium text-slate-400">{{ $item->booking_code }}</span>
                                    @endif
                                    @if($item->doctor_diagnosis || $item->doctor_prescription)
                                        <div class="mt-2.5 rounded-xl border border-emerald-100 bg-emerald-50/70 p-2.5 text-[11px] text-slate-700 space-y-1">
                                            <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-700">Ringkasan Penanganan Bidan</p>
                                            @if($item->doctor_diagnosis)
                                                <p><span class="font-semibold text-slate-800">Catatan:</span> {{ $item->doctor_diagnosis }}</p>
                                            @endif
                                            @if($item->doctor_prescription)
                                                <p><span class="font-semibold text-slate-800">Tindak lanjut:</span> {{ $item->doctor_prescription }}</p>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="shrink-0 self-center">
                                <a href="{{ route('consultation.chat', $item->id) }}" class="inline-block px-3 py-1.5 rounded-full border border-[#de5187] text-[#de5187] hover:bg-pink-50 font-bold text-[11px] transition">
                                    {{ $statusBadge['btn'] }}
                                </a>
                            </div>
                        </div>
                    @endforeach
                @else
                    <!-- Demo Fallback Data as shown in Figma Mockup -->
                    <div class="p-4 rounded-2xl border border-slate-100 bg-[#fafbfc] flex items-start justify-between gap-4">
                        <div class="flex items-start gap-3">
                            <span class="w-2.5 h-2.5 rounded-full border-2 border-[#de5187] bg-white mt-1.5 shrink-0"></span>
                            <div class="space-y-1">
                                <h3 class="text-xs sm:text-sm font-bold text-slate-900">Konsultasi pilihan metode KB</h3>
                                <p class="text-xs text-slate-500 font-medium">Dr. Anisa Putri, Sp.OG</p>
                                <p class="text-[11px] text-slate-400">14 Apr 2025 • 09.00 WIB • Chat</p>
                                <span class="inline-block text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Selesai
                                </span>
                            </div>
                        </div>
                        <div class="shrink-0 self-center">
                            <a href="{{ route('consultation.chat') }}" class="inline-block px-3 py-1.5 rounded-full border border-[#de5187] text-[#de5187] hover:bg-pink-50 font-bold text-[11px] transition">
                                Lihat Ringkasan
                            </a>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl border border-slate-100 bg-[#fafbfc] flex items-start justify-between gap-4">
                        <div class="flex items-start gap-3">
                            <span class="w-2.5 h-2.5 rounded-full border-2 border-[#de5187] bg-white mt-1.5 shrink-0"></span>
                            <div class="space-y-1">
                                <h3 class="text-xs sm:text-sm font-bold text-slate-900">Konsultasi tindak lanjut KB</h3>
                                <p class="text-xs text-slate-500 font-medium">Dr. Anisa Putri, Sp.OG</p>
                                <p class="text-[11px] text-slate-400">20 Apr 2025 • 09.00 WIB • Chat</p>
                                <span class="inline-block text-[10px] font-bold px-2 py-0.5 rounded-full bg-pink-50 text-[#de5187] border border-pink-200">
                                    Terjadwal
                                </span>
                            </div>
                        </div>
                        <div class="shrink-0 self-center">
                            <a href="{{ route('consultation.chat') }}" class="inline-block px-3 py-1.5 rounded-full border border-[#de5187] text-[#de5187] hover:bg-pink-50 font-bold text-[11px] transition">
                                Lihat Janji
                            </a>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl border border-slate-100 bg-[#fafbfc] flex items-start justify-between gap-4">
                        <div class="flex items-start gap-3">
                            <span class="w-2.5 h-2.5 rounded-full border-2 border-slate-400 bg-white mt-1.5 shrink-0"></span>
                            <div class="space-y-1">
                                <h3 class="text-xs sm:text-sm font-bold text-slate-900">Konsultasi kesehatan reproduksi</h3>
                                <p class="text-xs text-slate-500 font-medium">Dr. Anisa Putri, Sp.OG</p>
                                <p class="text-[11px] text-slate-400">10 Apr 2025 • 13.00 WIB • Chat</p>
                                <span class="inline-block text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 border border-slate-200">
                                    Dibatalkan
                                </span>
                            </div>
                        </div>
                        <div class="shrink-0 self-center">
                            <button type="button" class="inline-block px-3 py-1.5 rounded-full border border-slate-300 text-slate-600 hover:bg-slate-50 font-bold text-[11px] transition">
                                Lihat Detail
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Right: Tes KB Terakhir & Jadwal Terbaru (5 cols) -->
        <div class="lg:col-span-5 space-y-5">
            <!-- Tes KB Terakhir Card -->
            <div class="bg-white rounded-3xl p-6 sm:p-7 border border-pink-100 shadow-sm space-y-4">
                <h3 class="text-base sm:text-lg font-extrabold text-slate-900">Tes KB terakhir</h3>

                <div class="space-y-3 text-xs sm:text-sm">
                    <div class="space-y-0.5">
                        <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide">Tanggal</span>
                        <p class="font-bold text-slate-800">
                            {{ $latestAssessment ? \Carbon\Carbon::parse($latestAssessment->created_at)->locale('id')->isoFormat('D MMM Y') : '12 Apr 2025' }}
                        </p>
                    </div>

                    <div class="space-y-0.5">
                        <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide">Status</span>
                        <p class="font-bold text-slate-800">Selesai • 5 dari 5 langkah</p>
                    </div>

                    <p class="text-xs text-slate-600 leading-relaxed pt-1">
                        Preferensi: Jangka panjang, tanpa rutinitas harian, terbuka untuk hormonal.
                    </p>
                </div>

                <div class="pt-2">
                    <a href="{{ route('assessment.index') }}" class="block w-full py-2.5 px-4 rounded-full border border-[#de5187] text-[#de5187] hover:bg-pink-50 font-bold text-xs text-center transition">
                        Lihat Hasil Tes
                    </a>
                </div>
            </div>

            <!-- Jadwal Terbaru Card -->
            <div class="bg-white rounded-3xl p-6 sm:p-7 border border-pink-100 shadow-sm space-y-4">
                <h3 class="text-base sm:text-lg font-extrabold text-slate-900">Jadwal terbaru</h3>

                <div class="space-y-1.5 text-xs sm:text-sm">
                    <h4 class="font-bold text-slate-900">{{ $latestSchedule?->title ?? 'Konsultasi tindak lanjut' }}</h4>
                    <p class="text-xs text-slate-500">
                        {{ $latestSchedule ? \Carbon\Carbon::parse($latestSchedule->schedule_date)->locale('id')->isoFormat('D MMM Y') . ' • ' . substr($latestSchedule->schedule_time, 0, 5) . ' WIB' : '20 Apr 2025 • 09.00 WIB' }}
                    </p>
                    <p class="text-[11px] text-[#de5187] font-medium pt-1">
                        Reminder aktif • 30 menit sebelumnya
                    </p>
                </div>

                <div class="pt-2">
                    <a href="{{ route('schedules.index') }}" class="block w-full py-2.5 px-4 rounded-full border border-[#de5187] text-[#de5187] hover:bg-pink-50 font-bold text-xs text-center transition">
                        Lihat Semua Jadwal
                    </a>
                </div>
            </div>

            <!-- Info Alert -->
            <div class="p-4 rounded-2xl bg-[#fdedf3] border border-[#f9ccd9] text-xs text-slate-700 flex items-start gap-2.5 leading-relaxed">
                <i data-lucide="info" class="w-4 h-4 text-[#de5187] shrink-0 mt-0.5"></i>
                <p>
                    Hasil tes adalah ringkasan preferensi, bukan diagnosis atau penilaian kelayakan medis.
                </p>
            </div>
        </div>
    </div>

    <!-- TAB 2: TES KB -->
    <div x-show="activeTab === 'tes'" style="display: none;" class="bg-white rounded-3xl p-6 sm:p-7 border border-pink-100 shadow-sm space-y-4">
        <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Riwayat Tes Kecocokan KB</h2>
        <div class="p-4 rounded-2xl border border-slate-100 bg-[#fafbfc] flex items-center justify-between">
            <div class="space-y-1">
                <h3 class="text-sm font-bold text-slate-900">Tes Smart KB — Implan & IUD</h3>
                <p class="text-xs text-slate-500">Diselesaikan pada 12 Apr 2025 • Rekomendasi teratas: Implan (90%)</p>
            </div>
            <a href="{{ route('assessment.index') }}" class="px-4 py-2 rounded-full border border-[#de5187] text-[#de5187] font-bold text-xs hover:bg-pink-50 transition">
                Buka Hasil Tes
            </a>
        </div>
    </div>

    <!-- TAB 3: JADWAL -->
    <div x-show="activeTab === 'jadwal'" style="display: none;" class="bg-white rounded-3xl p-6 sm:p-7 border border-pink-100 shadow-sm space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Riwayat Jadwal & Pengingat</h2>
            <a href="{{ route('schedules.index') }}" class="px-4 py-2 rounded-full bg-[#de5187] text-white font-bold text-xs hover:bg-[#c93f74] transition">
                Buka Halaman Jadwal
            </a>
        </div>
        <div class="p-4 rounded-2xl border border-slate-100 bg-[#fafbfc] flex items-center justify-between">
            <div class="space-y-1">
                <h3 class="text-sm font-bold text-slate-900">Konsultasi tindak lanjut KB</h3>
                <p class="text-xs text-slate-500">20 Apr 2025 • 09.00 WIB • Dr. Anisa Putri, Sp.OG</p>
            </div>
            <span class="text-xs font-bold text-emerald-700 bg-emerald-50 px-3 py-1 rounded-full border border-emerald-200">
                Aktif
            </span>
        </div>
    </div>
</div>
@endsection