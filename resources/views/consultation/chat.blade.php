@extends(Auth::check() && Auth::user()->role === 'user' ? 'layouts.member' : 'layouts.app')

@section('title', 'Chat Konsultasi — FemCare')

@section('content')
<div class="space-y-6 max-w-6xl mx-auto pb-10">
    <!-- Top Back Navigation -->
    <div>
        <a href="{{ route('consultation.index') }}" class="inline-flex items-center gap-2 text-slate-800 hover:text-[#de5187] font-bold text-lg sm:text-xl transition">
            <i data-lucide="chevron-left" class="w-6 h-6 text-[#de5187]"></i>
            <span>Chat Konsultasi</span>
        </a>
    </div>

    <!-- 2 Columns Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left: Chat Window (8 cols) -->
        <div class="lg:col-span-8 bg-white rounded-3xl p-6 border border-pink-100 shadow-sm space-y-4">
            <!-- Doctor Header Info -->
            <div class="flex items-center gap-4 pb-4 border-b border-slate-100">
                <img src="{{ $booking->expert?->photo_url ?: asset('images/experts/dr-anisa.jpg') }}" alt="{{ $booking->expert?->name ?? 'Dr. Anisa Putri, Sp.OG' }}" onerror="this.onerror=null; this.src='{{ asset('images/experts/dr-anisa.jpg') }}';" class="w-12 h-12 rounded-full object-cover border-2 border-pink-200">
                <div>
                    @php
                        $chatStatusMeta = match($booking?->status) {
                            'completed' => ['dot' => 'bg-emerald-500', 'text' => 'Sesi konsultasi selesai ditangani • Ringkasan tersedia'],
                            'confirmed' => ['dot' => 'bg-sky-500 animate-pulse', 'text' => 'Dikonfirmasi Bidan • Sesi konsultasi aktif'],
                            'cancelled' => ['dot' => 'bg-slate-400', 'text' => 'Konsultasi dibatalkan'],
                            default => ['dot' => 'bg-amber-400 animate-pulse', 'text' => 'Menunggu konfirmasi Bidan • Chat'],
                        };
                    @endphp
                    <h2 class="text-sm sm:text-base font-extrabold text-slate-900">{{ $booking?->expert?->name ?? 'Bdn. Ayu Rahma' }}</h2>
                    <p class="text-xs text-slate-500 flex items-center gap-1.5 mt-0.5">
                        <span class="w-2 h-2 rounded-full {{ $chatStatusMeta['dot'] }}"></span>
                        <span>{{ $chatStatusMeta['text'] }}</span>
                    </p>
                </div>
            </div>

            <!-- Privacy Alert -->
            <div class="p-3.5 rounded-2xl bg-[#fdedf3] border border-[#f9ccd9] text-xs text-slate-700 flex items-start gap-2.5 leading-relaxed">
                <i data-lucide="info" class="w-4 h-4 text-[#de5187] shrink-0 mt-0.5"></i>
                <p>
                    Jaga privasimu: bagikan hanya informasi yang relevan. Jangan kirim password atau kode OTP dalam chat.
                </p>
            </div>

            <!-- Chat Date Divider -->
            <div class="text-center py-2">
                <span class="text-[11px] font-medium text-slate-400">
                    @if($booking)
                        {{ $booking->booking_date->locale('id')->translatedFormat('l, d F Y') }} • {{ str_contains($booking->booking_time, 'WIB') ? $booking->booking_time : $booking->booking_time . ' WIB' }}
                    @else
                        Jadwal belum dipilih • Konsultasi FemCare
                    @endif
                </span>
            </div>

            <!-- Chat Messages Container -->
            <div id="chatMessages" class="space-y-4 py-2 min-h-[360px] max-h-[500px] overflow-y-auto pr-1">
                <!-- Message 1 (Doctor) -->
                <div class="flex flex-col items-start max-w-xl">
                    <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs space-y-1">
                        <span class="text-[11px] font-bold text-slate-700 block">Dokter</span>
                        <p class="text-xs sm:text-sm text-slate-700 leading-relaxed">
                            Selamat pagi, {{ Auth::user()?->name ?? 'Michel' }}. Saya {{ $booking->expert?->name ?? 'Dr. Anisa' }}. Apa yang ingin kamu diskusikan hari ini?
                        </p>
                        <span class="text-[10px] text-slate-400 block text-right">09.00 WIB</span>
                    </div>
                </div>

                <!-- Message 2 (You) -->
                <div class="flex flex-col items-end max-w-xl ml-auto">
                    <div class="bg-[#fdedf3] rounded-2xl p-4 border border-[#f9ccd9] space-y-1">
                        <span class="text-[11px] font-bold text-[#de5187] block">Kamu</span>
                        <p class="text-xs sm:text-sm text-slate-800 leading-relaxed">
                            Pagi Dok. Saya ingin menunda kehamilan beberapa tahun dan tidak ingin mengingat KB setiap hari. Apa beda Implan dan IUD?
                        </p>
                        <span class="text-[10px] text-slate-400 block text-right">09.01 WIB</span>
                    </div>
                </div>

                <!-- Message 3 (Doctor) -->
                <div class="flex flex-col items-start max-w-xl">
                    <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs space-y-1">
                        <span class="text-[11px] font-bold text-slate-700 block">Dokter</span>
                        <p class="text-xs sm:text-sm text-slate-700 leading-relaxed">
                            Keduanya metode jangka panjang. Implan mengandung progestin. IUD ada jenis tembaga dan hormonal, dengan efek pada haid yang berbeda. Kelayakan perlu dinilai dari riwayat kesehatan.
                        </p>
                        <span class="text-[10px] text-slate-400 block text-right">09.03 WIB</span>
                    </div>
                </div>

                <!-- Message 4 (You) -->
                <div class="flex flex-col items-end max-w-xl ml-auto">
                    <div class="bg-[#fdedf3] rounded-2xl p-4 border border-[#f9ccd9] space-y-1">
                        <span class="text-[11px] font-bold text-[#de5187] block">Kamu</span>
                        <p class="text-xs sm:text-sm text-slate-800 leading-relaxed">
                            Kalau saya belum pernah menggunakan KB, apa yang perlu saya siapkan untuk konsultasi langsung?
                        </p>
                        <span class="text-[10px] text-slate-400 block text-right">09.04 WIB</span>
                    </div>
                </div>

                <!-- Message 5 (Doctor) -->
                <div class="flex flex-col items-start max-w-xl">
                    <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs space-y-1">
                        <span class="text-[11px] font-bold text-slate-700 block">Dokter</span>
                        <p class="text-xs sm:text-sm text-slate-700 leading-relaxed">
                            Siapkan riwayat haid, kondisi kesehatan, obat yang digunakan, dan rencana kehamilan. Kita dapat membahasnya bersama sebelum menentukan metode.
                        </p>
                        <span class="text-[10px] text-slate-400 block text-right">09.06 WIB</span>
                    </div>
                </div>
            </div>

            <!-- Chat Input Bar -->
            <form id="chatForm" onsubmit="event.preventDefault(); sendChatMessage();" class="pt-2">
                <div class="flex items-center gap-2 p-2 rounded-2xl bg-white border border-slate-200 shadow-xs">
                    <button type="button" class="p-2 text-slate-400 hover:text-slate-600 transition cursor-pointer">
                        <i data-lucide="paperclip" class="w-5 h-5"></i>
                    </button>
                    <input type="text" id="chatInput" placeholder="Tulis pesan untuk dokter..." class="w-full bg-transparent border-none text-xs sm:text-sm focus:outline-none text-slate-800 placeholder-slate-400">
                    <button type="submit" class="w-10 h-10 rounded-xl bg-[#de5187] hover:bg-[#c93f74] text-white flex items-center justify-center transition shadow-xs cursor-pointer shrink-0">
                        <i data-lucide="send" class="w-4 h-4"></i>
                    </button>
                </div>
            </form>
        </div>

        <!-- Right: Janji Konsultasi Info (4 cols) -->
        <div class="lg:col-span-4 space-y-4">
            <!-- Details Card -->
            <div class="bg-[#fafbfc] rounded-3xl p-6 sm:p-7 border border-pink-100 shadow-sm space-y-4">
                <h3 class="text-base sm:text-lg font-extrabold text-slate-900">Janji konsultasi</h3>

                <div class="space-y-3 pt-1 text-xs sm:text-sm">
                    @if($booking)
                        @php
                            $sideStatusMeta = match($booking->status) {
                                'completed' => ['bg' => 'bg-emerald-50 text-emerald-700 border border-emerald-200', 'label' => 'Selesai ditangani'],
                                'confirmed' => ['bg' => 'bg-sky-50 text-sky-700 border border-sky-200', 'label' => 'Dikonfirmasi Bidan'],
                                'cancelled' => ['bg' => 'bg-slate-100 text-slate-600 border border-slate-200', 'label' => 'Dibatalkan'],
                                default => ['bg' => 'bg-amber-50 text-amber-700 border border-amber-200', 'label' => 'Menunggu Konfirmasi'],
                            };
                        @endphp
                        <div class="flex flex-wrap items-center justify-between gap-2 pb-1">
                            <span class="inline-block rounded-full px-2.5 py-0.5 text-[10px] font-bold {{ $sideStatusMeta['bg'] }}">
                                {{ $sideStatusMeta['label'] }}
                            </span>
                            @if($booking->booking_code)
                                <span class="text-[11px] font-semibold text-slate-400">{{ $booking->booking_code }}</span>
                            @endif
                        </div>
                    @endif

                    <div class="space-y-0.5">
                        <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wide">Jadwal</span>
                        <p class="font-bold text-slate-800">
                            @if($booking)
                                {{ $booking->booking_date->locale('id')->translatedFormat('l, d F Y') }} • {{ str_contains($booking->booking_time, 'WIB') ? $booking->booking_time : $booking->booking_time . ' WIB' }}
                            @else
                                Belum ada jadwal terpilih
                            @endif
                        </p>
                    </div>

                    @if($booking && ($booking->status === 'completed' || $booking->doctor_diagnosis || $booking->doctor_prescription))
                        <div class="rounded-2xl border border-emerald-100 bg-emerald-50/70 p-3 space-y-1.5 text-xs text-slate-700">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-700">Ringkasan &amp; Tindak Lanjut Bidan</p>
                            @if($booking->doctor_diagnosis)
                                <p><span class="font-semibold text-slate-800">Catatan Bidan:</span> {{ $booking->doctor_diagnosis }}</p>
                            @endif
                            @if($booking->doctor_prescription)
                                <p><span class="font-semibold text-slate-800">Tindak Lanjut:</span> {{ $booking->doctor_prescription }}</p>
                            @endif
                            @if(! $booking->doctor_diagnosis && ! $booking->doctor_prescription)
                                <p class="text-slate-600">Konsultasi telah ditandai selesai ditangani oleh Bidan.</p>
                            @endif
                        </div>
                    @endif

                    <div class="space-y-0.5">
                        <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wide">Mode</span>
                        <p class="font-bold text-slate-800">Chat Konsultasi</p>
                    </div>

                    <div class="space-y-0.5">
                        <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wide">Nomor booking</span>
                        <p class="font-bold text-slate-800 font-mono">{{ $booking->booking_code ?? 'FC-140425-001' }}</p>
                    </div>

                    <div class="space-y-0.5">
                        <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wide">Topik</span>
                        <p class="font-bold text-slate-800">{{ $booking->patient_notes ?: 'Pilihan Implan & IUD' }}</p>
                    </div>
                </div>

                <div class="pt-3">
                    <a href="{{ route('history.index') }}" class="block w-full py-2.5 px-4 rounded-full border border-[#de5187] text-[#de5187] hover:bg-pink-50 font-bold text-xs text-center transition">
                        Akhiri Konsultasi
                    </a>
                </div>
            </div>

            <!-- Emergency Card -->
            <div class="p-4 rounded-2xl bg-[#fdedf3] border border-[#f9ccd9] text-xs text-slate-700 flex items-start gap-2.5 leading-relaxed">
                <i data-lucide="info" class="w-4 h-4 text-[#de5187] shrink-0 mt-0.5"></i>
                <p>
                    Bukan layanan darurat. Jika mengalami keluhan berat, segera cari pertolongan medis langsung.
                </p>
            </div>
        </div>
    </div>
</div>

<script>
function sendChatMessage() {
    const input = document.getElementById('chatInput');
    const msg = input.value.trim();
    if (!msg) return;

    const container = document.getElementById('chatMessages');
    const now = new Date();
    const timeStr = String(now.getHours()).padStart(2, '0') + '.' + String(now.getMinutes()).padStart(2, '0') + ' WIB';

    const bubble = document.createElement('div');
    bubble.className = 'flex flex-col items-end max-w-xl ml-auto animate-fadeIn';
    bubble.innerHTML = `
        <div class="bg-[#fdedf3] rounded-2xl p-4 border border-[#f9ccd9] space-y-1">
            <span class="text-[11px] font-bold text-[#de5187] block">Kamu</span>
            <p class="text-xs sm:text-sm text-slate-800 leading-relaxed">${msg}</p>
            <span class="text-[10px] text-slate-400 block text-right">${timeStr}</span>
        </div>
    `;
    container.appendChild(bubble);
    input.value = '';
    container.scrollTop = container.scrollHeight;
}
</script>
@endsection