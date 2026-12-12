@extends('layouts.expert')

@section('title', 'Jadwal Praktik — FemCare')
@section('page_title', 'Jadwal Praktik')

@section('content')
<div class="mx-auto max-w-7xl space-y-6">
    <section class="flex flex-col gap-4 rounded-3xl bg-gradient-to-br from-[#fff0f5] via-[#fce6ed] to-[#f8d8e4] p-6 sm:flex-row sm:items-end sm:justify-between sm:p-8">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#b84365]">Agenda praktik</p>
            <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-800 sm:text-3xl">Jadwal konsultasi</h2>
            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-600">Atur ketersediaan dan lihat booking pasien pada setiap slot praktik.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('expert.schedule', ['month' => today()->format('Y-m'), 'date' => today()->toDateString()]) }}" class="inline-flex w-fit items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-bold text-slate-600 transition hover:border-[#de5187] hover:text-[#b84365]">Hari ini</a>
            <a href="{{ route('expert.bookings') }}" class="inline-flex w-fit items-center gap-2 rounded-xl bg-[#de5187] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#c93f73]">
                <i data-lucide="notebook-tabs" class="h-4 w-4"></i>
                Buka booking
            </a>
        </div>
    </section>

    <div class="grid gap-5 xl:grid-cols-[minmax(0,1.35fr)_minmax(19rem,0.65fr)]">
        <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
            <div class="flex items-center justify-between gap-3 border-b border-slate-100 p-5 sm:px-6">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#de5187]">Kalender konsultasi</p>
                    <h3 class="mt-1 text-lg font-bold capitalize text-slate-800">{{ $monthStart->locale('id')->translatedFormat('F Y') }}</h3>
                    <p class="mt-1 text-[11px] text-slate-500">{{ $expert->clinic_name }} · WIB</p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('expert.schedule', ['month' => $monthStart->subMonth()->format('Y-m'), 'date' => $monthStart->subMonth()->startOfMonth()->format('Y-m-d')]) }}" aria-label="Bulan sebelumnya" class="flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 text-slate-600 transition hover:border-[#de5187] hover:text-[#b84365]">
                        <i data-lucide="chevron-left" class="h-4 w-4"></i>
                    </a>
                    <a href="{{ route('expert.schedule', ['month' => $monthStart->addMonth()->format('Y-m'), 'date' => $monthStart->addMonth()->startOfMonth()->format('Y-m-d')]) }}" aria-label="Bulan berikutnya" class="flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 text-slate-600 transition hover:border-[#de5187] hover:text-[#b84365]">
                        <i data-lucide="chevron-right" class="h-4 w-4"></i>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-7 border-b border-slate-100 bg-slate-50/70">
                @foreach(['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $weekday)
                    <span class="py-3 text-center text-[10px] font-bold uppercase tracking-wide text-slate-400">{{ $weekday }}</span>
                @endforeach
            </div>
            <div class="grid grid-cols-7">
                @foreach($days as $day)
                    <a href="{{ route('expert.schedule', ['month' => $monthStart->format('Y-m'), 'date' => $day['date']->format('Y-m-d')]) }}"
                       @class([
                           'relative flex min-h-16 flex-col items-center justify-center gap-1 border-b border-r border-slate-100 p-1 text-xs transition sm:min-h-20 sm:p-2',
                           'bg-[#fff1f5] text-[#b84365]' => $day['isSelected'],
                           'text-slate-300' => ! $day['isCurrentMonth'],
                           'text-slate-700 hover:bg-slate-50' => $day['isCurrentMonth'] && ! $day['isSelected'],
                       ])
                       @if($day['isSelected']) aria-current="date" @endif>
                        <span @class([
                            'flex h-7 w-7 items-center justify-center rounded-full font-semibold',
                            'bg-[#de5187] text-white' => $day['isSelected'],
                            'font-semibold text-slate-700' => ! $day['isSelected'] && $day['isCurrentMonth'],
                        ])>{{ $day['date']->day }}</span>
                        @if($day['bookingCount'] > 0)
                            <span class="rounded-full bg-rose-100 px-1.5 py-0.5 text-[9px] font-bold text-[#b84365]">{{ $day['bookingCount'] }} jadwal</span>
                        @elseif($day['isUnavailable'] || ! $day['isPracticeDay'])
                            <span class="text-[9px] text-slate-400">{{ $day['isUnavailable'] ? 'Libur' : 'Tutup' }}</span>
                        @else
                            <span class="text-[9px] text-slate-400">Tersedia</span>
                        @endif
                    </a>
                @endforeach
            </div>
            <div class="p-5 sm:p-6">
                <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#de5187]">Agenda tanggal terpilih</p>
                        <h3 class="mt-1 text-base font-bold text-slate-800">{{ $selectedDate->locale('id')->translatedFormat('l, d F Y') }}</h3>
                    </div>
                    <span class="rounded-full bg-[#fff1f5] px-3 py-1.5 text-[11px] font-bold text-[#b84365]">{{ $selectedBookings->count() }} konsultasi</span>
                </div>
                <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                    @forelse($slots as $slot)
                        <article @class([
                            'rounded-xl border p-3',
                            'border-emerald-100 bg-emerald-50/60' => $slot['status'] === 'available',
                            'border-amber-100 bg-amber-50/60' => $slot['status'] === 'pending',
                            'border-rose-100 bg-rose-50/60' => $slot['status'] === 'confirmed',
                            'border-slate-200 bg-slate-50' => in_array($slot['status'], ['completed', 'cancelled', 'unavailable'], true),
                        ])>
                            <div class="flex items-start justify-between gap-2">
                                <span class="text-sm font-bold text-slate-800">{{ $slot['start']->format('H:i') }} WIB</span>
                                <span @class([
                                    'rounded-full px-2 py-1 text-[9px] font-bold',
                                    'bg-emerald-100 text-emerald-700' => $slot['status'] === 'available',
                                    'bg-amber-100 text-amber-700' => $slot['status'] === 'pending',
                                    'bg-rose-100 text-rose-700' => $slot['status'] === 'confirmed',
                                    'bg-slate-200 text-slate-600' => in_array($slot['status'], ['completed', 'cancelled', 'unavailable'], true),
                                ])>{{ ['available' => 'Tersedia', 'pending' => 'Menunggu', 'confirmed' => 'Terisi', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan', 'unavailable' => 'Tidak tersedia'][$slot['status']] }}</span>
                            </div>
                            @if($slot['booking'])
                                <a href="{{ route('expert.bookings.show', $slot['booking']) }}" class="mt-2 block truncate text-xs font-semibold text-slate-700 hover:text-[#b84365]">{{ $slot['booking']->patient_name }}</a>
                            @else
                                <p class="mt-2 text-xs text-slate-500">{{ $slot['end']->format('H:i') }} · {{ $expert->slot_duration_minutes }} menit</p>
                            @endif
                        </article>
                    @empty
                        <div class="rounded-xl bg-slate-50 px-4 py-8 text-center sm:col-span-2 xl:col-span-3">
                            <p class="text-sm font-semibold text-slate-700">Belum ada slot praktik</p>
                            <p class="mt-1 text-xs text-slate-500">Atur jam mulai dan selesai pada pengaturan ketersediaan.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <section id="availability" class="h-fit rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
            <div class="mb-5 flex items-start gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#fcedf2] text-[#de5187]">
                    <i data-lucide="clock-3" class="h-5 w-5"></i>
                </span>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#de5187]">Ketersediaan</p>
                    <h3 class="mt-1 text-lg font-bold text-slate-800">Pengaturan ketersediaan</h3>
                    <p class="mt-1 text-xs leading-relaxed text-slate-500">Perubahan tidak membatalkan booking yang sudah dikonfirmasi.</p>
                </div>
            </div>
            <form action="{{ route('expert.availability.update') }}" method="POST" class="space-y-4">
                @csrf
                @method('PATCH')
                <input type="hidden" name="month" value="{{ $monthStart->format('Y-m') }}">
                <input type="hidden" name="date" value="{{ $selectedDate->format('Y-m-d') }}">
                <label class="block text-xs font-semibold text-slate-600">
                    Hari praktik
                    <input type="text" name="schedule_days" value="{{ old('schedule_days', $expert->schedule_days) }}" required maxlength="150" placeholder="Contoh: Senin - Jumat" class="mt-1.5 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:border-[#de5187] focus:outline-none focus:ring-2 focus:ring-[#de5187]/15">
                    @error('schedule_days')<span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>@enderror
                </label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="block text-xs font-semibold text-slate-600">
                        Mulai
                        <input type="time" name="schedule_start_time" value="{{ old('schedule_start_time', substr($expert->schedule_start_time, 0, 5)) }}" required class="mt-1.5 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:border-[#de5187] focus:outline-none focus:ring-2 focus:ring-[#de5187]/15">
                        @error('schedule_start_time')<span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>@enderror
                    </label>
                    <label class="block text-xs font-semibold text-slate-600">
                        Selesai
                        <input type="time" name="schedule_end_time" value="{{ old('schedule_end_time', substr($expert->schedule_end_time, 0, 5)) }}" required class="mt-1.5 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:border-[#de5187] focus:outline-none focus:ring-2 focus:ring-[#de5187]/15">
                        @error('schedule_end_time')<span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>@enderror
                    </label>
                </div>
                <label class="block text-xs font-semibold text-slate-600">
                    Durasi per slot
                    <select name="slot_duration_minutes" required class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm focus:border-[#de5187] focus:outline-none focus:ring-2 focus:ring-[#de5187]/15">
                        @foreach([15, 20, 30, 45, 60] as $duration)
                            <option value="{{ $duration }}" @selected((int) old('slot_duration_minutes', $expert->slot_duration_minutes) === $duration)>{{ $duration }} menit</option>
                        @endforeach
                    </select>
                    @error('slot_duration_minutes')<span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>@enderror
                </label>
                <div class="space-y-2">
                    <p class="text-xs font-semibold text-slate-600">Tanggal tidak tersedia</p>
                    <label class="block text-xs text-slate-500">
                        Tambah tanggal libur
                        <input type="date" name="add_unavailable_date" min="{{ today()->toDateString() }}" value="{{ old('add_unavailable_date') }}" class="mt-1.5 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:border-[#de5187] focus:outline-none focus:ring-2 focus:ring-[#de5187]/15">
                    </label>
                    @error('add_unavailable_date')<span class="block text-xs text-rose-600">{{ $message }}</span>@enderror
                    @if(count($expert->unavailable_dates ?? []) > 0)
                        <div class="space-y-2 rounded-xl bg-slate-50 p-3">
                            @foreach($expert->unavailable_dates as $unavailableDate)
                                <label class="flex items-center gap-2 text-xs text-slate-600">
                                    <input type="checkbox" name="unavailable_dates[]" value="{{ $unavailableDate }}" checked class="rounded border-slate-300 text-[#de5187] focus:ring-[#de5187]">
                                    {{ \Illuminate\Support\Carbon::parse($unavailableDate)->locale('id')->translatedFormat('d M Y') }}
                                    <span class="ml-auto text-[10px] text-slate-400">Hapus centang untuk membuka</span>
                                </label>
                            @endforeach
                        </div>
                    @endif
                    @error('unavailable_dates.*')<span class="block text-xs text-rose-600">{{ $message }}</span>@enderror
                </div>
                <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#de5187] px-4 py-3 text-xs font-bold text-white transition hover:bg-[#c93f73]">
                    <i data-lucide="save" class="h-4 w-4"></i>
                    Simpan ketersediaan
                </button>
                <p class="text-[10px] leading-relaxed text-slate-400">Booking yang sudah dikonfirmasi tetap terjadwal; hubungi pasien untuk perubahan jadwal.</p>
            </form>
        </section>
    </div>
    <aside class="flex items-start gap-3 rounded-xl border border-rose-100 bg-rose-50 p-4 text-xs leading-relaxed text-rose-900">
        <i data-lucide="shield-check" class="mt-0.5 h-4 w-4 shrink-0"></i>
        <p>Jika ketersediaan berubah pada slot yang telah terisi, hubungi pasien dan tunggu persetujuan penjadwalan ulang. Booking yang sudah dikonfirmasi tidak dibatalkan otomatis.</p>
    </aside>
</div>
@endsection
