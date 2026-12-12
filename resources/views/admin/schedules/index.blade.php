@extends('layouts.admin')

@section('title', 'Pengingat Pasien — Admin FemCare')
@section('page_title', 'Notifikasi')

@section('content')
<div class="mx-auto max-w-7xl space-y-6">
    <section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
        <div class="mb-5 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#de5187]">Pengingat KB</p>
                <h2 class="mt-1 text-lg font-bold text-slate-800">Jadwal dari seluruh pasien</h2>
                <p class="mt-1 text-xs text-slate-500">Pantau jadwal pasien tanpa mengubah pengingat yang mereka kelola sendiri.</p>
            </div>
            <span class="w-fit rounded-full bg-[#fff1f5] px-3 py-1.5 text-xs font-bold text-[#b84365]">{{ $schedules->total() }} jadwal</span>
        </div>

        <form action="{{ route('admin.schedules') }}" method="GET" class="grid gap-3 sm:grid-cols-[1fr_220px_auto]">
            <label class="sr-only" for="schedule-search">Cari pasien atau jadwal</label>
            <input id="schedule-search" name="search" value="{{ request('search') }}" placeholder="Cari nama pasien, email, atau jadwal..." class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs focus:border-[#de5187] focus:outline-none focus:ring-2 focus:ring-[#de5187]/15">
            <label class="sr-only" for="schedule-status">Status pengingat</label>
            <select id="schedule-status" name="status" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-xs focus:border-[#de5187] focus:outline-none focus:ring-2 focus:ring-[#de5187]/15">
                <option value="all" @selected(request('status', 'all') === 'all')>Semua status</option>
                <option value="active" @selected(request('status') === 'active')>Aktif</option>
                <option value="completed" @selected(request('status') === 'completed')>Selesai</option>
            </select>
            <button type="submit" class="rounded-xl bg-[#de5187] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#c93f73]">Terapkan</button>
        </form>
    </section>

    <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        @forelse($schedules as $schedule)
            <article class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#fcedf2] text-[#de5187]">
                        <i data-lucide="calendar-heart" class="h-5 w-5"></i>
                    </span>
                    <span class="rounded-full px-2.5 py-1 text-[10px] font-bold {{ $schedule->is_completed ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                        {{ $schedule->is_completed ? 'Selesai' : 'Aktif' }}
                    </span>
                </div>
                <h3 class="mt-4 text-sm font-bold text-slate-800">{{ $schedule->title }}</h3>
                <p class="mt-1 text-xs text-slate-500">{{ $schedule->user?->name ?? 'Akun pasien tidak tersedia' }} · {{ $schedule->user?->email ?? '—' }}</p>
                <div class="mt-4 space-y-2 border-t border-slate-100 pt-4 text-xs text-slate-600">
                    <p class="flex items-center gap-2"><i data-lucide="calendar-days" class="h-4 w-4 text-[#de5187]"></i>{{ $schedule->schedule_date->isoFormat('dddd, D MMMM Y') }}</p>
                    @if($schedule->schedule_time)
                        <p class="flex items-center gap-2"><i data-lucide="clock-3" class="h-4 w-4 text-[#de5187]"></i>{{ \Illuminate\Support\Str::substr($schedule->schedule_time, 0, 5) }}</p>
                    @endif
                    <p class="flex items-center gap-2"><i data-lucide="heart-pulse" class="h-4 w-4 text-[#de5187]"></i>{{ $schedule->kbMethod?->name ?? $schedule->reminder_type }}</p>
                    @if($schedule->notes)
                        <p class="pt-1 leading-relaxed text-slate-500">{{ $schedule->notes }}</p>
                    @endif
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center md:col-span-2 xl:col-span-3">
                <i data-lucide="calendar-x-2" class="mx-auto h-8 w-8 text-slate-300"></i>
                <p class="mt-3 text-sm font-semibold text-slate-700">Tidak ada jadwal yang cocok.</p>
                <p class="mt-1 text-xs text-slate-500">Ubah kata kunci atau filter status, lalu coba lagi.</p>
            </div>
        @endforelse
    </section>

    {{ $schedules->links() }}
</div>
@endsection
