@extends('layouts.expert')

@section('title', 'Booking Konsultasi — FemCare')
@section('page_title', 'Booking Konsultasi')

@section('content')
<div class="mx-auto max-w-7xl space-y-5">
    <section class="flex flex-col gap-4 rounded-3xl bg-gradient-to-br from-[#fff0f5] via-[#fce6ed] to-[#f8d8e4] p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#b84365]">Ruang praktik bidan</p>
            <h2 class="mt-1 text-xl font-extrabold tracking-tight text-slate-800 sm:text-2xl">Booking konsultasi</h2>
            <p class="mt-1 text-xs leading-relaxed text-slate-600">Kelola booking pasien dan siapkan tindak lanjut konsultasi.</p>
        </div>
        <a href="{{ route('expert.schedule') }}" class="inline-flex w-fit items-center gap-2 rounded-xl bg-[#de5187] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#c93f73]">
            <i data-lucide="calendar-days" class="h-4 w-4"></i>
            Lihat jadwal
        </a>
    </section>

    <section class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm sm:p-5">
        <div class="flex flex-wrap gap-2" role="group" aria-label="Filter status booking">
            @foreach([
                'all' => 'Semua',
                'pending' => 'Menunggu',
                'confirmed' => 'Dikonfirmasi',
                'completed' => 'Selesai',
                'cancelled' => 'Dibatalkan',
            ] as $statusValue => $statusLabel)
                <a href="{{ route('expert.bookings', array_filter(['status' => $statusValue, 'period' => request('period', 'upcoming'), 'search' => request('search')])) }}"
                   @class([
                       'inline-flex items-center gap-2 rounded-full border px-3 py-2 text-[11px] font-bold transition',
                       'border-[#de5187] bg-[#de5187] text-white' => request('status', 'all') === $statusValue,
                       'border-slate-200 bg-white text-slate-600 hover:border-rose-200 hover:text-[#b84365]' => request('status', 'all') !== $statusValue,
                   ])>
                    {{ $statusLabel }}
                    <span @class([
                        'rounded-full px-1.5 py-0.5 text-[9px]',
                        'bg-white/20 text-white' => request('status', 'all') === $statusValue,
                        'bg-slate-100 text-slate-500' => request('status', 'all') !== $statusValue,
                    ])>{{ $statusCounts[$statusValue] }}</span>
                </a>
            @endforeach
        </div>

        <form action="{{ route('expert.bookings') }}" method="GET" class="mt-4 grid gap-3 sm:grid-cols-[minmax(0,1fr)_12rem_auto]">
            <input type="hidden" name="status" value="{{ request('status', 'all') }}">
            <label class="text-xs font-semibold text-slate-600">
                Cari booking / pasien
                <span class="relative mt-1.5 block">
                    <i data-lucide="search" class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                    <input type="search" name="search" value="{{ request('search') }}" placeholder="Nama, nomor telepon, atau kode booking" class="w-full rounded-xl border border-slate-200 py-2.5 pl-9 pr-3 text-xs focus:border-[#de5187] focus:outline-none focus:ring-2 focus:ring-[#de5187]/15">
                </span>
            </label>
            <label class="text-xs font-semibold text-slate-600">
                Periode
                <select name="period" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs focus:border-[#de5187] focus:outline-none focus:ring-2 focus:ring-[#de5187]/15">
                    <option value="upcoming" @selected(request('period', 'upcoming') === 'upcoming')>Mendatang</option>
                    <option value="history" @selected(request('period') === 'history')>Riwayat</option>
                    <option value="all" @selected(request('period') === 'all')>Semua tanggal</option>
                </select>
            </label>
            <button type="submit" class="self-end rounded-xl bg-[#de5187] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#c93f73]">Cari booking</button>
        </form>
    </section>

    <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">
            <div>
                <h3 class="text-sm font-bold text-slate-800">Daftar booking ditugaskan</h3>
                <p class="mt-1 text-[11px] text-slate-500">{{ $bookings->total() }} booking dalam cakupan praktik Anda</p>
            </div>
            <span class="rounded-full bg-[#fff1f5] px-3 py-1.5 text-[10px] font-bold text-[#b84365]">{{ $bookings->count() }} ditampilkan</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[680px] text-left">
                <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3 sm:px-6">Tanggal / waktu</th>
                        <th class="px-5 py-3">Pasien / booking</th>
                        <th class="px-5 py-3">Layanan</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($bookings as $booking)
                        <tr @class(['bg-[#fff8fa]' => $selectedBooking?->id === $booking->id])>
                            <td class="whitespace-nowrap px-5 py-4 sm:px-6">
                                <span class="block font-bold text-slate-800">{{ $booking->booking_date->locale('id')->translatedFormat('d M Y') }}</span>
                                <span class="mt-1 block text-slate-500">{{ $booking->booking_time }}</span>
                            </td>
                            <td class="px-5 py-4">
                                <span class="block font-bold text-slate-800">{{ $booking->patient_name }}</span>
                                <span class="mt-1 block text-[10px] text-slate-500">{{ $booking->booking_code }} · {{ $booking->patient_phone }}</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $booking->consultation_type === 'online' ? 'Konsultasi online' : 'Tatap muka' }}</td>
                            <td class="px-5 py-4">
                                <span @class([
                                    'rounded-full px-2.5 py-1 text-[10px] font-bold',
                                    'bg-amber-50 text-amber-700' => $booking->status === 'pending',
                                    'bg-emerald-50 text-emerald-700' => $booking->status === 'confirmed',
                                    'bg-slate-100 text-slate-600' => $booking->status === 'completed',
                                    'bg-rose-50 text-rose-700' => $booking->status === 'cancelled',
                                ])>{{ ['pending' => 'Menunggu', 'confirmed' => 'Dikonfirmasi', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'][$booking->status] }}</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                <div class="inline-flex flex-wrap items-center justify-end gap-2">
                                    @if($booking->status === 'pending')
                                        <form method="POST" action="{{ route('expert.bookings.update', $booking) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="confirmed">
                                            <input type="hidden" name="return_to" value="bookings">
                                            <input type="hidden" name="period" value="{{ $period ?? request('period', 'upcoming') }}">
                                            <input type="hidden" name="filter_status" value="{{ $status ?? request('status', 'all') }}">
                                            <input type="hidden" name="search" value="{{ request('search') }}">
                                            <input type="hidden" name="selected" value="{{ $booking->id }}">
                                            <button type="submit" class="rounded-lg bg-sky-50 px-2.5 py-1 text-[11px] font-bold text-sky-700 transition hover:bg-sky-100">Konfirmasi</button>
                                        </form>
                                    @endif

                                    @if(in_array($booking->status, ['pending', 'confirmed'], true))
                                        <form method="POST" action="{{ route('expert.bookings.update', $booking) }}" class="inline" onsubmit="return confirm('Tandai konsultasi {{ addslashes($booking->patient_name) }} selesai ditangani dan masukkan ke riwayat?');">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="completed">
                                            <input type="hidden" name="return_to" value="bookings">
                                            <input type="hidden" name="period" value="{{ $period ?? request('period', 'upcoming') }}">
                                            <input type="hidden" name="filter_status" value="{{ $status ?? request('status', 'all') }}">
                                            <input type="hidden" name="search" value="{{ request('search') }}">
                                            <input type="hidden" name="selected" value="{{ $booking->id }}">
                                            <button type="submit" class="rounded-lg bg-emerald-50 px-2.5 py-1 text-[11px] font-bold text-emerald-700 transition hover:bg-emerald-100">Selesai</button>
                                        </form>
                                    @elseif($booking->status === 'completed')
                                        <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-[10px] font-bold text-emerald-700">Selesai ditangani</span>
                                    @endif

                                    <a href="{{ route('expert.bookings', array_filter(['status' => $status ?? request('status', 'all'), 'period' => $period ?? request('period', 'upcoming'), 'search' => request('search'), 'selected' => $booking->id, 'date' => $booking->booking_date->toDateString()])) }}#selected-booking" class="font-bold text-slate-500 hover:text-[#b84365]">Pilih</a>
                                    <a href="{{ route('expert.bookings.show', $booking) }}" class="font-bold text-[#de5187] hover:text-[#b84365]">Buka detail</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-14 text-center">
                            <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#fff1f5] text-[#de5187]"><i data-lucide="notebook-tabs" class="h-5 w-5"></i></span>
                            <h4 class="mt-3 text-sm font-bold text-slate-800">Booking tidak ditemukan</h4>
                            <p class="mt-1 text-xs text-slate-500">Coba ubah pencarian, periode, atau status.</p>
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($bookings->hasPages())
            <div class="border-t border-slate-100 p-4 sm:px-6">{{ $bookings->links() }}</div>
        @endif
    </section>

    <div class="grid gap-5 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.15fr)]">
        <section id="selected-booking" class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#de5187]">Booking terpilih</p>
                    <h3 class="mt-1 text-base font-bold text-slate-800">{{ $selectedBooking?->patient_name ?? 'Pilih booking untuk melihat ringkasan' }}</h3>
                </div>
                @if($selectedBooking)
                    <a href="{{ route('expert.bookings.show', $selectedBooking) }}" class="text-xs font-bold text-[#de5187] hover:underline">Buka detail</a>
                @endif
            </div>

            <div class="mt-3 flex flex-wrap items-center justify-between gap-2 border-b border-rose-100 pb-3">
                @if($selectedBooking)
                    @php
                        $selectedBadge = [
                            'pending' => 'bg-amber-50 text-amber-700',
                            'confirmed' => 'bg-sky-50 text-sky-700',
                            'completed' => 'bg-emerald-50 text-emerald-700',
                            'cancelled' => 'bg-slate-100 text-slate-500',
                        ][$selectedBooking->status] ?? 'bg-slate-100 text-slate-500';
                        $selectedLabel = [
                            'pending' => 'Menunggu konfirmasi',
                            'confirmed' => 'Dikonfirmasi',
                            'completed' => 'Selesai ditangani',
                            'cancelled' => 'Dibatalkan',
                        ][$selectedBooking->status] ?? $selectedBooking->status;
                    @endphp
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold {{ $selectedBadge }}">{{ $selectedLabel }}</span>
                        <span class="text-[11px] font-semibold text-slate-400">{{ $selectedBooking->booking_code }}</span>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        @if($selectedBooking->status === 'pending')
                            <form method="POST" action="{{ route('expert.bookings.update', $selectedBooking) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="confirmed">
                                <input type="hidden" name="return_to" value="bookings">
                                <input type="hidden" name="period" value="{{ $period ?? request('period', 'upcoming') }}">
                                <input type="hidden" name="filter_status" value="{{ $status ?? request('status', 'all') }}">
                                <input type="hidden" name="search" value="{{ request('search') }}">
                                <input type="hidden" name="selected" value="{{ $selectedBooking->id }}">
                                <button type="submit" class="rounded-lg border border-sky-200 bg-sky-50 px-3 py-1.5 text-[11px] font-bold text-sky-700 transition hover:bg-sky-100">Konfirmasi Jadwal</button>
                            </form>
                        @endif
                        @if(in_array($selectedBooking->status, ['pending', 'confirmed'], true))
                            <form method="POST" action="{{ route('expert.bookings.update', $selectedBooking) }}" onsubmit="return confirm('Tandai konsultasi {{ addslashes($selectedBooking->patient_name) }} selesai ditangani dan masukkan ke riwayat?');">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="completed">
                                <input type="hidden" name="return_to" value="bookings">
                                <input type="hidden" name="period" value="{{ $period ?? request('period', 'upcoming') }}">
                                <input type="hidden" name="filter_status" value="{{ $status ?? request('status', 'all') }}">
                                <input type="hidden" name="search" value="{{ request('search') }}">
                                <input type="hidden" name="selected" value="{{ $selectedBooking->id }}">
                                <button type="submit" class="rounded-lg bg-emerald-600 px-3 py-1.5 text-[11px] font-bold text-white transition hover:bg-emerald-700">Tandai Selesai Ditangani</button>
                            </form>
                        @endif
                    </div>
                @endif
                <a href="{{ route('expert.bookings', ['period' => 'history', 'status' => 'completed']) }}" class="text-[11px] font-bold text-[#c53b73] hover:underline">
                    Lihat Riwayat Selesai ({{ $statusCounts['completed'] }})
                </a>
            </div>

            @if($selectedBooking && $selectedBooking->status === 'completed' && ($selectedBooking->doctor_diagnosis || $selectedBooking->doctor_prescription))
                <div class="mt-3 rounded-xl border border-emerald-100 bg-emerald-50/50 p-3 text-xs text-slate-700">
                    <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-emerald-700">Ringkasan Penanganan Bidan</p>
                    @if($selectedBooking->doctor_diagnosis)
                        <p class="mt-1"><span class="font-semibold text-slate-800">Catatan:</span> {{ $selectedBooking->doctor_diagnosis }}</p>
                    @endif
                    @if($selectedBooking->doctor_prescription)
                        <p class="mt-1"><span class="font-semibold text-slate-800">Tindak lanjut:</span> {{ $selectedBooking->doctor_prescription }}</p>
                    @endif
                </div>
            @endif
            @if($selectedBooking)
                <div class="mt-4 space-y-3 rounded-xl bg-slate-50 p-4 text-xs">
                    <p class="font-bold text-slate-800">{{ $selectedBooking->booking_date->locale('id')->translatedFormat('l, d F Y') }} · {{ $selectedBooking->booking_time }}</p>
                    <p class="text-slate-600">{{ $selectedBooking->booking_code }} · {{ $selectedBooking->consultation_type === 'online' ? 'Online' : 'Tatap muka' }}</p>
                    <p class="text-slate-600">{{ $selectedBooking->patient_phone }}</p>
                    <span @class([
                        'inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold',
                        'bg-amber-100 text-amber-700' => $selectedBooking->status === 'pending',
                        'bg-emerald-100 text-emerald-700' => $selectedBooking->status === 'confirmed',
                        'bg-slate-200 text-slate-600' => $selectedBooking->status === 'completed',
                        'bg-rose-100 text-rose-700' => $selectedBooking->status === 'cancelled',
                    ])>{{ ['pending' => 'Menunggu', 'confirmed' => 'Dikonfirmasi', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'][$selectedBooking->status] }}</span>
                </div>
                <p class="mt-3 text-[10px] leading-relaxed text-slate-400">Perubahan jam praktik tidak membatalkan booking yang telah dikonfirmasi. Hubungi pasien untuk menyepakati perubahan.</p>
            @else
                <p class="mt-3 text-xs text-slate-500">Ringkasan booking akan tampil saat Anda memilih salah satu baris.</p>
            @endif
        </section>

        <section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#de5187]">Agenda pekan ini</p>
                    <h3 class="mt-1 text-base font-bold text-slate-800">{{ $weekDays[0]['date']->locale('id')->translatedFormat('d M') }} – {{ $weekDays[6]['date']->locale('id')->translatedFormat('d M Y') }}</h3>
                </div>
                <a href="{{ route('expert.schedule', ['date' => $weekDays[0]['date']->toDateString(), 'month' => $weekDays[0]['date']->format('Y-m')]) }}" class="text-xs font-bold text-[#de5187] hover:underline">Kalender praktik</a>
            </div>
            <div class="mt-4 grid grid-cols-2 gap-2 sm:grid-cols-4">
                @foreach($weekDays as $day)
                    <div class="min-h-20 rounded-xl border border-slate-100 p-3">
                        <p class="text-[10px] font-bold text-slate-500">{{ $day['date']->locale('id')->translatedFormat('D, d M') }}</p>
                        @forelse($day['bookings']->take(2) as $booking)
                            <a href="{{ route('expert.bookings.show', $booking) }}" class="mt-2 block truncate rounded-lg bg-[#fff1f5] px-2 py-1.5 text-[9px] font-semibold text-[#b84365]">{{ $booking->booking_time }} · {{ $booking->patient_name }}</a>
                        @empty
                            <p class="mt-2 text-[9px] text-slate-400">Tidak ada booking</p>
                        @endforelse
                        @if($day['bookings']->count() > 2)
                            <p class="mt-1 text-[9px] font-semibold text-slate-500">+{{ $day['bookings']->count() - 2 }} lainnya</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    </div>
</div>
@endsection
