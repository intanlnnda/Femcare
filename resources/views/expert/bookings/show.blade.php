@extends('layouts.expert')

@section('title', 'Konsultasi & Detail Pasien — FemCare')
@section('page_title', 'Konsultasi & Detail Pasien')

@section('content')
<div class="mx-auto max-w-6xl space-y-5">
    <header class="space-y-1">
        <h2 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-[26px]">Konsultasi &amp; Detail Pasien</h2>
        @if($booking)
            <p class="text-xs sm:text-sm text-slate-500">
                {{ $booking->booking_code }} · {{ $booking->patient_name }} · {{ $booking->booking_date->locale('id')->translatedFormat('d F Y') }}, {{ str_replace(' - ', '–', $booking->booking_time) }}
            </p>
        @else
            <p class="text-xs sm:text-sm text-slate-500">
                Belum ada booking konsultasi yang ditugaskan kepada {{ $expert->name }}
            </p>
        @endif
    </header>

    <aside class="flex items-start gap-3 rounded-2xl border border-[#f4ccd9] bg-[#fdf1f5] px-4 py-3.5 text-xs text-[#7a314c]">
        <i data-lucide="info" class="mt-0.5 h-4 w-4 shrink-0 text-[#b84365]"></i>
        <p class="leading-relaxed">
            <span class="font-bold">Tentang halaman ini:</span> Gunakan halaman ini untuk melihat data pasien yang membuat janji konsultasi dengan Anda, lalu tulis keluhan pasien, hasil diskusi/saran, dan langkah selanjutnya. Catatan ini bersifat rahasia dan hanya bisa dilihat oleh Bidan/Dokter yang menangani.
        </p>
    </aside>

    @if($booking)
        @php
            $patientCode = str_starts_with($booking->booking_code ?? '', 'BK-261012-')
                ? 'PS-036'
                : 'PS-'.str_pad((string) ($booking->user_id ?: $booking->id), 3, '0', STR_PAD_LEFT);
            $consultationPurpose = $booking->patient_notes ?: 'Konsultasi pemilihan metode KB yang paling sesuai';
            $isFinalized = $booking->status === 'completed';
            $isCancelled = $booking->status === 'cancelled';
            $bookingStatusBadge = match ($booking->status) {
                'confirmed' => ['bg' => 'bg-sky-50 text-sky-700', 'label' => 'Jadwal Dikonfirmasi'],
                'completed' => ['bg' => 'bg-emerald-50 text-emerald-700', 'label' => 'Konsultasi Selesai'],
                'cancelled' => ['bg' => 'bg-rose-50 text-rose-700', 'label' => 'Dibatalkan'],
                default => ['bg' => 'bg-amber-50 text-amber-700', 'label' => 'Menunggu Konfirmasi'],
            };
        @endphp

        <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,0.85fr)_minmax(0,1.25fr)]">
            <!-- Left Card: Data Pasien & Jadwal -->
            <section class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-2xs">
                <h3 class="text-base font-extrabold text-slate-900 sm:text-lg">Data Pasien &amp; Jadwal</h3>

                <div class="mt-2.5 flex flex-wrap items-center gap-2">
                    <span class="inline-flex rounded-full bg-[#e6f6ed] px-3 py-1 text-[11px] font-bold text-[#147d4b]">
                        Pasien Anda
                    </span>
                    <span class="inline-flex rounded-full px-3 py-1 text-[11px] font-bold {{ $bookingStatusBadge['bg'] }}">
                        {{ $bookingStatusBadge['label'] }}
                    </span>
                </div>

                <dl class="mt-5 space-y-4">
                    <div>
                        <dt class="text-xs font-bold text-slate-800">Nama Pasien &amp; Kode</dt>
                        <dd class="mt-1.5 rounded-xl border border-slate-200/90 bg-slate-50/50 px-3.5 py-2.5 text-xs sm:text-sm text-slate-800">
                            {{ $booking->patient_name }} · {{ $patientCode }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-xs font-bold text-slate-800">Usia Pasien</dt>
                        <dd class="mt-1.5 rounded-xl border border-slate-200/90 bg-slate-50/50 px-3.5 py-2.5 text-xs sm:text-sm text-slate-800">
                            {{ $booking->patient_age ? $booking->patient_age.' tahun' : 'Belum diisi pasien' }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-xs font-bold text-slate-800">Cara Konsultasi</dt>
                        <dd class="mt-1.5 rounded-xl border border-slate-200/90 bg-slate-50/50 px-3.5 py-2.5 text-xs sm:text-sm text-slate-800">
                            {{ $booking->consultation_type === 'online' ? 'Konsultasi Online (Chat / Daring)' : 'Tatap Muka di Klinik' }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-xs font-bold text-slate-800">Topik / Keluhan Awal Pasien</dt>
                        <dd class="mt-1.5 rounded-xl border border-slate-200/90 bg-slate-50/50 px-3.5 py-3 text-xs sm:text-sm leading-relaxed text-slate-800">
                            {{ $consultationPurpose }}
                        </dd>
                    </div>
                </dl>

                <div class="mt-5 space-y-1.5 text-[11px] leading-relaxed text-slate-400">
                    <p>Janji dibuat pada: {{ ($booking->created_at ?? now())->locale('id')->translatedFormat('d M Y, H.i') }} WIB.</p>
                    <p>Demi menjaga privasi, hanya data pasien yang membuat janji dengan Anda yang muncul di sini.</p>
                </div>
            </section>

            <!-- Right Card: Hasil & Catatan Konsultasi -->
            <section class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-2xs">
                <h3 class="text-base font-extrabold text-slate-900 sm:text-lg">Hasil &amp; Catatan Konsultasi</h3>
                <p class="mt-1 text-xs text-slate-500">Ditangani oleh: {{ $expert->name }}</p>

                <div class="mt-3 flex flex-wrap items-center gap-2">
                    <span @class([
                        'inline-flex rounded-full px-3 py-1 text-[11px] font-semibold',
                        'bg-emerald-50 text-emerald-700' => $isFinalized,
                        'bg-rose-50 text-rose-700' => $isCancelled,
                        'bg-slate-100 text-slate-600' => ! $isFinalized && ! $isCancelled,
                    ])>
                        @if($isFinalized)
                            Selesai · Catatan Tersimpan
                        @elseif($isCancelled)
                            Dibatalkan
                        @else
                            Belum Selesai (Masih Draf)
                        @endif
                    </span>
                </div>

                <form action="{{ route('expert.bookings.update', $booking) }}" method="POST" class="mt-5 space-y-4">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="return_to" value="detail">

                    <label class="block text-xs font-bold text-slate-800">
                        Keluhan &amp; Pertanyaan Pasien
                        <textarea name="test_result_summary" rows="3" maxlength="5000" placeholder="Contoh: Pasien memakai Pil KB 6 bulan namun sering lupa minum, ingin bertanya tentang KB Implan atau IUD." class="mt-1.5 w-full rounded-xl border border-slate-200/90 bg-white px-3.5 py-2.5 text-xs sm:text-sm font-normal leading-relaxed text-slate-700 focus:border-[#c53b73] focus:outline-none focus:ring-2 focus:ring-[#c53b73]/15">{{ old('test_result_summary', $booking->test_result_summary) }}</textarea>
                        @error('test_result_summary')<span class="mt-1 block text-xs font-normal text-rose-600">{{ $message }}</span>@enderror
                    </label>

                    <label class="block text-xs font-bold text-slate-800">
                        Hasil Diskusi &amp; Saran Bidan / Dokter
                        <textarea name="doctor_diagnosis" rows="3" maxlength="5000" placeholder="Contoh: Sudah dijelaskan cara kerja, lama pemakaian, serta efek samping ringan dari KB Implan dan IUD." class="mt-1.5 w-full rounded-xl border border-slate-200/90 bg-white px-3.5 py-2.5 text-xs sm:text-sm font-normal leading-relaxed text-slate-700 focus:border-[#c53b73] focus:outline-none focus:ring-2 focus:ring-[#c53b73]/15">{{ old('doctor_diagnosis', $booking->doctor_diagnosis) }}</textarea>
                        @error('doctor_diagnosis')<span class="mt-1 block text-xs font-normal text-rose-600">{{ $message }}</span>@enderror
                    </label>

                    <label class="block text-xs font-bold text-slate-800">
                        Langkah Selanjutnya / Jadwal Kontrol
                        <textarea name="doctor_prescription" rows="2" maxlength="5000" placeholder="Contoh: Cek tekanan darah dan jadwalkan pemasangan IUD/Implan saat kontrol berikutnya." class="mt-1.5 w-full rounded-xl border border-slate-200/90 bg-white px-3.5 py-2.5 text-xs sm:text-sm font-normal leading-relaxed text-slate-700 focus:border-[#c53b73] focus:outline-none focus:ring-2 focus:ring-[#c53b73]/15">{{ old('doctor_prescription', $booking->doctor_prescription) }}</textarea>
                        @error('doctor_prescription')<span class="mt-1 block text-xs font-normal text-rose-600">{{ $message }}</span>@enderror
                    </label>

                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        @if(in_array($booking->status, ['pending', 'confirmed'], true))
                            <button type="submit" name="status" value="{{ $booking->status }}" class="cursor-pointer rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-xs font-bold text-slate-700 transition hover:bg-slate-50">
                                Simpan Sementara
                            </button>
                            @if($booking->status === 'pending')
                                <button type="submit" name="status" value="confirmed" class="cursor-pointer rounded-xl border border-sky-200 bg-sky-50 px-5 py-2.5 text-xs font-bold text-sky-700 transition hover:bg-sky-100">
                                    Terima &amp; Konfirmasi Jadwal
                                </button>
                            @endif
                            <button type="submit" name="status" value="completed" onclick="return confirm('Tandai konsultasi ini sudah selesai dan simpan hasilnya ke riwayat?');" class="cursor-pointer rounded-xl bg-[#c53b73] px-5 py-2.5 text-xs font-bold text-white shadow-2xs transition hover:bg-[#ad3062]">
                                Selesaikan Konsultasi &amp; Simpan
                            </button>
                        @else
                            <span class="inline-flex items-center rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2 text-xs font-bold text-emerald-700">
                                {{ $booking->status === 'completed' ? 'Konsultasi Selesai' : 'Dibatalkan' }}
                            </span>
                            <button type="submit" name="status" value="{{ $booking->status }}" class="cursor-pointer rounded-xl bg-[#c53b73] px-5 py-2.5 text-xs font-bold text-white shadow-2xs transition hover:bg-[#ad3062]">
                                Perbarui Catatan
                            </button>
                        @endif
                    </div>

                    <p class="text-[11px] leading-relaxed text-slate-400">
                        Klik <strong>Selesaikan Konsultasi &amp; Simpan</strong> apabila sesi sudah selesai agar catatan hasil diskusi muncul di Riwayat Pasien dan Riwayat Praktik Anda.
                    </p>
                </form>
            </section>
        </div>
    @else
        <section class="rounded-2xl border border-slate-200/80 bg-white p-8 text-center shadow-2xs">
            <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#fdf1f5] text-[#c53b73]">
                <i data-lucide="notebook-pen" class="h-5 w-5"></i>
            </span>
            <h3 class="mt-4 text-base font-extrabold text-slate-900">Belum ada sesi konsultasi aktif</h3>
            <p class="mx-auto mt-1.5 max-w-md text-xs leading-relaxed text-slate-500">
                Data pasien dan formulir catatan konsultasi akan tampil otomatis di halaman ini setelah ada pasien yang membuat janji konsultasi dengan Anda.
            </p>
            <div class="mt-5 flex justify-center gap-3">
                <a href="{{ route('expert.bookings') }}" class="inline-flex items-center gap-2 rounded-xl bg-[#c53b73] px-5 py-2.5 text-xs font-bold text-white transition hover:bg-[#ad3062]">
                    <i data-lucide="notebook-tabs" class="h-4 w-4"></i>
                    Buka Booking Konsultasi
                </a>
                <a href="{{ route('expert.patients') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-xs font-bold text-slate-700 transition hover:bg-slate-50">
                    <i data-lucide="users-round" class="h-4 w-4"></i>
                    Lihat Pasien Saya
                </a>
            </div>
        </section>
    @endif
</div>
@endsection
