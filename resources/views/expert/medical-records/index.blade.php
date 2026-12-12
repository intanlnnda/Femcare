@extends('layouts.expert')

@section('title', 'Validasi Informasi Medis — FemCare')
@section('page_title', 'Validasi Informasi Medis')

@section('content')
<div class="mx-auto max-w-7xl space-y-6">
    <section class="flex flex-col gap-4 rounded-3xl bg-gradient-to-br from-[#fff0f5] via-[#fce6ed] to-[#f8d8e4] p-6 sm:flex-row sm:items-end sm:justify-between sm:p-8">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#b84365]">Tinjauan tenaga medis</p>
            <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-800 sm:text-3xl">Informasi pasien</h2>
            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-600">Tinjau riwayat KB yang dicatat pasien untuk membantu persiapan konsultasi.</p>
        </div>
        <div class="w-fit rounded-2xl border border-white/80 bg-white/80 px-4 py-3 shadow-sm">
            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Menunggu tinjauan</p>
            <p class="mt-1 text-2xl font-extrabold text-[#b84365]">{{ $pendingCount }}</p>
        </div>
    </section>

    <aside class="flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-amber-950">
        <i data-lucide="info" class="mt-0.5 h-4 w-4 shrink-0 text-amber-700"></i>
        <p class="text-xs leading-relaxed"><strong>Tinjauan bukan diagnosis atau verifikasi klinis.</strong> Informasi berikut dicatat pasien. Gunakan hasil tinjauan untuk meminta klarifikasi atau membahasnya saat konsultasi.</p>
    </aside>

    <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <form action="{{ route('expert.medical-records') }}" method="GET" class="grid gap-3 border-b border-slate-100 p-5 sm:grid-cols-[minmax(0,1fr)_15rem_auto] sm:p-6">
            <label class="text-xs font-semibold text-slate-600">
                Cari pasien atau metode KB
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Nama pasien, nomor telepon, atau metode" class="mt-1.5 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-xs focus:border-[#de5187] focus:outline-none focus:ring-2 focus:ring-[#de5187]/15">
            </label>
            <label class="text-xs font-semibold text-slate-600">
                Status tinjauan
                <select name="status" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs focus:border-[#de5187] focus:outline-none focus:ring-2 focus:ring-[#de5187]/15">
                    <option value="pending" @selected(request('status', 'pending') === 'pending')>Menunggu</option>
                    <option value="reviewed" @selected(request('status') === 'reviewed')>Sudah ditinjau</option>
                    <option value="follow_up" @selected(request('status') === 'follow_up')>Perlu tindak lanjut</option>
                    <option value="all" @selected(request('status') === 'all')>Semua status</option>
                </select>
            </label>
            <button type="submit" class="self-end rounded-xl bg-[#de5187] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#c93f73]">Terapkan filter</button>
        </form>

        <div class="divide-y divide-slate-100">
            @forelse($records as $record)
                <article class="p-5 sm:p-6">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="text-sm font-bold text-slate-800">{{ $record->user->name }}</h3>
                                <span class="text-xs text-slate-500">{{ $record->user->phone ?: $record->user->email }}</span>
                                <span @class([
                                    'rounded-full px-2.5 py-1 text-[10px] font-bold',
                                    'bg-amber-50 text-amber-700' => $record->review_status === 'pending',
                                    'bg-emerald-50 text-emerald-700' => $record->review_status === 'reviewed',
                                    'bg-rose-50 text-rose-700' => $record->review_status === 'follow_up',
                                ])>{{ ['pending' => 'Menunggu', 'reviewed' => 'Ditinjau', 'follow_up' => 'Perlu tindak lanjut'][$record->review_status] }}</span>
                            </div>
                            <div class="mt-4 rounded-xl bg-slate-50 p-4">
                                <div class="flex flex-col gap-1 sm:flex-row sm:items-start sm:justify-between">
                                    <div>
                                        <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Riwayat kontrasepsi</p>
                                        <h4 class="mt-1 text-base font-bold text-slate-800">{{ $record->method_name }}</h4>
                                    </div>
                                    <span class="w-fit rounded-full px-2.5 py-1 text-[10px] font-bold {{ $record->is_current ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">{{ $record->is_current ? 'Sedang digunakan' : 'Riwayat sebelumnya' }}</span>
                                </div>
                                <div class="mt-3 grid gap-3 text-xs sm:grid-cols-2">
                                    <p><span class="font-semibold text-slate-500">Periode:</span> <span class="text-slate-700">{{ $record->start_date->locale('id')->translatedFormat('d M Y') }} – {{ $record->end_date?->locale('id')->translatedFormat('d M Y') ?? 'Saat ini' }}</span></p>
                                    @if($record->doctor_bidan_name)
                                        <p><span class="font-semibold text-slate-500">Tenaga medis yang dicatat:</span> <span class="text-slate-700">{{ $record->doctor_bidan_name }}</span></p>
                                    @endif
                                    @if($record->side_effects_experienced)
                                        <p class="sm:col-span-2"><span class="font-semibold text-slate-500">Efek yang dirasakan:</span> <span class="whitespace-pre-line text-slate-700">{{ $record->side_effects_experienced }}</span></p>
                                    @endif
                                    @if($record->reason_stopped)
                                        <p class="sm:col-span-2"><span class="font-semibold text-slate-500">Alasan berhenti:</span> <span class="whitespace-pre-line text-slate-700">{{ $record->reason_stopped }}</span></p>
                                    @endif
                                    @if($record->notes)
                                        <p class="sm:col-span-2"><span class="font-semibold text-slate-500">Catatan pasien:</span> <span class="whitespace-pre-line text-slate-700">{{ $record->notes }}</span></p>
                                    @endif
                                </div>
                            </div>
                            @if($record->reviewed_at)
                                <p class="mt-3 text-[11px] text-slate-500">Ditinjau oleh {{ $record->reviewer?->name ?? 'tenaga medis' }} · {{ $record->reviewed_at->locale('id')->translatedFormat('d M Y, H:i') }}</p>
                            @endif
                        </div>

                        <form action="{{ route('expert.medical-records.update', $record) }}" method="POST" class="w-full space-y-3 rounded-xl border border-slate-200 p-4 lg:max-w-sm">
                            @csrf
                            @method('PATCH')
                            <label class="block text-xs font-semibold text-slate-600">
                                Hasil tinjauan
                                <select name="review_status" required class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs focus:border-[#de5187] focus:outline-none focus:ring-2 focus:ring-[#de5187]/15">
                                    <option value="" disabled @selected(old('review_status', $record->review_status) === 'pending')>Pilih hasil tinjauan</option>
                                    <option value="reviewed" @selected(old('review_status', $record->review_status) === 'reviewed')>Ditinjau - dapat dibahas saat konsultasi</option>
                                    <option value="follow_up" @selected(old('review_status', $record->review_status) === 'follow_up')>Perlu tindak lanjut / klarifikasi</option>
                                </select>
                                @error('review_status')<span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>@enderror
                            </label>
                            <label class="block text-xs font-semibold text-slate-600">
                                Catatan untuk pasien
                                <textarea name="review_notes" rows="3" maxlength="5000" placeholder="Tulis klarifikasi atau hal yang perlu dibahas saat konsultasi..." class="mt-1.5 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-xs leading-relaxed focus:border-[#de5187] focus:outline-none focus:ring-2 focus:ring-[#de5187]/15">{{ old('review_notes', $record->review_notes) }}</textarea>
                                @error('review_notes')<span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>@enderror
                            </label>
                            <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#de5187] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#c93f73]">
                                <i data-lucide="save" class="h-4 w-4"></i>
                                Simpan tinjauan
                            </button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="px-6 py-14 text-center">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#fff1f5] text-[#de5187]"><i data-lucide="file-check-2" class="h-5 w-5"></i></span>
                    <h4 class="mt-3 text-sm font-bold text-slate-800">Tidak ada riwayat untuk status ini</h4>
                    <p class="mt-1 text-xs text-slate-500">Riwayat pasien yang pernah berkonsultasi dengan Anda akan tampil di sini.</p>
                </div>
            @endforelse
        </div>
        @if($records->hasPages())
            <div class="border-t border-slate-100 p-4 sm:px-6">{{ $records->links() }}</div>
        @endif
    </section>
</div>
@endsection
