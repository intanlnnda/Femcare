@extends('layouts.expert')

@section('title', 'Beranda Bidan — FemCare')
@section('page_title', 'Beranda Bidan')

@section('content')
<div class="mx-auto max-w-7xl space-y-6">
    <section class="relative isolate overflow-hidden rounded-3xl bg-gradient-to-br from-[#fff0f5] via-[#fce6ed] to-[#f8d8e4] p-6 sm:p-8">
        <div aria-hidden="true" class="absolute -right-10 -top-20 h-60 w-60 rounded-full bg-white/50 blur-3xl"></div>
        <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div class="space-y-2">
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#b84365]">Portal bidan FemCare</p>
                <h2 class="text-2xl font-extrabold tracking-tight text-slate-800 sm:text-3xl">Halo, {{ Auth::user()->name }}</h2>
                <p class="max-w-2xl text-sm leading-relaxed text-slate-600">
                    Berikut ringkasan jadwal dan pasien yang perlu Anda tindak lanjuti.
                </p>
            </div>
            @if($expert)
                <div class="flex items-center gap-3 rounded-2xl border border-white/80 bg-white/80 p-3 shadow-sm">
                    @if($expert->photo_url)
                        <img src="{{ $expert->photo_url }}" alt="" class="h-12 w-12 rounded-xl object-cover" onerror="this.hidden = true; this.nextElementSibling.hidden = false">
                        <span hidden class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#fcedf2] text-[#de5187]">
                            <i data-lucide="user-round" class="h-5 w-5"></i>
                        </span>
                    @else
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#fcedf2] text-[#de5187]">
                            <i data-lucide="user-round" class="h-5 w-5"></i>
                        </span>
                    @endif
                    <div>
                        <p class="text-xs font-bold text-slate-800">{{ $expert->role_type }}</p>
                        <p class="mt-0.5 text-[11px] text-slate-500">{{ $expert->clinic_name }}</p>
                    </div>
                </div>
            @endif
        </div>
    </section>

    @if(!$expert)
        <section class="rounded-2xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-900">
            <h3 class="font-bold">Profil tenaga medis belum terhubung</h3>
            <p class="mt-1 text-xs leading-relaxed">Akun Anda berhasil masuk, tetapi belum memiliki profil praktik FemCare. Hubungi administrator untuk menghubungkan profil dokter atau bidan Anda.</p>
        </section>
    @endif

    <section class="grid grid-cols-2 gap-3 sm:grid-cols-4 sm:gap-4">
        @foreach([
            ['label' => 'Jadwal hari ini', 'value' => $stats['today'], 'icon' => 'calendar-days', 'tone' => 'bg-purple-50 text-purple-600'],
            ['label' => 'Booking ditugaskan', 'value' => $stats['assigned'], 'icon' => 'clipboard-list', 'tone' => 'bg-amber-50 text-amber-600'],
            ['label' => 'Pasien saya', 'value' => $stats['patients'], 'icon' => 'users-round', 'tone' => 'bg-emerald-50 text-emerald-600'],
            ['label' => 'Perlu ditinjau', 'value' => $stats['reviews'], 'icon' => 'file-check-2', 'tone' => 'bg-rose-50 text-rose-600'],
        ] as $stat)
            <article class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm sm:p-5">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <p class="text-[11px] font-semibold leading-relaxed text-slate-500 sm:text-xs">{{ $stat['label'] }}</p>
                        <p class="mt-2 text-2xl font-extrabold text-slate-800">{{ $stat['value'] }}</p>
                    </div>
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ $stat['tone'] }}">
                        <i data-lucide="{{ $stat['icon'] }}" class="h-4 w-4"></i>
                    </span>
                </div>
            </article>
        @endforeach
    </section>

    @if($expert && $stats['reviews'] > 0)
        <a href="{{ route('expert.medical-records') }}" class="flex flex-col gap-3 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-rose-900 transition hover:bg-rose-100 sm:flex-row sm:items-center sm:justify-between sm:px-5">
            <span class="flex items-start gap-3">
                <i data-lucide="file-check-2" class="mt-0.5 h-5 w-5 shrink-0 text-[#b84365]"></i>
                <span>
                    <span class="block text-sm font-bold">{{ $stats['reviews'] }} riwayat pasien menunggu tinjauan</span>
                    <span class="mt-1 block text-xs text-rose-800">Tinjau informasi yang dicatat pasien sebagai bahan konsultasi.</span>
                </span>
            </span>
            <span class="inline-flex items-center gap-1 text-xs font-bold">Buka tinjauan <i data-lucide="arrow-right" class="h-4 w-4"></i></span>
        </a>
    @endif

    <section id="appointments" class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex flex-col gap-3 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#de5187]">Ringkasan aktivitas</p>
                <h3 class="mt-1 text-lg font-bold text-slate-800">Jadwal hari ini</h3>
            </div>
            <span class="inline-flex w-fit items-center gap-1.5 rounded-full bg-[#fff1f5] px-3 py-1.5 text-[11px] font-bold text-[#b84365]">
                <i data-lucide="calendar-clock" class="h-3.5 w-3.5"></i>
                {{ $bookings->total() }} jadwal
            </span>
        </div>

        <form action="{{ route('expert.dashboard') }}#appointments" method="GET" class="grid gap-3 border-b border-slate-100 p-5 sm:grid-cols-[1fr_1fr_auto] sm:px-6">
            <label class="text-xs font-semibold text-slate-600">
                Periode
                <select name="period" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs focus:border-[#de5187] focus:outline-none focus:ring-2 focus:ring-[#de5187]/15">
                    <option value="today" @selected(request('period', 'today') === 'today')>Hari ini</option>
                    <option value="upcoming" @selected(request('period') === 'upcoming')>Jadwal mendatang</option>
                    <option value="history" @selected(request('period') === 'history')>Riwayat konsultasi</option>
                    <option value="all" @selected(request('period') === 'all')>Semua jadwal</option>
                </select>
            </label>
            <label class="text-xs font-semibold text-slate-600">
                Status
                <select name="status" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs focus:border-[#de5187] focus:outline-none focus:ring-2 focus:ring-[#de5187]/15">
                    <option value="all" @selected(request('status', 'all') === 'all')>Semua status</option>
                    <option value="pending" @selected(request('status') === 'pending')>Menunggu</option>
                    <option value="confirmed" @selected(request('status') === 'confirmed')>Dikonfirmasi</option>
                    <option value="completed" @selected(request('status') === 'completed')>Selesai</option>
                    <option value="cancelled" @selected(request('status') === 'cancelled')>Dibatalkan</option>
                </select>
            </label>
            <button type="submit" class="self-end rounded-xl bg-[#de5187] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#c93f73]">Tampilkan</button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left">
                <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Waktu</th>
                        <th class="px-5 py-3">Pasien</th>
                        <th class="px-5 py-3">Layanan</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($bookings as $booking)
                        <tr>
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="block font-bold text-slate-800">{{ $booking->booking_date->locale('id')->translatedFormat('d M Y') }}</span>
                                <span class="mt-1 block text-[10px] text-slate-500">{{ $booking->booking_time }}</span>
                            </td>
                            <td class="px-5 py-4">
                                <span class="block font-bold text-slate-800">{{ $booking->patient_name }}</span>
                                <a href="tel:{{ $booking->patient_phone }}" class="mt-1 block text-[10px] text-slate-500 hover:text-[#b84365]">{{ $booking->patient_phone }}</a>
                                <span class="mt-1 block text-[10px] text-slate-400">{{ $booking->booking_code }}</span>
                            </td>
                            <td class="px-5 py-4 text-slate-600">{{ $booking->consultation_type === 'online' ? 'Konsultasi daring' : 'Tatap muka' }}</td>
                            <td class="px-5 py-4">
                                <span @class([
                                    'rounded-full px-2.5 py-1 text-[10px] font-bold',
                                    'bg-amber-50 text-amber-700' => $booking->status === 'pending',
                                    'bg-emerald-50 text-emerald-700' => $booking->status === 'confirmed',
                                    'bg-slate-100 text-slate-600' => $booking->status === 'completed',
                                    'bg-rose-50 text-rose-700' => $booking->status === 'cancelled',
                                ])>{{ ['pending' => 'Menunggu', 'confirmed' => 'Dikonfirmasi', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'][$booking->status] }}</span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('expert.bookings.show', $booking) }}" class="rounded-lg border border-slate-200 px-2.5 py-2 text-[10px] font-bold text-slate-600 hover:border-[#de5187] hover:text-[#b84365]">Detail</a>
                                    @if($booking->status === 'pending')
                                        <form action="{{ route('expert.bookings.update', $booking) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="confirmed">
                                            <button type="submit" class="rounded-lg bg-[#de5187] px-2.5 py-2 text-[10px] font-bold text-white hover:bg-[#c93f73]">Konfirmasi</button>
                                        </form>
                                        <form action="{{ route('expert.bookings.update', $booking) }}" method="POST" onsubmit="return confirm('Tandai konsultasi {{ addslashes($booking->patient_name) }} selesai ditangani dan masuk ke riwayat?');">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="completed">
                                            <button type="submit" class="rounded-lg bg-emerald-600 px-2.5 py-2 text-[10px] font-bold text-white hover:bg-emerald-700">Selesai</button>
                                        </form>
                                    @elseif($booking->status === 'confirmed')
                                        <form action="{{ route('expert.bookings.update', $booking) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="completed">
                                            <button type="submit" class="rounded-lg border border-emerald-200 bg-emerald-50 px-2.5 py-2 text-[10px] font-bold text-emerald-700 hover:bg-emerald-100">Selesai</button>
                                        </form>
                                    @endif
                                    @if(in_array($booking->status, ['pending', 'confirmed'], true))
                                        <form action="{{ route('expert.bookings.update', $booking) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="cancelled">
                                            <button type="submit" class="rounded-lg border border-rose-200 px-2.5 py-2 text-[10px] font-bold text-rose-700 hover:bg-rose-50">Batalkan</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-12 text-center">
                            <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#fff1f5] text-[#de5187]"><i data-lucide="calendar-check-2" class="h-5 w-5"></i></span>
                            <h4 class="mt-3 text-sm font-bold text-slate-800">Belum ada konsultasi pada periode ini</h4>
                            <p class="mt-1 text-xs text-slate-500">Jadwal konsultasi akan tampil di sini setelah pasien memilih profil Anda.</p>
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($bookings->hasPages())
            <div class="border-t border-slate-100 p-4 sm:px-6">
                {{ $bookings->links() }}
            </div>
        @endif
    </section>

    @if($expert)
        <section class="grid gap-5 lg:grid-cols-[minmax(0,1.4fr)_minmax(18rem,0.8fr)]">
                <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#de5187]">Perlu tindak lanjut</p>
                            <h3 class="mt-1 text-lg font-bold text-slate-800">Booking yang ditugaskan</h3>
                            <p class="mt-1 text-xs text-slate-500">Konsultasi mendatang yang perlu Anda siapkan.</p>
                        </div>
                        <a href="{{ route('expert.bookings') }}" class="shrink-0 text-xs font-bold text-[#b84365] hover:underline">Lihat semua</a>
                    </div>
                    <div class="mt-4 divide-y divide-slate-100">
                        @forelse($pendingBookings as $booking)
                            <a href="{{ route('expert.bookings.show', $booking) }}" class="flex items-center justify-between gap-3 py-3 first:pt-0 last:pb-0">
                                <span class="min-w-0">
                                    <span class="block truncate text-sm font-bold text-slate-800">{{ $booking->patient_name }}</span>
                                    <span class="mt-1 block text-xs text-slate-500">{{ $booking->booking_date->locale('id')->translatedFormat('d M Y') }} · {{ $booking->booking_time }}</span>
                                </span>
                                <span @class([
                                    'shrink-0 rounded-full px-2.5 py-1 text-[10px] font-bold',
                                    'bg-amber-50 text-amber-700' => $booking->status === 'pending',
                                    'bg-emerald-50 text-emerald-700' => $booking->status === 'confirmed',
                                ])>{{ $booking->status === 'pending' ? 'Menunggu' : 'Disiapkan' }}</span>
                            </a>
                        @empty
                            <p class="py-5 text-xs text-slate-500">Tidak ada booking mendatang yang perlu ditindaklanjuti.</p>
                        @endforelse
                    </div>
                </div>
                <a href="{{ route('expert.schedule') }}" class="group flex flex-col justify-between rounded-2xl bg-gradient-to-br from-[#de5187] to-[#a93d74] p-5 text-white shadow-sm sm:p-6">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/15">
                        <i data-lucide="calendar-range" class="h-5 w-5"></i>
                    </span>
                    <span class="mt-8">
                        <span class="block text-lg font-bold">Jadwal Praktik</span>
                        <span class="mt-1 block text-xs leading-relaxed text-white/80">Lihat kalender konsultasi dan atur jam ketersediaan praktik.</span>
                        <span class="mt-4 inline-flex items-center gap-2 text-xs font-bold">Buka kalender <i data-lucide="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1"></i></span>
                    </span>
                </a>
        </section>
    @endif

    @if($expert)
        <section id="practice-profile" class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
            <div class="mb-5">
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#de5187]">Informasi akun</p>
                <h3 class="mt-1 text-lg font-bold text-slate-800">Profil Praktik</h3>
            </div>
            <form action="{{ route('expert.profile.update') }}" method="POST" class="space-y-4">
                @csrf
                @method('PATCH')
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach([
                        ['name' => 'name', 'label' => 'Nama lengkap', 'value' => $expert->name, 'required' => true],
                        ['name' => 'title', 'label' => 'Gelar / spesialisasi', 'value' => $expert->title, 'required' => true],
                        ['name' => 'role_type', 'label' => 'Profesi', 'value' => $expert->role_type, 'required' => true],
                        ['name' => 'sip_number', 'label' => 'Nomor SIP / STR', 'value' => $expert->sip_number, 'required' => false],
                        ['name' => 'clinic_name', 'label' => 'Klinik / rumah sakit', 'value' => $expert->clinic_name, 'required' => true],
                        ['name' => 'location', 'label' => 'Lokasi praktik', 'value' => $expert->location, 'required' => true],
                        ['name' => 'experience_years', 'label' => 'Pengalaman (tahun)', 'value' => $expert->experience_years, 'required' => true, 'type' => 'number'],
                        ['name' => 'consultation_fee', 'label' => 'Tarif konsultasi (Rp)', 'value' => $expert->consultation_fee, 'required' => true, 'type' => 'number'],
                        ['name' => 'schedule_days', 'label' => 'Hari praktik', 'value' => $expert->schedule_days, 'required' => true],
                        ['name' => 'available_hours', 'label' => 'Jam praktik', 'value' => $expert->available_hours, 'required' => true],
                    ] as $field)
                        <label class="text-[11px] font-semibold text-slate-600">
                            {{ $field['label'] }}
                            <input name="{{ $field['name'] }}" type="{{ $field['type'] ?? 'text' }}" value="{{ old($field['name'], $field['value']) }}" @required($field['required']) @if(($field['type'] ?? '') === 'number') min="0" @endif class="mt-1.5 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-xs focus:border-[#de5187] focus:outline-none focus:ring-2 focus:ring-[#de5187]/15">
                            @error($field['name'])<span class="mt-1 block text-rose-600">{{ $message }}</span>@enderror
                        </label>
                    @endforeach
                    <label class="text-[11px] font-semibold text-slate-600 sm:col-span-2 lg:col-span-3">
                        Biografi singkat
                        <textarea name="bio" rows="3" class="mt-1.5 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-xs focus:border-[#de5187] focus:outline-none focus:ring-2 focus:ring-[#de5187]/15">{{ old('bio', $expert->bio) }}</textarea>
                        @error('bio')<span class="mt-1 block text-rose-600">{{ $message }}</span>@enderror
                    </label>
                </div>
                <div class="flex justify-end border-t border-slate-100 pt-4">
                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-[#de5187] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#c93f73]">
                        <i data-lucide="save" class="h-4 w-4"></i>
                        Simpan Profil Praktik
                    </button>
                </div>
            </form>
        </section>
    @endif
</div>
@endsection
