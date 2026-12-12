@extends('layouts.expert')

@section('title', 'Pasien Saya — FemCare')
@section('page_title', 'Pasien Saya')

@section('content')
<div class="mx-auto max-w-7xl space-y-5">
    <section class="rounded-3xl bg-gradient-to-br from-[#fff0f5] via-[#fce6ed] to-[#f8d8e4] p-5 sm:p-6">
        <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#b84365]">Data pasien praktik</p>
        <h2 class="mt-1 text-xl font-extrabold tracking-tight text-slate-800 sm:text-2xl">Pasien Saya</h2>
        <p class="mt-1 text-xs leading-relaxed text-slate-600">Daftar pasien dan riwayat layanan yang ditangani oleh {{ $expert->name }}.</p>
    </section>

    <aside class="flex items-start gap-3 rounded-xl border border-rose-100 bg-rose-50 p-4 text-xs leading-relaxed text-rose-900">
        <i data-lucide="shield-check" class="mt-0.5 h-4 w-4 shrink-0"></i>
        <p><strong>Akses terbatas pada pasien yang ditugaskan kepada Anda.</strong> Informasi pada halaman ini hanya mencakup riwayat booking di ruang praktik Anda.</p>
    </aside>

    <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <form action="{{ route('expert.patients') }}" method="GET" class="flex flex-col gap-3 border-b border-slate-100 p-4 sm:flex-row sm:items-end sm:p-5">
            @if($selectedBooking)
                <input type="hidden" name="selected" value="{{ $selectedBooking->id }}">
            @endif
            <label class="flex-1 text-xs font-semibold text-slate-600">
                Cari nama atau ID pasien
                <span class="relative mt-1.5 block">
                    <i data-lucide="search" class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                    <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari pasien yang pernah berkonsultasi dengan Anda" class="w-full rounded-xl border border-slate-200 py-2.5 pl-9 pr-3 text-xs focus:border-[#de5187] focus:outline-none focus:ring-2 focus:ring-[#de5187]/15">
                </span>
            </label>
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#de5187] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#c93f73]">
                <i data-lucide="search" class="h-4 w-4"></i>
                Cari pasien
            </button>
        </form>

        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-5 py-3 text-[11px] text-slate-500">
            <span><strong class="text-slate-700">{{ $patients->total() }} pasien</strong> pernah ditangani dalam ruang praktik Anda</span>
            <span>Riwayat dan jadwal hanya untuk pasien yang ditugaskan</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left">
                <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Nama / kontak pasien</th>
                        <th class="px-5 py-3">Layanan terakhir</th>
                        <th class="px-5 py-3">Riwayat layanan</th>
                        <th class="px-5 py-3">Booking berikutnya</th>
                        <th class="px-5 py-3 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($patients as $patient)
                        <tr @class(['bg-[#fff8fa]' => $selectedBooking?->patient_phone === $patient->patient_phone])>
                            <td class="px-5 py-4">
                                <span class="block font-bold text-slate-800">{{ $patient->patient_name }}</span>
                                <span class="mt-1 block text-[10px] text-slate-500">{{ $patient->patient_phone }}</span>
                            </td>
                            <td class="px-5 py-4">
                                <span class="block font-semibold text-slate-700">{{ $patient->consultation_type === 'online' ? 'Konsultasi daring' : 'Tatap muka' }}</span>
                                <span class="mt-1 block text-[10px] text-slate-500">{{ \Illuminate\Support\Carbon::parse($patient->last_booking_date)->locale('id')->translatedFormat('d M Y') }}</span>
                            </td>
                            <td class="px-5 py-4 text-slate-600">{{ $patient->consultation_count }} konsultasi</td>
                            <td class="px-5 py-4">
                                @if($patient->next_booking_date)
                                    <span class="block font-semibold text-slate-700">{{ \Illuminate\Support\Carbon::parse($patient->next_booking_date)->locale('id')->translatedFormat('d M Y') }}</span>
                                    <span class="mt-1 block text-[10px] text-slate-500">{{ $patient->next_booking_time }}</span>
                                @else
                                    <span class="text-slate-400">Tidak ada jadwal</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-3">
                                    <a href="{{ route('expert.patients', array_filter(['search' => request('search'), 'selected' => $patient->id])) }}#patient-history" class="font-bold text-slate-500 hover:text-[#b84365]">Pilih</a>
                                    <a href="{{ route('expert.bookings.show', $patient) }}" class="font-bold text-[#de5187] hover:text-[#b84365]">Buka detail</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-14 text-center">
                            <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#fff1f5] text-[#de5187]"><i data-lucide="users-round" class="h-5 w-5"></i></span>
                            <h4 class="mt-3 text-sm font-bold text-slate-800">Belum ada data pasien</h4>
                            <p class="mt-1 text-xs text-slate-500">Pasien yang booking kepada Anda akan muncul di sini.</p>
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="flex flex-col gap-3 border-t border-slate-100 p-4 text-[10px] text-slate-500 sm:flex-row sm:items-center sm:justify-between sm:px-5">
            <span>Menampilkan {{ $patients->firstItem() ?? 0 }}–{{ $patients->lastItem() ?? 0 }} dari {{ $patients->total() }} pasien</span>
            @if($patients->hasPages())
                {{ $patients->links() }}
            @endif
        </div>
    </section>

    <div class="grid gap-5 lg:grid-cols-[minmax(0,1.1fr)_minmax(0,0.9fr)]">
        <section id="patient-history" class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
            <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#de5187]">Riwayat layanan terpilih</p>
            <h3 class="mt-1 text-base font-bold text-slate-800">{{ $selectedBooking?->patient_name ?? 'Pilih pasien dari daftar' }}</h3>
            @if($selectedBooking)
                <p class="mt-1 text-[10px] text-slate-500">{{ $selectedBooking->patient_phone }} · {{ $patientHistory->count() }} riwayat terakhir</p>
                <div class="mt-4 space-y-3">
                    @foreach($patientHistory as $historyBooking)
                        @php
                            $historyBadge = [
                                'pending' => ['bg' => 'bg-amber-50 text-amber-700', 'label' => 'Menunggu konfirmasi'],
                                'confirmed' => ['bg' => 'bg-sky-50 text-sky-700', 'label' => 'Dikonfirmasi'],
                                'completed' => ['bg' => 'bg-emerald-50 text-emerald-700', 'label' => 'Selesai ditangani'],
                                'cancelled' => ['bg' => 'bg-slate-100 text-slate-500', 'label' => 'Dibatalkan'],
                            ][$historyBooking->status] ?? ['bg' => 'bg-slate-100 text-slate-500', 'label' => $historyBooking->status];
                        @endphp
                        <article class="rounded-xl border border-rose-100 bg-rose-50/30 p-3">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-xs font-semibold text-slate-800">
                                        {{ $historyBooking->booking_date->locale('id')->translatedFormat('d M Y') }} · {{ $historyBooking->consultation_type === 'online' ? 'Konsultasi daring' : 'Tatap muka' }}
                                    </p>
                                    <p class="mt-1 text-[10px] text-slate-500">{{ $historyBooking->booking_code }} · {{ str_contains($historyBooking->booking_time, 'WIB') ? $historyBooking->booking_time : $historyBooking->booking_time . ' WIB' }}</p>
                                </div>
                                <span class="shrink-0 rounded-full px-2 py-0.5 text-[10px] font-bold {{ $historyBadge['bg'] }}">
                                    {{ $historyBadge['label'] }}
                                </span>
                            </div>

                            @if($historyBooking->doctor_diagnosis || $historyBooking->doctor_prescription)
                                <div class="mt-2 rounded-lg border border-rose-100 bg-white px-2.5 py-2 text-[11px] text-slate-600">
                                    @if($historyBooking->doctor_diagnosis)
                                        <p><span class="font-semibold text-slate-700">Catatan:</span> {{ $historyBooking->doctor_diagnosis }}</p>
                                    @endif
                                    @if($historyBooking->doctor_prescription)
                                        <p class="mt-1"><span class="font-semibold text-slate-700">Tindak lanjut:</span> {{ $historyBooking->doctor_prescription }}</p>
                                    @endif
                                </div>
                            @endif

                            <div class="mt-2.5 flex flex-wrap items-center justify-between gap-2">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    @if($historyBooking->status === 'pending')
                                        <form method="POST" action="{{ route('expert.bookings.update', $historyBooking) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="confirmed">
                                            <input type="hidden" name="return_to" value="patients">
                                            <input type="hidden" name="search" value="{{ request('search') }}">
                                            <input type="hidden" name="selected" value="{{ $selectedBooking?->id ?? $historyBooking->id }}">
                                            <button type="submit" class="rounded-lg bg-sky-50 px-2.5 py-1 text-[10px] font-bold text-sky-700 transition hover:bg-sky-100">Konfirmasi</button>
                                        </form>
                                    @endif

                                    @if(in_array($historyBooking->status, ['pending', 'confirmed'], true))
                                        <form method="POST" action="{{ route('expert.bookings.update', $historyBooking) }}" onsubmit="return confirm('Tandai konsultasi ini selesai ditangani dan masukkan ke riwayat?');">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="completed">
                                            <input type="hidden" name="return_to" value="patients">
                                            <input type="hidden" name="search" value="{{ request('search') }}">
                                            <input type="hidden" name="selected" value="{{ $selectedBooking?->id ?? $historyBooking->id }}">
                                            <button type="submit" class="rounded-lg bg-emerald-600 px-2.5 py-1 text-[10px] font-bold text-white transition hover:bg-emerald-700">Selesai ditangani</button>
                                        </form>
                                    @endif
                                </div>

                                <a href="{{ route('expert.bookings.show', $historyBooking) }}" class="text-[10px] font-bold text-[#de5187] hover:underline">Buka detail</a>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if(isset($completedConsultations) && $completedConsultations->isNotEmpty())
                    <div class="mt-5 border-t border-rose-100 pt-4">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-emerald-700">Riwayat Konsultasi Selesai</p>
                            <a href="{{ route('expert.bookings', ['period' => 'history', 'status' => 'completed']) }}" class="text-[10px] font-bold text-[#c53b73] hover:underline">Semua riwayat</a>
                        </div>
                        <div class="mt-2.5 space-y-2">
                            @foreach($completedConsultations->take(5) as $completed)
                                <div class="flex items-start justify-between gap-2 rounded-xl border border-emerald-100 bg-emerald-50/40 px-3 py-2">
                                    <div class="min-w-0">
                                        <p class="truncate text-xs font-semibold text-slate-800">{{ $completed->patient_name }} · {{ $completed->booking_date->locale('id')->translatedFormat('d M Y') }}</p>
                                        <p class="mt-0.5 line-clamp-2 text-[10px] text-slate-600">{{ $completed->doctor_diagnosis ?: ($completed->complaint ?: 'Konsultasi selesai ditangani') }}</p>
                                    </div>
                                    <a href="{{ route('expert.bookings.show', $completed) }}" class="shrink-0 text-[10px] font-bold text-[#de5187] hover:underline">Detail</a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @else
                <p class="mt-2 text-xs text-slate-500">Pilih satu baris pasien untuk melihat riwayat layanan yang ditugaskan kepada Anda.</p>
            @endif
        </section>

        <aside class="h-fit rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#fff1f5] text-[#de5187]"><i data-lucide="lock-keyhole" class="h-4 w-4"></i></span>
            <h3 class="mt-3 text-sm font-bold text-slate-800">Batas akses pasien</h3>
            <p class="mt-1 text-xs leading-relaxed text-slate-500">Daftar hanya menampilkan pasien dan booking yang ditugaskan kepada Anda. Catatan privat dibuka dari detail konsultasi yang sesuai, bukan melalui pencarian pasien umum.</p>
        </aside>
    </div>
</div>
@endsection
