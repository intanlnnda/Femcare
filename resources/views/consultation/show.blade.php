@extends(Auth::check() && Auth::user()->role === 'user' ? 'layouts.member' : 'layouts.app')

@section('title', 'Detail Dokter — ' . $expert->name . ' — FemCare')

@section('content')
<div class="space-y-6 max-w-5xl mx-auto pb-10">
    <!-- Top Back Navigation -->
    <div>
        <a href="{{ route('consultation.index') }}" class="inline-flex items-center gap-2 text-slate-800 hover:text-[#de5187] font-bold text-lg sm:text-xl transition">
            <i data-lucide="chevron-left" class="w-6 h-6 text-[#de5187]"></i>
            <span>Detail Dokter</span>
        </a>
    </div>

    <!-- Doctor Header Profile Card -->
    <div class="bg-white rounded-3xl p-6 sm:p-7 border border-pink-100 shadow-sm flex flex-col sm:flex-row sm:items-center gap-5">
        <img src="{{ $expert->photo_url ?: asset('images/experts/dr-anisa.jpg') }}" alt="{{ $expert->name }}" onerror="this.onerror=null; this.src='{{ asset('images/experts/dr-anisa.jpg') }}';" class="w-20 h-20 sm:w-24 sm:h-24 rounded-full object-cover border-2 border-pink-200 shadow-sm shrink-0">
        <div class="space-y-1">
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">{{ $expert->name }}</h1>
            <p class="text-xs sm:text-sm text-slate-600 font-medium leading-relaxed">
                {{ $expert->title ?: 'Spesialis Kandungan' }}<br>
                <span class="text-slate-500">{{ $expert->clinic_name ?: 'RS Sehat Bersama' }}</span>
            </p>
            <div class="flex items-center gap-1.5 text-xs text-amber-500 font-bold pt-1">
                <i data-lucide="star" class="w-4 h-4 fill-amber-400 text-amber-400"></i>
                <span class="text-slate-800">{{ number_format($expert->rating ?: 4.8, 1) }}</span>
                <span class="text-slate-400 font-normal">({{ $expert->reviews_count ?: 120 }} ulasan)</span>
            </div>
            <p class="text-xs font-semibold text-[#de5187] pt-1">
                Kesehatan reproduksi • Pilihan kontrasepsi • Edukasi KB
            </p>
        </div>
    </div>

    <!-- 2 Columns Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Left Column: About & Reviews (7 cols) -->
        <div class="lg:col-span-7 space-y-6">
            <!-- Tentang Konsultasi Card -->
            <div class="bg-white rounded-3xl p-6 sm:p-7 border border-pink-100 shadow-sm space-y-4">
                <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Tentang konsultasi</h2>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    {{ $expert->bio ?: 'Konsultasi dengan spesialis kandungan untuk membahas kebutuhan kesehatan reproduksi dan pilihan KB. Siapkan pertanyaan, riwayat kesehatan, serta obat yang sedang digunakan.' }}
                </p>

                <div class="pt-2 space-y-2">
                    <h3 class="text-xs sm:text-sm font-bold text-slate-800">Topik yang dapat kamu diskusikan</h3>
                    <ul class="space-y-1.5 text-xs sm:text-sm text-slate-600">
                        <li class="flex items-start gap-2">
                            <span class="text-slate-400">•</span>
                            <span>Membandingkan manfaat dan keterbatasan metode KB.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-slate-400">•</span>
                            <span>Perubahan pola haid dan keluhan terkait penggunaan KB.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-slate-400">•</span>
                            <span>Rencana kehamilan dan penilaian kelayakan medis.</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Penilaian Pengguna Card -->
            <div class="bg-white rounded-3xl p-6 sm:p-7 border border-pink-100 shadow-sm space-y-2">
                <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Penilaian pengguna</h2>
                <div class="flex items-baseline gap-2 pt-1">
                    <span class="text-amber-500 font-extrabold text-2xl flex items-center gap-1.5">
                        <i data-lucide="star" class="w-6 h-6 fill-amber-400 text-amber-400 inline"></i>
                        {{ number_format($expert->rating ?: 4.8, 1) }}
                    </span>
                    <span class="text-slate-500 font-bold text-sm">/ 5</span>
                </div>
                <p class="text-xs text-slate-500">Berdasarkan {{ $expert->reviews_count ?: 120 }} ulasan</p>
                <p class="text-[11px] text-slate-400 pt-1 leading-relaxed">
                    Penilaian pengguna tidak menjamin hasil konsultasi tertentu.
                </p>
            </div>
        </div>

        <!-- Right Column: Booking Card (5 cols) -->
        <div class="lg:col-span-5 space-y-4">
            <!-- Rencanakan Konsultasimu Card -->
            <div class="bg-[#fafbfc] rounded-3xl p-6 sm:p-7 border border-pink-100 shadow-sm space-y-5">
                <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Rencanakan konsultasimu</h2>

                <form action="{{ route('consultation.book') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="expert_id" value="{{ $expert->id }}">
                    <input type="hidden" name="patient_name" value="{{ Auth::user()?->name ?? 'Michel' }}">
                    <input type="hidden" name="patient_phone" value="{{ Auth::user()?->phone ?? '081234567890' }}">
                    <input type="hidden" name="patient_email" value="{{ Auth::user()?->email ?? 'user@com' }}">
                    <input type="hidden" name="consultation_type" value="online">
                    <input type="hidden" name="booking_date" value="{{ now()->addDay()->toDateString() }}">
                    <input type="hidden" name="booking_time" value="09.00 WIB">
                    <input type="hidden" name="patient_notes" value="Pilihan Implan & IUD">

                    <div class="space-y-1">
                        <label class="text-[11px] font-semibold text-slate-500 uppercase tracking-wide">Mode tersedia pada contoh ini</label>
                        <div class="text-xs sm:text-sm font-bold text-slate-800">
                            Chat Konsultasi
                        </div>
                    </div>

                    <div class="space-y-1">
                        <label class="text-[11px] font-semibold text-slate-500 uppercase tracking-wide">Jadwal yang dipilih</label>
                        <div class="text-xs sm:text-sm font-bold text-slate-800">
                            Senin, 14 April 2025
                        </div>
                    </div>

                    <div class="space-y-1">
                        <label class="text-[11px] font-semibold text-slate-500 uppercase tracking-wide">Waktu</label>
                        <div class="text-xs sm:text-sm font-bold text-slate-800">
                            09.00 WIB
                        </div>
                    </div>

                    <div class="pt-2 space-y-2">
                        <button type="submit" class="w-full py-3 px-6 bg-[#de5187] hover:bg-[#c93f74] text-white font-bold text-sm rounded-full shadow-md shadow-pink-200 transition-all text-center cursor-pointer">
                            Pilih Jadwal
                        </button>
                        <p class="text-[11px] text-slate-400 text-center">
                            Kamu akan memeriksa data sebelum booking dikonfirmasi.
                        </p>
                    </div>
                </form>
            </div>

            <!-- Emergency Alert Card -->
            <div class="p-4 rounded-2xl bg-[#fdedf3] border border-[#f9ccd9] text-xs text-slate-700 flex items-start gap-2.5 leading-relaxed">
                <i data-lucide="info" class="w-4 h-4 text-[#de5187] shrink-0 mt-0.5"></i>
                <p>
                    Chat tidak menggantikan pemeriksaan fisik. Untuk keadaan darurat, segera cari pertolongan medis langsung.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection