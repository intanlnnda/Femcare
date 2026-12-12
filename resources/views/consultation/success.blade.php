@extends(Auth::check() && Auth::user()->role === 'user' ? 'layouts.member' : 'layouts.app')

@section('title', 'Booking Berhasil — FemCare')

@section('content')
<div class="space-y-6 max-w-5xl mx-auto pb-10">
    <!-- Top Back Navigation -->
    <div>
        <a href="{{ route('consultation.index') }}" class="inline-flex items-center gap-2 text-slate-800 hover:text-[#de5187] font-bold text-lg sm:text-xl transition">
            <i data-lucide="chevron-left" class="w-6 h-6 text-[#de5187]"></i>
            <span>Booking Berhasil</span>
        </a>
    </div>

    <!-- Center Hero Icon & Title -->
    <div class="text-center py-4 space-y-2">
        <div class="w-14 h-14 rounded-full bg-[#fdedf3] text-[#de5187] flex items-center justify-center mx-auto border border-[#f9ccd9] shadow-xs">
            <i data-lucide="check" class="w-7 h-7 stroke-[2.5]"></i>
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Janji konsultasimu sudah dibuat!</h1>
        <p class="text-xs sm:text-sm text-slate-500 max-w-lg mx-auto">
            Detail janji dapat kamu lihat kembali melalui Riwayat Konsultasi.
        </p>
    </div>

    <!-- 2 Columns Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left: Detail Janji (7 cols) -->
        <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-7 border border-pink-100 shadow-sm space-y-5">
            <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Detail janji</h2>

            <!-- Doctor Snippet -->
            <div class="flex items-center gap-4 pb-4 border-b border-slate-100">
                <img src="{{ $booking->expert?->photo_url ?: asset('images/experts/dr-anisa.jpg') }}" alt="{{ $booking->expert?->name ?? 'Dr. Anisa Putri, Sp.OG' }}" onerror="this.onerror=null; this.src='{{ asset('images/experts/dr-anisa.jpg') }}';" class="w-16 h-16 rounded-full object-cover border-2 border-pink-200 shrink-0">
                <div class="space-y-0.5">
                    <h3 class="text-sm sm:text-base font-extrabold text-slate-900">{{ $booking->expert?->name ?? 'Dr. Anisa Putri, Sp.OG' }}</h3>
                    <p class="text-xs text-slate-500 font-medium">
                        {{ $booking->expert?->title ?: 'Spesialis Kandungan' }}<br>
                        {{ $booking->expert?->clinic_name ?: 'RS Sehat Bersama' }}
                    </p>
                    <div class="flex items-center gap-1 text-[11px] text-amber-500 font-bold pt-0.5">
                        <i data-lucide="star" class="w-3.5 h-3.5 fill-amber-400 text-amber-400"></i>
                        <span class="text-slate-800">{{ number_format($booking->expert?->rating ?: 4.8, 1) }}</span>
                        <span class="text-slate-400 font-normal">({{ $booking->expert?->reviews_count ?: 120 }} ulasan)</span>
                    </div>
                </div>
            </div>

            <!-- Booking Info Fields -->
            <div class="space-y-3 text-xs sm:text-sm">
                <div class="space-y-0.5">
                    <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wide">Nomor booking</span>
                    <p class="font-bold text-slate-800 font-mono">{{ $booking->booking_code ?? 'FC-140425-001' }}</p>
                </div>

                <div class="space-y-0.5">
                    <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wide">Jadwal</span>
                    <p class="font-bold text-slate-800">
                        {{ \Carbon\Carbon::parse($booking->booking_date)->locale('id')->isoFormat('dddd, D MMMM Y') }} • {{ $booking->booking_time }}
                    </p>
                </div>

                <div class="space-y-0.5">
                    <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wide">Mode</span>
                    <p class="font-bold text-slate-800">Chat Konsultasi</p>
                </div>

                <div class="space-y-0.5">
                    <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wide">Pasien</span>
                    <p class="font-bold text-slate-800">{{ $booking->patient_name ?? 'Michel' }}</p>
                </div>
            </div>

            <!-- Confirmed Green Alert Box -->
            <div class="p-3.5 rounded-2xl bg-[#edf7ed] border border-[#c3e6cb] text-xs text-emerald-800 flex items-center gap-2 font-medium">
                <i data-lucide="check-circle" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                <span>Status: Terkonfirmasi • Jadwal contoh mengikuti pilihanmu.</span>
            </div>
        </div>

        <!-- Right: Action Cards (5 cols) -->
        <div class="lg:col-span-5 space-y-5">
            <!-- Jangan lewatkan jadwalmu -->
            <div class="bg-white rounded-3xl p-6 sm:p-7 border border-pink-100 shadow-sm space-y-4">
                <h3 class="text-base sm:text-lg font-extrabold text-slate-900">Jangan lewatkan jadwalmu</h3>

                <label class="flex items-start gap-2.5 text-xs text-slate-700 cursor-pointer">
                    <input type="checkbox" checked class="mt-0.5 rounded text-[#de5187] focus:ring-[#de5187] border-pink-300">
                    <span>Aktifkan pengingat 30 menit sebelum konsultasi</span>
                </label>
                <p class="text-[11px] text-slate-400 leading-relaxed">
                    Pengingat mengikuti preferensi notifikasi akun dan izin perangkatmu.
                </p>

                <div class="space-y-2.5 pt-1">
                    <button type="button" onclick="alert('Pengingat telah ditambahkan ke kalender Anda!')" class="w-full py-2.5 px-4 rounded-full border border-[#de5187] text-[#de5187] hover:bg-pink-50 font-bold text-xs text-center transition cursor-pointer">
                        Tambahkan ke Kalender
                    </button>
                    <a href="{{ route('consultation.chat', $booking->id) }}" class="block w-full py-2.5 px-4 rounded-full bg-[#de5187] hover:bg-[#c93f74] text-white font-bold text-xs text-center transition shadow-xs cursor-pointer">
                        Lihat Janji Konsultasi
                    </a>
                </div>
            </div>

            <!-- Sebelum konsultasi -->
            <div class="bg-white rounded-3xl p-6 sm:p-7 border border-pink-100 shadow-sm space-y-4">
                <h3 class="text-base sm:text-lg font-extrabold text-slate-900">Sebelum konsultasi</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Pastikan koneksi tersedia dan siapkan pertanyaan. Pemeriksaan langsung dapat disarankan bila dibutuhkan.
                </p>
                <a href="{{ route('dashboard') }}" class="block w-full py-2.5 px-4 rounded-full border border-[#de5187] text-[#de5187] hover:bg-pink-50 font-bold text-xs text-center transition cursor-pointer">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>
@endsection