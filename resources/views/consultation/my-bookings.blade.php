@extends(Auth::check() && Auth::user()->role === 'user' ? 'layouts.member' : 'layouts.app')

@section('title', 'Jadwal Konsultasi Saya — FemCare')
@section('page_title', 'Jadwal Konsultasi Medis Saya')
@section('page_subtitle', 'Pantau jadwal konsultasi aktif, tautan telemedis, dan hasil anjuran/resep dari dokter & bidan')

@section('content')
<div class="space-y-6 max-w-5xl mx-auto">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-6 rounded-3xl bg-gradient-to-br from-[#fff2f5] to-white border border-[#fce1e7]">
        <div class="space-y-1">
            <span class="text-xs font-bold uppercase tracking-wider text-[#b84365] bg-[#fdeef2] px-3 py-1 rounded-full">Daftar Reservasi</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Konsultasi Medis Saya</h1>
            <p class="text-slate-600 text-xs sm:text-sm">Pantau jadwal konsultasi aktif, tautan telemedis, dan hasil anjuran/resep dari dokter & bidan.</p>
        </div>

        <a href="{{ route('consultation.index') }}" class="px-5 py-3 bg-[#b84365] hover:bg-[#9f3352] text-white font-bold text-xs rounded-xl transition shadow-xs flex items-center gap-1.5 shrink-0">
            <i data-lucide="plus" class="w-4 h-4"></i> Booking Baru
        </a>
    </div>
    @if($bookings->isEmpty())
        <div class="text-center py-16 bg-white rounded-3xl border border-dashed border-slate-200 p-8 space-y-3">
            <div class="w-14 h-14 rounded-full bg-purple-50 text-purple-400 flex items-center justify-center mx-auto">
                <i data-lucide="calendar-x" class="w-7 h-7"></i>
            </div>
            <h3 class="text-base font-bold text-slate-800">Belum ada reservasi konsultasi</h3>
            <p class="text-xs text-slate-500 max-w-sm mx-auto">
                Anda belum pernah menjadwalkan konsultasi dengan dokter spesialis atau bidan di FemCare.
            </p>
            <a href="{{ route('consultation.index') }}" class="inline-block mt-2 px-5 py-2.5 bg-purple-600 text-white font-bold text-xs rounded-xl shadow-xs">
                Cari Dokter & Bidan Sekarang
            </a>
        </div>
    @else
        <div class="space-y-6">
            @foreach($bookings as $booking)
                <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200 shadow-sm hover:shadow-md transition space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-slate-100">
                        <div class="flex items-center gap-3">
                            <span class="font-mono text-xs font-bold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-lg">
                                {{ $booking->booking_code }}
                            </span>
                            <span class="text-xs font-semibold text-slate-500">
                                {{ \Carbon\Carbon::parse($booking->created_at)->isoFormat('D MMM Y, HH:mm') }}
                            </span>
                        </div>

                        <div>
                            @if($booking->status === 'confirmed')
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">Terkonfirmasi</span>
                            @elseif($booking->status === 'completed')
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700">Selesai</span>
                            @elseif($booking->status === 'cancelled')
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-800">Dibatalkan</span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">Menunggu</span>
                            @endif
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <img src="{{ $booking->expert->photo_url }}" alt="{{ $booking->expert->name }}" onerror="this.onerror=null; this.src='{{ asset('images/experts/dr-anisa.jpg') }}';" class="w-14 h-14 rounded-2xl object-cover">
                            <div>
                                <span class="text-[10px] font-bold uppercase tracking-wider text-purple-700 bg-purple-50 px-2 py-0.5 rounded-md">
                                    {{ $booking->expert->role_type }}
                                </span>
                                <h3 class="text-base font-bold text-slate-900 mt-0.5">{{ $booking->expert->name }}</h3>
                                <p class="text-xs text-slate-500">{{ $booking->expert->clinic_name }}</p>
                            </div>
                        </div>

                        <div class="text-left sm:text-right text-xs space-y-1">
                            <span class="font-bold text-rose-600 block text-sm">
                                {{ \Carbon\Carbon::parse($booking->booking_date)->isoFormat('dddd, D MMMM Y') }}
                            </span>
                            <span class="text-slate-600 block">{{ $booking->booking_time }}</span>
                            <span class="inline-block text-[11px] font-semibold text-purple-700 bg-purple-50 px-2 py-0.5 rounded-md">
                                {{ $booking->consultation_type === 'online' ? 'Online Telemedis' : 'Klinik Tatap Muka' }}
                            </span>
                        </div>
                    </div>

                    @if($booking->patient_notes)
                        <div class="p-3 bg-slate-50 rounded-2xl text-xs text-slate-600 border border-slate-100">
                            <strong class="font-bold text-slate-700 block mb-0.5">Keluhan Pasien:</strong>
                            {{ $booking->patient_notes }}
                        </div>
                    @endif

                    <!-- Doctor Diagnosis & Prescription (if completed) -->
                    @if($booking->doctor_diagnosis || $booking->doctor_prescription)
                        <div class="p-4 bg-emerald-50/70 rounded-2xl border border-emerald-200 text-xs space-y-2">
                            <div class="flex items-center gap-1.5 font-bold text-emerald-900 text-sm">
                                <i data-lucide="stethoscope" class="w-4 h-4 text-emerald-600"></i>
                                <span>Hasil Evaluasi & Anjuran Medis</span>
                            </div>
                            @if($booking->doctor_diagnosis)
                                <div>
                                    <span class="font-bold text-slate-700">Diagnosis/Catatan:</span>
                                    <p class="text-slate-800 mt-0.5">{{ $booking->doctor_diagnosis }}</p>
                                </div>
                            @endif
                            @if($booking->doctor_prescription)
                                <div>
                                    <span class="font-bold text-slate-700">Anjuran Resep / Tindakan:</span>
                                    <p class="text-slate-800 mt-0.5">{{ $booking->doctor_prescription }}</p>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
